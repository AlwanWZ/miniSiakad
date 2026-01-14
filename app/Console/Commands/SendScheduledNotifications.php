<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendScheduledNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-scheduled-notifications {--time=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled notifications at the specified time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $service = app(NotificationService::class);
        
        $this->info('Sending scheduled notifications...');
        
        try {
            $service->sendScheduledNotifications();
            $this->info('Scheduled notifications sent successfully!');
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}
