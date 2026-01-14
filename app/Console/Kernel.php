<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Send scheduled notifications every minute
        // In production, adjust to your needs (e.g., every 5 minutes, hourly, etc.)
        $schedule->command('app:send-scheduled-notifications')
            ->everyMinute()
            ->withoutOverlapping()
            ->runInBackground();

        // Alternative: Run at specific times
        // $schedule->command('app:send-scheduled-notifications')
        //     ->dailyAt('06:00')  // 6 AM daily
        //     ->then(function () {
        //         // Daily notifications for regular classes
        //     });

        // $schedule->command('app:send-scheduled-notifications')
        //     ->dailyAt('15:00')  // 3 PM daily
        //     ->then(function () {
        //         // Daily notifications for evening classes
        //     });
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
