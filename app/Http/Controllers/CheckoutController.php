<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->with('items.product')->first();

        $data = $request->validate([
            'address_line1' => 'nullable|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
        ]);

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        DB::transaction(function() use($cart, $user, $data) {
            $total = 0;

            foreach ($cart->items as $item) {
                $total += $item->quantity * $item->price_at_added;
            }

            // save address to cart (so user can come back) and attach to order
            if ($cart) {
                $cart->update($data);
            }

            $orderData = array_merge(['user_id' => $user->id, 'total' => $total, 'status' => Order::STATUS_PENDING], $data);

            $order = Order::create($orderData);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price_at_added,
                ]);

                $product = Product::find($item->product_id);

                if ($product) {
                    $product->decreaseStock($item->quantity);
                }
            }

            // clear cart items but keep cart record and saved address
            if ($cart) {
                $cart->items()->delete();
            }
        });

        return redirect()->route('orders.index')->with('success', 'Checkout complete. Order created.');
    }
}
