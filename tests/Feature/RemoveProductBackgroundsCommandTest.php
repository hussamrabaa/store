<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RemoveProductBackgroundsCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_converts_existing_product_images_and_keeps_the_original(): void
    {
        Storage::fake('uploads');

        $this->putSampleImage('products/shirt.png');

        $product = Product::factory()->create([
            'image' => 'products/shirt.png',
            'image_original' => null,
            'background_removed' => false,
        ]);

        $this->artisan('products:remove-backgrounds')->assertSuccessful();

        $product->refresh();

        $this->assertTrue($product->background_removed);
        $this->assertSame('products/shirt.png', $product->image_original);
        $this->assertNotSame('products/shirt.png', $product->image);
        Storage::disk('uploads')->assertExists('products/shirt.png');
        Storage::disk('uploads')->assertExists($product->image);
        $this->assertSame(127, $this->alphaAt($product->image, 2, 2));
    }

    public function test_it_skips_products_that_already_have_their_background_removed(): void
    {
        Storage::fake('uploads');

        $this->putSampleImage('products/shirt.png');

        $product = Product::factory()->create([
            'image' => 'products/shirt-cutout-existing.webp',
            'image_original' => 'products/shirt.png',
            'background_removed' => true,
        ]);
        Storage::disk('uploads')->put('products/shirt-cutout-existing.webp', 'existing');

        $this->artisan('products:remove-backgrounds')->assertSuccessful();

        $product->refresh();

        $this->assertSame('products/shirt-cutout-existing.webp', $product->image);
        $this->assertSame('products/shirt.png', $product->image_original);
    }

    public function test_all_reprocesses_from_the_original_and_removes_the_old_cutout(): void
    {
        Storage::fake('uploads');

        $this->putSampleImage('products/shirt.png');

        $product = Product::factory()->create([
            'image' => 'products/shirt.png',
            'image_original' => null,
            'background_removed' => false,
        ]);

        $this->artisan('products:remove-backgrounds')->assertSuccessful();

        $product->refresh();
        $firstCutout = $product->image;

        $this->artisan('products:remove-backgrounds', ['--all' => true])->assertSuccessful();

        $product->refresh();

        $this->assertNotSame($firstCutout, $product->image);
        $this->assertSame('products/shirt.png', $product->image_original);
        Storage::disk('uploads')->assertMissing($firstCutout);
        Storage::disk('uploads')->assertExists('products/shirt.png');
        Storage::disk('uploads')->assertExists($product->image);
    }

    public function test_dry_run_does_not_change_the_product(): void
    {
        Storage::fake('uploads');

        $this->putSampleImage('products/shirt.png');

        $product = Product::factory()->create([
            'image' => 'products/shirt.png',
            'image_original' => null,
            'background_removed' => false,
        ]);

        $this->artisan('products:remove-backgrounds', ['--dry-run' => true])->assertSuccessful();

        $product->refresh();

        $this->assertFalse($product->background_removed);
        $this->assertSame('products/shirt.png', $product->image);
        $this->assertNull($product->image_original);
    }

    public function test_missing_source_images_are_reported_as_failures(): void
    {
        Storage::fake('uploads');

        Product::factory()->create([
            'image' => 'products/missing.png',
            'background_removed' => false,
        ]);

        $this->artisan('products:remove-backgrounds')->assertFailed();
    }

    private function putSampleImage(string $path): void
    {
        $image = imagecreatetruecolor(100, 100);
        imagefilledrectangle($image, 0, 0, 99, 99, imagecolorallocate($image, 255, 255, 255));
        imagefilledrectangle($image, 30, 30, 70, 70, imagecolorallocate($image, 15, 15, 15));

        ob_start();
        imagepng($image);
        Storage::disk('uploads')->put($path, (string) ob_get_clean());
    }

    private function alphaAt(string $path, int $x, int $y): int
    {
        $image = imagecreatefromstring(
            file_get_contents(Storage::disk('uploads')->path($path)),
        );

        return (imagecolorat($image, $x, $y) >> 24) & 0x7F;
    }
}
