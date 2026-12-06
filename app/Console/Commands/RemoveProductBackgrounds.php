<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\BackgroundRemover;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

#[Signature('products:remove-backgrounds
    {--id=* : Only process these product IDs}
    {--all : Re-process products that already have a cutout}
    {--tolerance=40 : Colour distance tolerance (0-120)}
    {--dry-run : Show what would be processed without saving}')]
#[Description('Remove the background from product photos with a non-AI edge flood fill')]
class RemoveProductBackgrounds extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(BackgroundRemover $remover): int
    {
        ini_set('memory_limit', '512M');

        $tolerance = max(0, min(120, (int) $this->option('tolerance')));
        $disk = Storage::disk('uploads');

        $query = Product::query()->whereNotNull('image');

        $ids = array_values(array_filter(
            array_map('intval', (array) $this->option('id')),
            fn (int $id): bool => $id > 0,
        ));

        if ($ids !== []) {
            $query->whereIn('id', $ids);
        } elseif (! $this->option('all')) {
            $query->where('background_removed', false);
        }

        $products = $query->orderBy('id')->get();

        if ($products->isEmpty()) {
            $this->info('No products need a background removed.');

            return self::SUCCESS;
        }

        $processed = 0;
        $failed = 0;

        foreach ($products as $product) {
            $source = $product->image_original ?: $product->image;

            if (! $disk->exists($source)) {
                $this->error("Product #{$product->id}: source image is missing ({$source}).");
                $failed++;

                continue;
            }

            if ($this->option('dry-run')) {
                $this->line("Product #{$product->id}: would process {$source}.");
                $processed++;

                continue;
            }

            try {
                $result = $remover->remove($source, $tolerance);
                $previousCutout = $product->image;

                $product->forceFill([
                    'image' => $result['path'],
                    'image_original' => $product->image_original ?: $source,
                    'background_removed' => true,
                ])->save();

                if (
                    $previousCutout
                    && $previousCutout !== $result['path']
                    && $previousCutout !== $product->image_original
                ) {
                    $disk->delete($previousCutout);
                }

                $this->info(
                    "Product #{$product->id}: cutout written to {$result['path']} "
                    ."({$result['width']}x{$result['height']}).",
                );
                $processed++;
            } catch (Throwable $exception) {
                $this->error("Product #{$product->id}: {$exception->getMessage()}");
                $failed++;
            }
        }

        $this->newLine();
        $this->info("Processed {$processed} product(s).");

        if ($failed > 0) {
            $this->warn("Failed: {$failed} product(s).");

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
