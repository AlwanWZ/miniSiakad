<?php

namespace App\Console\Commands;

use App\Models\FcmToken;
use App\Models\User;
use App\Services\FcmNotificationService;
use Illuminate\Console\Command;

class TestFcm extends Command
{
    protected $signature = 'fcm:test';
    protected $description = 'Test FCM token and send notification';

    public function handle()
    {
        $this->info('=== FCM TEST ===');
        $this->newLine();

        // Check tokens
        $count = FcmToken::count();
        $this->info("Total FCM Tokens in DB: $count");
        $this->newLine();

        if ($count > 0) {
            $token = FcmToken::latest()->first();
            $this->info('=== LATEST TOKEN ===');
            $this->line("User ID: {$token->user_id}");
            $this->line("Token: " . substr($token->token, 0, 50) . "...");
            $this->line("Is Active: " . ($token->is_active ? 'YES' : 'NO'));
            $this->line("Last Used: {$token->last_used_at}");
            $this->newLine();
        } else {
            $this->warn('⚠️ NO TOKENS FOUND IN DATABASE');
            $this->newLine();
        }

        // Send test notification
        $this->info('=== SEND TEST NOTIFICATION ===');
        $user = User::find(1);
        
        if ($user) {
            $this->info("Sending to User: {$user->name} (ID: {$user->id})");
            
            try {
                $service = new FcmNotificationService();
                $result = $service->sendToUser(
                    $user,
                    'Test Notification',
                    'This is a test message from FCM. Check your desktop!'
                );
                
                $this->info('✅ Notification sent!');
                $this->newLine();
                $this->info('Result:');
                $this->line(json_encode($result, JSON_PRETTY_PRINT));
                
                if ($result['success'] > 0) {
                    $this->info('✅ SUCCESS! Check your desktop for notification!');
                } else {
                    $this->error('❌ No tokens sent. Check logs.');
                }
            } catch (\Exception $e) {
                $this->error('❌ Error: ' . $e->getMessage());
            }
        } else {
            $this->error('❌ User with ID 1 not found');
        }
    }
}
