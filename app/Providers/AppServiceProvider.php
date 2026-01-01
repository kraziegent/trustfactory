<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Inertia::share([
            'cartItemCount' => function () {
                if (auth()->check()) {
                    $cart = Cart::where('user_id', auth()->id())->first();
                    return $cart ? $cart->items()->sum('quantity') : 0;
                }
                return 0;
            },
        ]);
    }
}
