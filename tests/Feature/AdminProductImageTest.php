<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_product_with_a_removed_background_and_kept_original(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name_en' => 'Cutout Tee',
                'description_en' => 'A tee with the background removed.',
                'price' => 39.99,
                'status' => Product::STATUS_PUBLIC,
                'image' => UploadedFile::fake()->image('cutout.webp', 800, 800),
                'image_original' => UploadedFile::fake()->image('original.png', 800, 800),
                'background_removed' => 1,
                'background_type' => Product::BACKGROUND_COLOR,
                'background_color' => '#fef3c7',
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::first();

        $this->assertNotNull($product);
        $this->assertNotNull($product->image);
        $this->assertNotNull($product->image_original);
        $this->assertNotSame($product->image, $product->image_original);
        $this->assertTrue($product->background_removed);
        $this->assertSame(Product::BACKGROUND_COLOR, $product->background_type);
        $this->assertSame('#fef3c7', $product->background_color);

        Storage::disk('uploads')->assertExists($product->image);
        Storage::disk('uploads')->assertExists($product->image_original);
    }

    public function test_admin_can_restore_the_original_photo_when_updating(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
            'image_original' => 'products/original.png',
            'background_removed' => true,
        ]);
        Storage::disk('uploads')->put('products/cutout.webp', 'fake');
        Storage::disk('uploads')->put('products/original.png', 'fake');

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name_en' => $product->name_en,
                'description_en' => $product->description_en,
                'price' => $product->price,
                'status' => $product->status,
                'restore_original' => 1,
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame('products/original.png', $product->image);
        $this->assertNull($product->image_original);
        $this->assertFalse($product->background_removed);
        Storage::disk('uploads')->assertMissing('products/cutout.webp');
        Storage::disk('uploads')->assertExists('products/original.png');
    }

    public function test_admin_can_store_and_replace_a_product_background_image(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $product = Product::factory()->create([
            'image' => 'products/existing.png',
            'background_type' => Product::BACKGROUND_IMAGE,
            'background_image' => 'backgrounds/products/old.png',
        ]);
        Storage::disk('uploads')->put('products/existing.png', 'fake');
        Storage::disk('uploads')->put('backgrounds/products/old.png', 'fake');

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name_en' => $product->name_en,
                'description_en' => $product->description_en,
                'price' => $product->price,
                'status' => $product->status,
                'background_type' => Product::BACKGROUND_IMAGE,
                'background_image' => UploadedFile::fake()->image('new-background.png', 900, 900),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame(Product::BACKGROUND_IMAGE, $product->background_type);
        $this->assertNotNull($product->background_image);
        $this->assertNotSame('backgrounds/products/old.png', $product->background_image);
        Storage::disk('uploads')->assertMissing('backgrounds/products/old.png');
        Storage::disk('uploads')->assertExists($product->background_image);
    }

    public function test_deleting_a_product_removes_its_stored_images(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
            'image_original' => 'products/original.png',
            'background_image' => 'backgrounds/products/bg.png',
        ]);
        Storage::disk('uploads')->put('products/cutout.webp', 'fake');
        Storage::disk('uploads')->put('products/original.png', 'fake');
        Storage::disk('uploads')->put('backgrounds/products/bg.png', 'fake');

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('uploads')->assertMissing('products/cutout.webp');
        Storage::disk('uploads')->assertMissing('products/original.png');
        Storage::disk('uploads')->assertMissing('backgrounds/products/bg.png');
    }

    public function test_processed_image_must_not_exceed_four_megabytes(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name_en' => 'Huge Image',
                'description_en' => 'Too large.',
                'price' => 10,
                'status' => Product::STATUS_PUBLIC,
                'image' => UploadedFile::fake()->image('huge.png', 800, 800)->size(5000),
            ])
            ->assertSessionHasErrors('image');
    }
}
