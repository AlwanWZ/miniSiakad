<?php

namespace Database\Seeders;

use App\Models\NotificationSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create notification settings for all users who don't have them
        User::all()->each(function (User $user) {
            NotificationSetting::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'task_notifications' => true,
                    'schedule_notifications' => true,
                    'message_notifications' => true,
                    'announcement_notifications' => true,
                    'email_notifications' => false,
                    'quiet_hours_start' => '22:00',
                    'quiet_hours_end' => '07:00',
                    'notification_frequency' => 'all',
                ]
            );
        });
    }
}
