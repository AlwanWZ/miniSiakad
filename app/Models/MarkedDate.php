<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarkedDate extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'title',
        'description',
        'color',
        'type', // task_deadline, schedule_important, personal, announcement
        'related_model_type', // Task, Schedule, Announcement
        'related_model_id',
    ];

    protected $dates = [
        'date',
        'created_at',
        'updated_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
