<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\DailySalesReportMail;
use App\Models\OrderItem;

class SendDailySalesReport extends Command
{
    protected $signature = 'report:daily-sales';

    protected $description = 'Send a daily sales report of products sold today to admin email';

    public function handle()
    {
        $today = now()->startOfDay();
        $items = OrderItem::whereHas('order', function ($q) use ($today) {
            $q->where('created_at', '>=', $today);
        })->with('product')
          ->get()
          ->groupBy('product_id')
          ->map(function ($group) {
              return [
                  'product' => $group->first()->product,
                  'quantity' => $group->sum('quantity'),
                  'revenue' => $group->sum(function ($it) { return $it->quantity * $it->price; }),
              ];
          })->values();

        $admin = env('ADMIN_EMAIL', 'admin@example.com');
        Mail::to($admin)->send(new DailySalesReportMail($items, now()->toDateString()));

        $this->info('Daily sales report sent.');
        return 0;
    }
}
