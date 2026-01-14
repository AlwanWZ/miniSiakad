<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'course',
        'level',
        'due_date',
        'status',
        'progress',
        'created_by',
        'task_type', // 'user_created' atau 'dosen_created'
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get reminders untuk task ini
     */
    public function reminders()
    {
        return $this->hasMany(TaskReminder::class);
    }

    /**
     * Get active reminders
     */
    public function activeReminders()
    {
        return $this->reminders()->active();
    }

    /**
     * Scope: Get tasks yang belum dikerjakan
     */
    public function scopePending($query)
    {
        return $query->whereNotIn('status', ['completed', 'submitted']);
    }

    /**
     * Get creator info
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if task is overdue
     */
    public function isOverdue(): bool
    {
        return $this->due_date < now() && $this->status !== 'completed';
    }

    /**
     * Get days remaining
     */
    public function getDaysRemaining(): int
    {
        return now()->diffInDays($this->due_date, false);
    }

    /**
     * Get task submissions
     */
    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }
}
