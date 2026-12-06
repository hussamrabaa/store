<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminStoreSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_the_store_settings_page(): void
    {
        $this->get(route('admin.settings.edit'))->assertRedirect(route('login'));
    }

    public function test_non_admin_users_cannot_access_the_store_settings_page(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->get(route('admin.settings.edit'))
            ->assertForbidden();
    }

    public function test_admin_can_view_the_store_settings_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee(__('Store settings'))
            ->assertSee(__('Default product background'));
    }

    public function test_admin_can_set_a_default_solid_background_color(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.settings.update'), [
                'product_background_type' => SiteSetting::BACKGROUND_COLOR,
                'product_background_color' => '#1e293b',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $settings = SiteSetting::current();

        $this->assertSame(SiteSetting::BACKGROUND_COLOR, $settings->product_background_type);
        $this->assertSame('#1e293b', $settings->product_background_color);
        $this->assertNull($settings->product_background_image);
    }

    public function test_admin_can_upload_a_default_background_image(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.settings.update'), [
                'product_background_type' => SiteSetting::BACKGROUND_IMAGE,
                'product_background_image' => UploadedFile::fake()->image('background.png', 1200, 1200),
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $settings = SiteSetting::current();

        $this->assertSame(SiteSetting::BACKGROUND_IMAGE, $settings->product_background_type);
        $this->assertNotNull($settings->product_background_image);
        Storage::disk('uploads')->assertExists($settings->product_background_image);
    }

    public function test_removing_the_default_background_image_resets_the_type(): void
    {
        Storage::fake('uploads');

        $settings = SiteSetting::current();
        $settings->update([
            'product_background_type' => SiteSetting::BACKGROUND_IMAGE,
            'product_background_image' => 'backgrounds/site/old.png',
        ]);
        Storage::disk('uploads')->put('backgrounds/site/old.png', 'fake');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.settings.update'), [
                'product_background_type' => SiteSetting::BACKGROUND_IMAGE,
                'remove_product_background_image' => 1,
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $settings = SiteSetting::current();

        $this->assertNull($settings->product_background_image);
        $this->assertSame(SiteSetting::BACKGROUND_NONE, $settings->product_background_type);
        Storage::disk('uploads')->assertMissing('backgrounds/site/old.png');
    }

    public function test_default_background_type_must_be_valid(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.settings.update'), [
                'product_background_type' => 'video',
            ])
            ->assertSessionHasErrors('product_background_type');
    }

    public function test_solid_background_requires_a_hex_color(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.settings.update'), [
                'product_background_type' => SiteSetting::BACKGROUND_COLOR,
                'product_background_color' => 'blue',
            ])
            ->assertSessionHasErrors('product_background_color');
    }
}
