<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;
use App\Jobs\SendLowStockNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockMail;

class SendLowStockNotificationNoProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_sends_empty_mail_when_configured()
    {
        Mail::fake();

        config(['app.low_stock_count' => 5]);
        config(['app.admin_email' => 'admin@example.com']);
        config(['app.low_stock_notify_when_clear' => true]);

        // create only products above threshold
        Product::factory()->create(['name' => 'Good Product A', 'stock_quantity' => 10, 'price' => 5]);
        Product::factory()->create(['name' => 'Good Product B', 'stock_quantity' => 20, 'price' => 15]);

        $job = new SendLowStockNotification();
        $job->handle();

        Mail::assertSent(LowStockMail::class, function ($mail) {
            // should receive an empty array for products
            return is_array($mail->products) && empty($mail->products);
        });
    }
}
