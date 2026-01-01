<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockMail;

class SendLowStockNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
    }

    public function handle()
    {
        $admin = config('app.admin_email');
        $lowStock = config('app.low_stock_count');
        $lowProducts = [];

        Product::query()
            ->where('stock_quantity', '<=', $lowStock)
            ->chunk(100, function($products) use (&$lowProducts, $lowStock) {
                foreach ($products as $product) {
                    $lowProducts[$product->id] = [
                        'id' => $product->id,
                        'name' => $product->name,
                        'stock_quantity' => $product->stock_quantity,
                        'price' => $product->price,
                        'low_stock_count' => $lowStock,
                    ];
                }
            });

        $notifyWhenClear = config('app.low_stock_notify_when_clear', false);

        if ($admin && (!empty($lowProducts) || $notifyWhenClear)) {
            // if notifyWhenClear is true and there are no low products, we still
            // pass an empty array to the mailable which will render a 'none'
            // message in the email body.
            Mail::to($admin)->send(new LowStockMail($lowProducts));
        }
    }
}
