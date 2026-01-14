<?php

namespace Database\Factories;

use App\Models\NotificationSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationSettingFactory extends Factory
{
    protected $model = NotificationSetting::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'task_notifications' => true,
            'schedule_notifications' => true,
            'message_notifications' => true,
            'announcement_notifications' => true,
            'email_notifications' => false,
            'quiet_hours_start' => '22:00',
            'quiet_hours_end' => '07:00',
            'notification_frequency' => 'all',
        ];
    }
}
