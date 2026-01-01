<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Mail\LowStockMail;

class LowStockMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_mail_builds_and_contains_product_rows()
    {
        $products = [
            1 => ['id' => 1, 'name' => 'Prod A', 'stock_quantity' => 2, 'price' => 9.99, 'low_stock_count' => 5],
            2 => ['id' => 2, 'name' => 'Prod B', 'stock_quantity' => 1, 'price' => 4.5, 'low_stock_count' => 5],
        ];

        $mail = new LowStockMail($products);
        $rendered = $mail->render();

        $this->assertStringContainsString('Low stock alert', $rendered);
        $this->assertStringContainsString('Prod A', $rendered);
        $this->assertStringContainsString('Prod B', $rendered);
        $this->assertStringContainsString('2', $rendered);
    }
}
