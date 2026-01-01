<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Order;

class OrdersIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_orders_index_shows_user_orders()
    {
        $user = User::factory()->create();

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 100,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->get('/orders')
            ->assertStatus(200)
            ->assertSee((string) $order->id);
    }
}
