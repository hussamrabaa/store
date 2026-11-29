<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTranslationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('uploads');
    }

    public function test_english_product_is_translated_to_arabic_on_create(): void
    {
        $this->fakeTranslation('تي شيرت كلاسيكي');

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), [
                'name_en' => 'Classic Tee',
                'description_en' => 'A comfortable everyday t-shirt.',
                'price' => 19.99,
                'image' => UploadedFile::fake()->image('tee.jpg'),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();

        $this->assertSame('Classic Tee', $product->name_en);
        $this->assertSame('تي شيرت كلاسيكي', $product->name_ar);
        $this->assertSame('تي شيرت كلاسيكي', $product->description_ar);
    }

    public function test_arabic_product_is_translated_to_english_on_create(): void
    {
        $this->fakeTranslation('Classic Tee');

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), [
                'name_ar' => 'تي شيرت كلاسيكي',
                'description_ar' => 'تي شيرت مريح لكل يوم.',
                'price' => 19.99,
                'image' => UploadedFile::fake()->image('tee.jpg'),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();

        $this->assertSame('تي شيرت كلاسيكي', $product->name_ar);
        $this->assertSame('Classic Tee', $product->name_en);
        $this->assertSame('Classic Tee', $product->description_en);
    }

    public function test_storefront_shows_the_name_for_the_active_locale(): void
    {
        $this->makeProduct([
            'name_ar' => 'تي شيرت كلاسيكي',
            'description_ar' => 'تي شيرت مريح لكل يوم.',
        ]);

        $this->withSession(['locale' => 'ar'])
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('تي شيرت كلاسيكي');

        $this->withSession(['locale' => 'en'])
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Classic Tee');
    }

    public function test_product_is_saved_when_translation_fails(): void
    {
        Http::fake([
            '*translate.googleapis.com*' => Http::response([], 500),
            '*api.mymemory.translated.net*' => Http::response([], 500),
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), [
                'name_en' => 'Classic Tee',
                'description_en' => 'A comfortable everyday t-shirt.',
                'price' => 19.99,
                'image' => UploadedFile::fake()->image('tee.jpg'),
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('warning');

        $product = Product::firstOrFail();

        $this->assertNull($product->name_ar);
        $this->assertSame('Classic Tee', $product->name);
    }

    public function test_retranslate_overwrites_the_selected_language(): void
    {
        $this->fakeTranslation('جديد');

        $product = $this->makeProduct([
            'name_ar' => 'قديم',
            'description_ar' => 'وصف قديم',
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.products.update', $product), [
                'name_en' => 'Classic Tee',
                'name_ar' => 'قديم',
                'description_en' => 'A comfortable everyday t-shirt.',
                'description_ar' => 'وصف قديم',
                'price' => 19.99,
                'retranslate_ar' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertSame('جديد', $product->fresh()->name_ar);
    }

    public function test_manual_translation_is_kept_when_not_retranslating(): void
    {
        $this->fakeTranslation('جديد');

        $product = $this->makeProduct([
            'name_ar' => 'قديم',
            'description_ar' => 'وصف قديم',
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.products.update', $product), [
                'name_en' => 'Classic Tee',
                'name_ar' => 'قديم',
                'description_en' => 'A comfortable everyday t-shirt.',
                'description_ar' => 'وصف قديم',
                'price' => 19.99,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertSame('قديم', $product->fresh()->name_ar);
    }

    public function test_both_retranslate_options_cannot_be_selected(): void
    {
        $product = $this->makeProduct();

        $this->actingAs($this->admin())
            ->put(route('admin.products.update', $product), [
                'name_en' => 'Classic Tee',
                'description_en' => 'A comfortable everyday t-shirt.',
                'price' => 19.99,
                'retranslate_ar' => '1',
                'retranslate_en' => '1',
            ])
            ->assertSessionHasErrors('retranslate_ar');
    }

    public function test_falls_back_to_mymemory_when_google_fails(): void
    {
        Http::fake([
            '*translate.googleapis.com*' => Http::response([], 429),
            '*api.mymemory.translated.net*' => Http::response([
                'responseStatus' => 200,
                'responseData' => ['translatedText' => 'تي شيرت احتياطي'],
            ], 200),
        ]);

        $product = $this->makeProduct();

        $this->artisan('products:translate')->assertSuccessful();

        $this->assertSame('تي شيرت احتياطي', $product->fresh()->name_ar);
    }

    public function test_command_fills_missing_translations(): void
    {
        $this->fakeTranslation('ترجمة');

        $product = $this->makeProduct();

        $this->artisan('products:translate')->assertSuccessful();

        $this->assertSame('ترجمة', $product->fresh()->name_ar);
    }

    public function test_command_force_overwrites_existing_translations(): void
    {
        $this->fakeTranslation('جديد');

        $product = $this->makeProduct([
            'name_ar' => 'قديم',
            'description_ar' => 'وصف قديم',
        ]);

        $this->artisan('products:translate --force')->assertSuccessful();

        $this->assertSame('جديد', $product->fresh()->name_ar);
    }

    public function test_admin_can_view_the_product_forms(): void
    {
        $admin = $this->admin();
        $product = $this->makeProduct();

        $this->actingAs($admin)->get(route('admin.products.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products.edit', $product))->assertOk();
    }

    public function test_retranslate_action_refreshes_translations(): void
    {
        $this->fakeTranslation('جديد');

        $product = $this->makeProduct([
            'name_ar' => 'قديم',
            'description_ar' => 'وصف قديم',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.products.retranslate', $product), ['from' => 'en'])
            ->assertRedirect(route('admin.products.index'));

        $this->assertSame('جديد', $product->fresh()->name_ar);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name_en' => 'Classic Tee',
            'description_en' => 'A comfortable everyday t-shirt.',
            'price' => 19.99,
            'user_id' => $this->admin()->id,
        ], $overrides));
    }

    private function fakeTranslation(string $translated): void
    {
        Http::fake([
            '*translate.googleapis.com*' => Http::response([
                [
                    [$translated, 'source', null, null, 10],
                ],
            ], 200),
        ]);
    }
}
