<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('dashboard.orders.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_lands_on_the_main_website(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
    }

    public function test_admin_login_lands_on_the_main_website(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => bcrypt('password')]);

        $response = $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
    }

    public function test_user_sees_account_hub_without_admin_entry(): void
    {
        $user = User::factory()->create(['role' => 'user', 'name' => 'Jane']);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee(__('My account'));
        $response->assertSee(__('Track orders'));
        $response->assertSee(__('Your profile'));
        $response->assertSee(__('Edit information'));
        $response->assertSee(__('View storefront'));
        $response->assertDontSee(__('Admin Dashboard'));
        $response->assertDontSee(__('Manage products'));
    }

    public function test_editor_gets_direct_admin_entry_but_not_admin_dashboard(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $response = $this->actingAs($editor)->get(route('dashboard'));

        $response->assertOk();
        // Editors manage products/orders inside the admin area...
        $response->assertSee(__('Manage products'));
        $response->assertSee(__('Manage orders'));
        $response->assertSee(route('admin.products.index'), false);
        $response->assertSee(route('admin.orders.index'), false);
        // ...but cannot see or open the admin dashboard.
        $response->assertDontSee(__('Admin Dashboard'));
        $response->assertDontSee(route('admin.dashboard'), false);
    }

    public function test_admin_sees_user_area_and_admin_dashboard_entry(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee(__('Track orders'));
        $response->assertSee(__('Your profile'));
        // Admins manage the store only inside the admin dashboard.
        $response->assertSee(__('Admin Dashboard'));
        $response->assertSee(route('admin.dashboard'), false);
    }

    public function test_admin_cannot_manage_store_outside_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        // No store-management shortcuts on the main website account page.
        $response->assertDontSee(__('Manage products'));
        $response->assertDontSee(__('Manage orders'));
        $response->assertDontSee(route('admin.products.index'), false);
        $response->assertDontSee(route('admin.orders.index'), false);
    }

    public function test_regular_user_cannot_enter_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_editor_cannot_enter_admin_dashboard(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_editor_cannot_enter_user_management(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_editor_can_still_manage_products_and_orders(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.orders.index'))->assertOk();
    }

    public function test_admin_can_enter_admin_dashboard_with_stats(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Product::factory()->count(2)->create(['user_id' => $admin->id]);
        Order::factory()->create(['status' => Order::STATUS_PENDING]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee(__('Admin Dashboard'));
        $response->assertSee(__('Products'));
        $response->assertSee(__('Orders'));
        $response->assertSee(__('Users'));
        $response->assertSee(route('dashboard'), false);
    }

    public function test_admin_can_also_use_the_user_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // From the admin dashboard back to the account hub, and on to user areas.
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('dashboard'))->assertOk()->assertSee(__('Track orders'));
        $this->actingAs($admin)->get(route('dashboard.orders.index'))->assertOk();
        $this->actingAs($admin)->get(route('profile.edit'))->assertOk();
    }

    public function test_user_sees_only_their_own_orders(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $mine = Order::factory()->for($user)->create(['number' => 'ORD-MINE0001']);
        Order::factory()->for($user)->create(['number' => 'ORD-MINE0002']);
        $theirs = Order::factory()->for($other)->create(['number' => 'ORD-THEIRS01']);

        $response = $this->actingAs($user)->get(route('dashboard.orders.index'));

        $response->assertOk();
        $response->assertSee($mine->number);
        $response->assertSee('ORD-MINE0002');
        $response->assertDontSee($theirs->number);
    }

    public function test_order_detail_shows_tracking_and_items(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->for($user)->create([
            'status' => Order::STATUS_PROCESSING,
            'number' => 'ORD-DETAIL1',
        ]);
        OrderItem::factory()->for($order)->for($product)->create(['name' => 'Fancy Widget']);

        $response = $this->actingAs($user)->get(route('dashboard.orders.show', $order));

        $response->assertOk();
        $response->assertSee($order->number);
        $response->assertSee(__('Order tracking'));
        $response->assertSee(__('Processing'));
        $response->assertSee('Fancy Widget');
        $response->assertSee(__('Shipping address'));
        $response->assertSee(__('Payment method'));
    }

    public function test_user_cannot_view_another_users_order(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::factory()->for($other)->create();

        $this->actingAs($user)->get(route('dashboard.orders.show', $order))->assertNotFound();
    }

    public function test_unknown_order_returns_404(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard.orders.show', 999999))->assertNotFound();
    }

    public function test_profile_is_reachable_from_account_area(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertOk();
        $response->assertSee(__('My account'));
        $response->assertSee(__('My orders'));
    }

    public function test_account_pages_are_part_of_the_main_website(): void
    {
        $user = User::factory()->create();

        foreach ([route('dashboard'), route('dashboard.orders.index'), route('profile.edit')] as $url) {
            $response = $this->actingAs($user)->get($url);

            $response->assertOk();
            // Storefront layout renders the main site header/footer, not the separate dashboard chrome.
            $response->assertSee(__('Free shipping on all orders over $50 — 30-day easy returns'));
            $response->assertSee(__('Made with care.'));
            $response->assertDontSee('admin.dashboard', false);
        }
    }

    public function test_logged_in_main_website_shows_profile_dropdown_without_get_started(): void
    {
        $user = User::factory()->create(['name' => 'Jane']);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee(__('My account'));
        $response->assertSee(__('My orders'));
        $response->assertSee(__('Profile'));
        $response->assertSee(__('Log Out'));
        $response->assertSee(route('dashboard'), false);
        $response->assertSee(route('profile.edit'), false);
        $response->assertDontSee(__('Get started'));
    }

    public function test_guest_main_website_has_log_in_without_get_started(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(__('Log in'));
        $response->assertDontSee(__('Get started'));
    }
}
