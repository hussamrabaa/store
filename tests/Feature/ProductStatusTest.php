<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_only_lists_public_products(): void
    {
        $public = Product::factory()->create(['name_en' => 'Visible Boots']);
        $draft = Product::factory()->draft()->create(['name_en' => 'Draft Boots']);
        $private = Product::factory()->privateProduct()->create(['name_en' => 'Private Boots']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($public->name_en);
        $response->assertDontSee($draft->name_en);
        $response->assertDontSee($private->name_en);
    }

    public function test_shop_page_only_lists_public_products(): void
    {
        $public = Product::factory()->create(['name_en' => 'Visible Boots']);
        $draft = Product::factory()->draft()->create(['name_en' => 'Draft Boots']);
        $private = Product::factory()->privateProduct()->create(['name_en' => 'Private Boots']);

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertSee($public->name_en);
        $response->assertDontSee($draft->name_en);
        $response->assertDontSee($private->name_en);
    }

    public function test_public_product_page_is_visible(): void
    {
        $product = Product::factory()->create();

        $this->get(route('products.show', $product))->assertOk();
    }

    public function test_draft_product_page_returns_404(): void
    {
        $product = Product::factory()->draft()->create();

        $this->get(route('products.show', $product))->assertNotFound();
    }

    public function test_private_product_page_returns_404(): void
    {
        $product = Product::factory()->privateProduct()->create();

        $this->get(route('products.show', $product))->assertNotFound();
    }

    public function test_related_products_only_include_public_products(): void
    {
        $product = Product::factory()->create();
        $publicRelated = Product::factory()->create(['name_en' => 'Public Related']);
        $draftRelated = Product::factory()->draft()->create(['name_en' => 'Draft Related']);
        $privateRelated = Product::factory()->privateProduct()->create(['name_en' => 'Private Related']);

        $response = $this->get(route('products.show', $product));

        $response->assertOk();
        $response->assertSee($publicRelated->name_en);
        $response->assertDontSee($draftRelated->name_en);
        $response->assertDontSee($privateRelated->name_en);
    }

    public function test_checkout_ignores_products_that_are_not_public(): void
    {
        $draft = Product::factory()->draft()->create();
        $private = Product::factory()->privateProduct()->create();

        $user = User::factory()->create();

        foreach ([$draft, $private] as $product) {
            $response = $this->actingAs($user)->postJson(route('checkout.store'), [
                'email' => 'customer@example.com',
                'phone' => '123456789',
                'full_name' => 'Test Customer',
                'address' => '1 Main Street',
                'city' => 'Springfield',
                'postal_code' => '12345',
                'country' => 'US',
                'method' => 'card',
                'items' => json_encode([['id' => $product->id, 'qty' => 1]]),
            ]);

            $response->assertStatus(422);
        }

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_accepts_public_products(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('checkout.store'), [
            'email' => 'customer@example.com',
            'phone' => '123456789',
            'full_name' => 'Test Customer',
            'address' => '1 Main Street',
            'city' => 'Springfield',
            'postal_code' => '12345',
            'country' => 'US',
            'method' => 'card',
            'items' => json_encode([['id' => $product->id, 'qty' => 1]]),
        ]);

        $response->assertCreated();
    }

    public function test_admin_can_create_a_product_with_a_status(): void
    {
        Http::fake();
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name_en' => 'Secret Product',
            'name_ar' => 'منتج سري',
            'description_en' => 'Hidden from the store.',
            'description_ar' => 'مخفي من المتجر.',
            'price' => 19.99,
            'status' => Product::STATUS_DRAFT,
            'image' => UploadedFile::fake()->image('product.jpg'),
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('name_en', 'Secret Product')->firstOrFail();
        $this->assertSame(Product::STATUS_DRAFT, $product->status);
    }

    public function test_admin_can_change_product_status(): void
    {
        Http::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create([
            'name_en' => 'Product',
            'name_ar' => 'منتج',
            'description_en' => 'Description',
            'description_ar' => 'وصف',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name_en' => $product->name_en,
            'name_ar' => $product->name_ar,
            'description_en' => $product->description_en,
            'description_ar' => $product->description_ar,
            'price' => $product->price,
            'status' => Product::STATUS_PRIVATE,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.products.index'));
        $this->assertSame(Product::STATUS_PRIVATE, $product->fresh()->status);
    }

    public function test_admin_cannot_set_an_invalid_status(): void
    {
        Http::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create([
            'name_en' => 'Product',
            'name_ar' => 'منتج',
            'description_en' => 'Description',
            'description_ar' => 'وصف',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name_en' => $product->name_en,
            'name_ar' => $product->name_ar,
            'description_en' => $product->description_en,
            'description_ar' => $product->description_ar,
            'price' => $product->price,
            'status' => 'archived',
        ]);

        $response->assertSessionHasErrors('status');
        $this->assertSame(Product::STATUS_PUBLIC, $product->fresh()->status);
    }

    public function test_admin_product_form_renders_visibility_selector(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('name="status"', false)
            ->assertSee('value="public"', false)
            ->assertSee('value="private"', false)
            ->assertSee('value="draft"', false);

        $product = Product::factory()->privateProduct()->create();

        $this->actingAs($admin)->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('name="status"', false)
            ->assertSee('value="private" selected', false);
    }

    public function test_admin_product_list_shows_visibility(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Product::factory()->draft()->create(['name_en' => 'Draft Product']);

        $response = $this->actingAs($admin)->get(route('admin.products.index'));

        $response->assertOk();
        $response->assertSee(__('Draft'));
        $response->assertSee(__('Visibility'));
    }
}
