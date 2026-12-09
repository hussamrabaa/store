<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class HomeProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_only_the_latest_ten_public_products(): void
    {
        $products = $this->createProducts(12);

        $products->each(function (Product $product, int $index): void {
            Product::query()
                ->whereKey($product->getKey())
                ->update(['created_at' => now()->subMinutes(12 - $index)]);
        });

        $response = $this->get(route('home'));

        $response->assertOk();

        // The ten newest products (Item-12 down to Item-03) are shown.
        foreach (range(12, 3) as $position) {
            $response->assertSee(sprintf('Item-%02d', $position));
        }

        // The two oldest products fall outside the latest-ten window.
        $response->assertDontSee('Item-02');
        $response->assertDontSee('Item-01');
    }

    public function test_home_page_does_not_show_non_public_products(): void
    {
        Product::factory()->create(['name_en' => 'Public Widget']);
        Product::factory()->draft()->create(['name_en' => 'Draft Widget']);
        Product::factory()->privateProduct()->create(['name_en' => 'Private Widget']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Public Widget')
            ->assertDontSee('Draft Widget')
            ->assertDontSee('Private Widget');
    }

    public function test_home_page_renders_the_product_slider(): void
    {
        $this->createProducts(4);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('x-data="productSlider"', false)
            ->assertSee('x-ref="viewport"', false)
            ->assertSee(__('Previous products'))
            ->assertSee(__('Next products'));
    }

    /**
     * @return Collection<int, Product>
     */
    private function createProducts(int $count): Collection
    {
        return Product::factory()
            ->count($count)
            ->sequence(fn ($sequence) => ['name_en' => sprintf('Item-%02d', $sequence->index + 1)])
            ->create();
    }
}
