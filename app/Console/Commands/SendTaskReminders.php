<?php

namespace App\Console\Commands;

use App\Services\TaskReminderService;
use Illuminate\Console\Command;

class SendTaskReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send {--force : Force send reminders tanpa checking time}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send task reminder notifications ke mahasiswa';

    /**
     * Execute the console command.
     */
    public function handle(TaskReminderService $reminderService): int
    {
        $this->info('🚀 Starting task reminders sending...');
        
        try {
            $result = $reminderService->sendAllReminders();

            $this->info('');
            $this->info('📊 Results:');
            $this->info("   Total to send: {$result['total']}");
            $this->line("   ✅ Sent: {$result['sent']}");
            $this->line("   ❌ Failed: {$result['failed']}");
            
            if (!empty($result['details'])) {
                $this->info('');
                $this->info('📋 Details:');
                foreach ($result['details'] as $detail) {
                    $this->line("   - Task: {$detail['task_title']}");
                    $this->line("     User: {$detail['user_name']}");
                    $this->line("     Type: {$detail['type']}");
                }
            }

            $this->info('');
            $this->info('✅ Reminders sending completed!');
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("❌ Error: {$e->getMessage()}");
            return Command::FAILURE;
        }
    }
}
