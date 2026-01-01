<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Console\Scheduling\Schedule;
use App\Console\Commands\SendDailySalesReport;
use App\Jobs\SendLowStockNotification;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        SendDailySalesReport::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // Run nightly at 20:00
        $schedule->command('report:daily-sales')->dailyAt('20:00');
        $schedule->job(SendLowStockNotification::class)->dailyAt('21:00');
    }

    protected function commands()
    {
        // load commands if any
    }
}
