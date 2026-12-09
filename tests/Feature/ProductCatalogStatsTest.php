<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_products_page_shows_catalog_stats(): void
    {
        Product::factory()->create([
            'name_en' => 'Budget Widget',
            'price' => 10,
        ]);

        $newest = Product::factory()->create([
            'name_en' => 'Premium Widget',
            'price' => 30,
        ]);

        $newestDate = $newest->fresh()->created_at->format('M j, Y');

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee(__('Price range'))
            ->assertSee(__('Average price'))
            ->assertSee(__('Newest arrival'))
            ->assertSee('$10.00 – $30.00')
            ->assertSee('$20.00')
            ->assertSee($newestDate);
    }

    public function test_all_products_page_shows_placeholders_when_empty(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('—');
    }
}
