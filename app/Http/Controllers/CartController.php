<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    protected function getCartForUser($user)
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    public function show(Request $request)
    {
        $cart = $this->getCartForUser($request->user());
        $cart->load('items.product');
        return Inertia::render('Cart/Show', ['cart' => $cart]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $qty = $data['quantity'] ?? 1;

        $cart = $this->getCartForUser($request->user());

        $item = CartItem::where('cart_id', $cart->id)->where('product_id', $product->id)->first();

        if ($item) {
            $item->quantity += $qty;
            $item->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'price_at_added' => $product->price,
            ]);
        }

        return redirect()->back();
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:0',
        ]);

        $item = CartItem::findOrFail($data['item_id']);
        if ($data['quantity'] === 0) {
            $item->delete();
        } else {
            $item->quantity = $data['quantity'];
            $item->save();
        }

        return redirect()->back();
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:cart_items,id',
        ]);

        $item = CartItem::findOrFail($data['item_id']);
        $item->delete();
        return redirect()->back();
    }
}
