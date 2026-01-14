<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'task_notifications',
        'schedule_notifications',
        'message_notifications',
        'announcement_notifications',
        'email_notifications',
        'quiet_hours_start',
        'quiet_hours_end',
        'notification_frequency',
    ];

    protected $casts = [
        'task_notifications' => 'boolean',
        'schedule_notifications' => 'boolean',
        'message_notifications' => 'boolean',
        'announcement_notifications' => 'boolean',
        'email_notifications' => 'boolean',
        'quiet_hours_start' => 'datetime',
        'quiet_hours_end' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isInQuietHours()
    {
        if (!$this->quiet_hours_start || !$this->quiet_hours_end) {
            return false;
        }

        $now = now();
        $start = $now->copy()->setTimeFromTimeString($this->quiet_hours_start);
        $end = $now->copy()->setTimeFromTimeString($this->quiet_hours_end);

        if ($start < $end) {
            return $now->between($start, $end);
        }

        return $now->greaterThanOrEqualTo($start) || $now->lessThanOrEqualTo($end);
    }

    public function canReceiveNotification($type)
    {
        $key = $type . '_notifications';
        return $this->$key ?? true;
    }
}
