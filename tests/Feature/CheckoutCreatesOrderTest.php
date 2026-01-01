<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;

class CheckoutCreatesOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_order_with_pending_status_and_address()
    {
        $user = User::factory()->create();

        $product = Product::factory()->create(['price' => 10, 'stock_quantity' => 100]);

        $cart = Cart::create(['user_id' => $user->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price_at_added' => 10,
        ]);

        $this->actingAs($user)
            ->post('/checkout', [
                'address_line1' => '123 Test St',
                'city' => 'Testville',
                'postal_code' => '12345',
                'country' => 'Testland',
                'phone' => '555-1234',
            ])
            ->assertRedirect('/orders');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'pending',
            'address_line1' => '123 Test St',
            'city' => 'Testville',
        ]);
    }
}
