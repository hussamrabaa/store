<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductSizesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_product_with_sizes_in_standard_order(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name_en' => 'Sized Tee',
                'description_en' => 'A tee with sizes.',
                'price' => 39.99,
                'status' => Product::STATUS_PUBLIC,
                'image' => UploadedFile::fake()->image('tee.png', 800, 800),
                'sizes' => ['L', 'S', 'XL'],
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();

        $this->assertSame(['S', 'L', 'XL'], $product->sizes);
        $this->assertTrue($product->hasSizes());
    }

    public function test_admin_can_update_product_sizes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->sizes(['S', 'M'])->create();

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name_en' => $product->name_en,
                'description_en' => $product->description_en,
                'price' => $product->price,
                'status' => $product->status,
                'sizes' => ['XL', 'XS'],
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertSame(['XS', 'XL'], $product->refresh()->sizes);
    }

    public function test_admin_can_remove_all_sizes_from_a_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->sizes(['S', 'M'])->create();

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name_en' => $product->name_en,
                'description_en' => $product->description_en,
                'price' => $product->price,
                'status' => $product->status,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertNull($product->refresh()->sizes);
        $this->assertFalse($product->hasSizes());
    }

    public function test_admin_cannot_save_an_unknown_size(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name_en' => 'Unknown Size',
                'description_en' => 'Not a real size.',
                'price' => 10,
                'status' => Product::STATUS_PUBLIC,
                'image' => UploadedFile::fake()->image('unknown.png', 800, 800),
                'sizes' => ['XXXL'],
            ])
            ->assertSessionHasErrors('sizes.0');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_size_validation_errors_render_on_the_form(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.products.create'))
            ->followingRedirects()
            ->post(route('admin.products.store'), [
                'name_en' => 'Unknown Size',
                'description_en' => 'Not a real size.',
                'price' => 10,
                'status' => Product::STATUS_PUBLIC,
                'image' => UploadedFile::fake()->image('unknown.png', 800, 800),
                'sizes' => ['XXXL'],
            ])
            ->assertOk()
            ->assertSee('invalid');
    }

    public function test_product_page_shows_a_size_selector_for_sized_products(): void
    {
        $product = Product::factory()->sizes(['S', 'M', 'L', 'XL'])->create();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee(__('Size'))
            ->assertSee('XL');
    }

    public function test_product_cards_link_sized_products_to_the_product_page(): void
    {
        Product::factory()->sizes(['S', 'M'])->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(__('Select size'))
            ->assertSee(route('products.show', Product::firstOrFail()), false);
    }

    public function test_checkout_stores_the_selected_size_on_the_order_item(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->sizes(['S', 'M', 'L'])->create();

        $this->actingAs($user)
            ->postJson(route('checkout.store'), $this->checkoutPayload($product, 'M'))
            ->assertCreated();

        $order = Order::firstOrFail();

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'size' => 'M',
            'quantity' => 1,
        ]);
    }

    public function test_checkout_rejects_a_sized_product_without_a_size(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->sizes(['S', 'M', 'L'])->create();

        $this->actingAs($user)
            ->postJson(route('checkout.store'), $this->checkoutPayload($product))
            ->assertStatus(422)
            ->assertJsonPath('message', __('Please choose a valid size for :product.', ['product' => $product->name]));

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_rejects_a_size_the_product_is_not_available_in(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->sizes(['S', 'M'])->create();

        $this->actingAs($user)
            ->postJson(route('checkout.store'), $this->checkoutPayload($product, '3XL'))
            ->assertStatus(422);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_products_without_sizes_can_still_be_checked_out_without_a_size(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->postJson(route('checkout.store'), $this->checkoutPayload($product))
            ->assertCreated();

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'size' => null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function checkoutPayload(Product $product, ?string $size = null): array
    {
        $line = ['id' => $product->id, 'qty' => 1];

        if ($size !== null) {
            $line['size'] = $size;
        }

        return [
            'email' => 'buyer@example.com',
            'phone' => '1234567890',
            'full_name' => 'Buyer Name',
            'address' => '1 Main Street',
            'city' => 'Springfield',
            'postal_code' => '12345',
            'country' => 'US',
            'method' => 'cod',
            'items' => json_encode([$line]),
        ];
    }
}
