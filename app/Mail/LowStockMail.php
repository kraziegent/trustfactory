<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Product;

class LowStockMail extends Mailable
{
    use Queueable, SerializesModels;

    public $products;

    /**
     * Accept an array of product details keyed by id.
     *
     * @param array $products
     */
    public function __construct(array $products)
    {
        $this->products = $products;
    }

    public function build()
    {
        $count = count($this->products);

        return $this->subject("Low stock alert: {$count} product(s) below threshold")
                    ->view('emails.low_stock')
                    ->with(['products' => $this->products]);
    }
}
