<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_checkout(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
    }

    public function test_guest_cannot_place_an_order(): void
    {
        $product = Product::factory()->create();

        // Web guests are redirected to log in...
        $this->post(route('checkout.store'), $this->checkoutPayload($product))->assertRedirect(route('login'));

        // ...and JSON clients get a 401.
        $this->postJson(route('checkout.store'), $this->checkoutPayload($product))->assertUnauthorized();

        // No order is ever created for a guest.
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_logged_in_user_can_open_checkout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('checkout.index'))->assertOk();
    }

    public function test_order_is_tracked_to_the_account_that_placed_it(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 20]);

        $response = $this->actingAs($user)->post(route('checkout.store'), $this->checkoutPayload($product));

        $response->assertCreated();

        $order = Order::latest('id')->first();

        $this->assertNotNull($order);
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame($user->id, $order->user->id);
        // The order shows up on the account that placed it.
        $this->assertTrue($user->orders()->whereKey($order->id)->exists());

        $this->actingAs($user)->get(route('dashboard.orders.index'))->assertOk()->assertSee($order->number);
        $this->actingAs($user)->get(route('dashboard.orders.show', $order))->assertOk();
    }

    public function test_order_cannot_be_tracked_without_an_account(): void
    {
        // No order should ever exist with a null user when going through checkout.
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)->post(route('checkout.store'), $this->checkoutPayload($product))->assertCreated();

        $this->assertDatabaseCount('orders', 1);
        $this->assertNotNull(Order::first()->user_id);
    }

    /**
     * @return array<string, string>
     */
    private function checkoutPayload(Product $product): array
    {
        return [
            'email' => 'buyer@example.com',
            'phone' => '5551234567',
            'full_name' => 'Test Buyer',
            'address' => '1 Test St',
            'city' => 'Testville',
            'postal_code' => '12345',
            'country' => 'United States',
            'method' => 'card',
            'items' => json_encode([['id' => $product->id, 'qty' => 1]]),
        ];
    }
}
