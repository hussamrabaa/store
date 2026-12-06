<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAnimationTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_header_exposes_the_cart_animation_target(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-cart-target', false);
    }

    public function test_home_product_cards_expose_add_to_cart_hooks(): void
    {
        Product::factory()->count(2)->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-cart-add', false)
            ->assertSee('data-cart-image', false);
    }

    public function test_product_list_and_detail_pages_expose_add_to_cart_animation_hooks(): void
    {
        $product = Product::factory()->create([
            'image' => 'products/cutout.webp',
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('data-cart-add', false)
            ->assertSee('data-cart-image', false);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('data-cart-add', false)
            ->assertSee('data-cart-image', false);
    }

    public function test_cart_views_expose_removal_animation_hooks(): void
    {
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('data-cart-item', false)
            ->assertSee('data-cart-list', false)
            ->assertSee('removeAnimated', false)
            ->assertSee('clearAnimated', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-cart-item', false)
            ->assertSee('data-cart-list', false)
            ->assertSee('removeAnimated', false)
            ->assertSee('clearAnimated', false);
    }
}
