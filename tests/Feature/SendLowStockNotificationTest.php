<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;
use App\Jobs\SendLowStockNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockMail;

class SendLowStockNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_sends_mail_with_low_stock_products()
    {
        Mail::fake();

        config(['app.low_stock_count' => 5]);
        config(['app.admin_email' => 'admin@example.com']);

        // create some products above and below threshold
        Product::factory()->create(['name' => 'Good Product', 'stock_quantity' => 10, 'price' => 5]);
        $low1 = Product::factory()->create(['name' => 'Low Product A', 'stock_quantity' => 3, 'price' => 2]);
        $low2 = Product::factory()->create(['name' => 'Low Product B', 'stock_quantity' => 0, 'price' => 1]);

        // run job
        $job = new SendLowStockNotification();
        $job->handle();

        Mail::assertSent(LowStockMail::class, function ($mail) use ($low1, $low2) {
            $products = $mail->products;
            return is_array($products)
                && array_key_exists($low1->id, $products)
                && array_key_exists($low2->id, $products)
                && $products[$low1->id]['name'] === $low1->name;
        });
    }
}
