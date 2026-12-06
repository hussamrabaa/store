<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_links_to_site_settings_page(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(__('Site settings'));
        $response->assertSee(route('settings'), false);
    }

    public function test_storefront_pages_render_site_settings(): void
    {
        $this->get(route('products.index'))->assertOk()->assertSee(__('Site settings'));
        $this->get(route('cart.index'))->assertOk()->assertSee(__('Site settings'));
    }

    public function test_storefront_desktop_header_renders_theme_and_language_switchers(): void
    {
        $product = Product::factory()->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(__('Toggle dark mode'))
            ->assertSee(__('Switch language'));

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee(__('Toggle dark mode'))
            ->assertSee(__('Switch language'));

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee(__('Toggle dark mode'))
            ->assertSee(__('Switch language'));
    }

    public function test_settings_page_renders_full_panel(): void
    {
        $response = $this->get(route('settings'));

        $response->assertOk();
        $response->assertSee(__('Site settings'));
        $response->assertSee(__('Appearance'));
        $response->assertSee(__('Light'));
        $response->assertSee(__('Dark'));
        $response->assertSee(__('Language'));
        $response->assertSee('English');
        $response->assertSee('العربية');
        $response->assertSee(__('Tilt effect'));
        $response->assertSee(route('locale.switch', 'en'), false);
        $response->assertSee(route('locale.switch', 'ar'), false);
    }

    public function test_tilt_effect_is_not_gated_by_x_show_support(): void
    {
        $html = $this->get(route('settings'))->assertOk()->getContent();

        $this->assertStringContainsString(__('Tilt effect'), $html);
        $this->assertStringNotContainsString('x-show="tiltSupported"', $html);
    }

    public function test_locale_switch_updates_session_and_redirects_back(): void
    {
        $response = $this->get(route('locale.switch', 'ar'), ['referer' => route('home')]);

        $response->assertRedirect();
        $this->assertSame('ar', session('locale'));

        $this->get(route('locale.switch', 'en'));
        $this->assertSame('en', session('locale'));
    }

    public function test_unknown_locale_is_404(): void
    {
        $this->get(route('locale.switch', 'fr'))->assertNotFound();
    }
}
