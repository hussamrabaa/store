<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductBackgroundRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_page_uses_the_products_own_color_background(): void
    {
        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
            'background_removed' => true,
            'background_type' => Product::BACKGROUND_COLOR,
            'background_color' => '#0f172a',
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('background-color: #0f172a;', false);
    }

    public function test_product_page_falls_back_to_the_store_default_color(): void
    {
        SiteSetting::current()->update([
            'product_background_type' => SiteSetting::BACKGROUND_COLOR,
            'product_background_color' => '#e0f2fe',
        ]);

        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
            'background_removed' => true,
            'background_type' => Product::BACKGROUND_DEFAULT,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('background-color: #e0f2fe;', false);
    }

    public function test_product_cards_use_the_resolved_background(): void
    {
        SiteSetting::current()->update([
            'product_background_type' => SiteSetting::BACKGROUND_IMAGE,
            'product_background_image' => 'backgrounds/site/default.png',
        ]);

        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
            'background_removed' => true,
            'background_type' => Product::BACKGROUND_DEFAULT,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee(asset('backgrounds/site/default.png'), false);
    }

    public function test_transparent_cutout_does_not_render_the_blurred_photo_backdrop(): void
    {
        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
            'background_removed' => true,
            'background_type' => Product::BACKGROUND_DEFAULT,
        ]);

        $html = $this->get(route('products.index'))->assertOk()->getContent();

        $this->assertStringNotContainsString('opacity-40 blur-2xl', $html);
    }

    public function test_regular_photo_still_renders_the_blurred_photo_backdrop(): void
    {
        $product = Product::factory()->create([
            'image' => 'products/photo.jpg',
            'background_removed' => false,
            'background_type' => Product::BACKGROUND_DEFAULT,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('opacity-40 blur-2xl', false);
    }

    public function test_cutout_cards_use_the_studio_backdrop_and_shadow(): void
    {
        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
            'background_removed' => true,
            'background_type' => Product::BACKGROUND_DEFAULT,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('product-stage', false)
            ->assertSee('drop-shadow-[0_18px_22px_rgba(15,23,42,0.22)]', false);
    }

    public function test_product_page_uses_the_studio_backdrop_for_cutouts(): void
    {
        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
            'background_removed' => true,
            'background_type' => Product::BACKGROUND_DEFAULT,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('product-stage', false)
            ->assertSee('drop-shadow-[0_22px_28px_rgba(15,23,42,0.22)]', false);
    }

    public function test_custom_background_overrides_the_studio_backdrop(): void
    {
        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
            'background_removed' => true,
            'background_type' => Product::BACKGROUND_COLOR,
            'background_color' => '#fef3c7',
        ]);

        $response = $this->get(route('products.index'))->assertOk();

        $response->assertSee('background-color: #fef3c7;', false);
        $response->assertDontSee('product-stage', false);
    }
}
