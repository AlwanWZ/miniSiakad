<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $message
 * @property string $type
 * @property string $frequency
 * @property \Carbon\Carbon|null $send_time
 * @property \Carbon\Carbon|null $send_date
 * @property array $days
 * @property string $related_type
 * @property array $data
 * @property bool $is_active
 * @property \Carbon\Carbon|null $last_sent_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class NotificationSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'frequency',
        'send_time',
        'days',
        'send_date',
        'is_active',
        'related_type',
        'data',
        'last_sent_at',
    ];

    protected $casts = [
        'days' => 'array',
        'data' => 'array',
        'is_active' => 'boolean',
        'send_time' => 'datetime',
        'send_date' => 'date',
        'last_sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shouldSendToday()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->frequency === 'once' && $this->send_date < now()->toDateString()) {
            return false;
        }

        if ($this->frequency === 'daily') {
            return true;
        }

        if ($this->frequency === 'weekly') {
            $today = now()->format('l');
            return in_array($today, $this->days ?? []);
        }

        return false;
    }
}
