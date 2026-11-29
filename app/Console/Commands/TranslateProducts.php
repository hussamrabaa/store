<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\TranslationService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

#[Signature('products:translate {--force : Overwrite existing translations} {--from= : Translate from this language (en or ar)}')]
#[Description('Generate missing product translations for both languages')]
class TranslateProducts extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(TranslationService $translator): int
    {
        $force = (bool) $this->option('force');
        $from = $this->option('from');
        $from = in_array($from, ['en', 'ar'], true) ? $from : null;

        $processed = 0;

        Product::query()->chunkById(100, function (Collection $products) use ($translator, $force, $from, &$processed): void {
            foreach ($products as $product) {
                $direction = $from ?? (filled($product->name_en) ? 'en' : 'ar');

                $data = $translator->translateProduct([
                    'name_en' => $product->name_en,
                    'name_ar' => $product->name_ar,
                    'description_en' => $product->description_en,
                    'description_ar' => $product->description_ar,
                ], overwriteArabic: $force && $direction === 'en', overwriteEnglish: $force && $direction === 'ar');

                $product->update($data);

                $processed++;
            }
        });

        $this->info("Processed {$processed} product(s).");

        if ($translator->failed) {
            $this->warn('Some translations failed. Check the log for details.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
