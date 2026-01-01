<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DailySalesReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $items;
    public $date;

    public function __construct($items, $date)
    {
        $this->items = $items;
        $this->date = $date;
    }

    public function build()
    {
        return $this->subject('Daily Sales Report for ' . $this->date)
                    ->view('emails.daily_sales')
                    ->with(['items' => $this->items, 'date' => $this->date]);
    }
}
