<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TaskReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'reminder_type',
        'reminder_time',
        'reminder_time_custom',
        'is_sent',
        'sent_at',
        'is_active',
        'reminder_count',
        'reminder_history',
    ];

    protected $casts = [
        'is_sent' => 'boolean',
        'is_active' => 'boolean',
        'sent_at' => 'datetime',
        'reminder_history' => 'array',
    ];

    /**
     * Relationships
     */
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: Get active reminders
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get unsent reminders
     */
    public function scopeUnsent($query)
    {
        return $query->where('is_sent', false);
    }

    /**
     * Scope: Get reminders ready to send
     */
    public function scopeReadyToSend($query)
    {
        return $query->active()->unsent();
    }

    /**
     * Check if reminder should be sent berdasarkan reminder_time
     */
    public function shouldSendReminder(): bool
    {
        if (!$this->is_active || $this->is_sent) {
            return false;
        }

        $taskDueDate = $this->task->due_date;
        $now = Carbon::now();

        return match ($this->reminder_time) {
            'on_deadline' => $now->isSameDay($taskDueDate),
            '1_day_before' => $now->isSameDay($taskDueDate->subDay()),
            '3_days_before' => $now->isSameDay($taskDueDate->subDays(3)),
            '1_week_before' => $now->isSameDay($taskDueDate->subWeek()),
            'custom' => $this->checkCustomReminderTime(),
            default => false,
        };
    }

    /**
     * Check custom reminder time
     */
    private function checkCustomReminderTime(): bool
    {
        if (!$this->reminder_time_custom) {
            return false;
        }

        $taskDueDate = $this->task->due_date;
        $currentTime = Carbon::now()->format('H:i');
        $reminderTime = $this->reminder_time_custom;

        // Check if it's the day of deadline and time matches
        return Carbon::now()->isSameDay($taskDueDate) && $currentTime === $reminderTime;
    }

    /**
     * Mark reminder as sent
     */
    public function markAsSent(): void
    {
        $history = $this->reminder_history ?? [];
        $history[] = [
            'sent_at' => now()->toIso8601String(),
            'reminder_count' => $this->reminder_count + 1,
        ];

        $this->update([
            'is_sent' => true,
            'sent_at' => now(),
            'reminder_count' => $this->reminder_count + 1,
            'reminder_history' => $history,
        ]);
    }

    /**
     * Reset reminder untuk dikirim ulang
     */
    public function resetReminder(): void
    {
        $this->update([
            'is_sent' => false,
            'sent_at' => null,
        ]);
    }

    /**
     * Get days until deadline
     */
    public function getDaysUntilDeadline(): int
    {
        return now()->diffInDays($this->task->due_date, false);
    }

    /**
     * Get human readable reminder time label
     */
    public function getReminderTimeLabel(): string
    {
        return match ($this->reminder_time) {
            'on_deadline' => 'Pada hari deadline',
            '1_day_before' => '1 hari sebelum deadline',
            '3_days_before' => '3 hari sebelum deadline',
            '1_week_before' => '1 minggu sebelum deadline',
            'custom' => 'Custom: ' . ($this->reminder_time_custom ?? '-'),
            default => 'Unknown',
        };
    }
}
