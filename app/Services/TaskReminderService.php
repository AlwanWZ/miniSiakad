<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TaskReminder;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TaskReminderService
{
    /**
     * Create reminder untuk task baru (dari user)
     */
    public function createUserTaskReminder(Task $task, string $reminderTime = '1_day_before', ?string $customTime = null): TaskReminder
    {
        return TaskReminder::create([
            'task_id' => $task->id,
            'user_id' => $task->user_id,
            'reminder_type' => 'user_created',
            'reminder_time' => $reminderTime,
            'reminder_time_custom' => $customTime,
            'is_active' => true,
            'reminder_count' => 0,
        ]);
    }

    /**
     * Create reminder untuk task dari dosen (untuk semua mahasiswa)
     */
    public function createDosenTaskReminder(Task $task, string $reminderTime = '1_day_before', ?string $customTime = null): Collection
    {
        $mahasiswa = User::where('role', 'mahasiswa')->get();
        $reminders = collect();

        foreach ($mahasiswa as $user) {
            $reminder = TaskReminder::create([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'reminder_type' => 'dosen_created',
                'reminder_time' => $reminderTime,
                'reminder_time_custom' => $customTime,
                'is_active' => true,
                'reminder_count' => 0,
            ]);
            $reminders->push($reminder);
        }

        return $reminders;
    }

    /**
     * Get reminders yang siap dikirim
     */
    public function getRemindersReadyToSend(): Collection
    {
        return TaskReminder::readyToSend()
            ->with(['task', 'user'])
            ->get()
            ->filter(function (TaskReminder $reminder) {
                return $reminder->shouldSendReminder();
            });
    }

    /**
     * Send reminder notification
     */
    public function sendReminderNotification(TaskReminder $reminder): bool
    {
        try {
            $task = $reminder->task;
            $user = $reminder->user;

            $daysRemaining = $reminder->getDaysUntilDeadline();
            $isOverdue = $daysRemaining < 0;

            // Tentukan judul dan pesan
            if ($isOverdue) {
                $title = "⏰ URGENT: Tugas '{$task->title}' TELAH MELEWATI DEADLINE";
                $message = "Tugas '{$task->title}' dengan deadline " . $task->due_date->format('d M Y H:i') . " telah terlewat. Segera selesaikan!";
            } else {
                $title = "⏰ Reminder: Tugas '{$task->title}'";
                $dayText = $daysRemaining === 0 ? 'HARI INI' : ($daysRemaining === 1 ? 'besok' : "$daysRemaining hari lagi");
                $message = "Tugas '{$task->title}' harus dikumpulkan dalam $dayText. Status: {$task->status}";
            }

            // Buat notification record via NotificationManager
            \App\Services\NotificationManager::create(
                $user,
                'task',
                $title,
                $message,
                null  // System notification, no from user
            );

            // Mark reminder sebagai sent
            $reminder->markAsSent();

            // Log untuk debugging
            \Log::info("✅ Reminder notification sent", [
                'reminder_id' => $reminder->id,
                'task_id' => $task->id,
                'user_id' => $user->id,
                'type' => $reminder->reminder_type,
            ]);

            return true;
        } catch (\Exception $e) {
            \Log::error("❌ Error sending reminder notification", [
                'reminder_id' => $reminder->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Send bulk reminders
     */
    public function sendAllReminders(): array
    {
        $reminders = $this->getRemindersReadyToSend();
        
        $result = [
            'total' => $reminders->count(),
            'sent' => 0,
            'failed' => 0,
            'details' => [],
        ];

        foreach ($reminders as $reminder) {
            if ($this->sendReminderNotification($reminder)) {
                $result['sent']++;
            } else {
                $result['failed']++;
            }
            
            $result['details'][] = [
                'reminder_id' => $reminder->id,
                'task_title' => $reminder->task->title,
                'user_name' => $reminder->user->name,
                'type' => $reminder->reminder_type,
            ];
        }

        \Log::info("📊 Batch reminder sending completed", $result);
        return $result;
    }

    /**
     * Get pending reminders untuk user
     */
    public function getPendingReminders(User $user): Collection
    {
        return TaskReminder::where('user_id', $user->id)
            ->where('is_active', true)
            ->with('task')
            ->get()
            ->filter(function (TaskReminder $reminder) {
                return !$reminder->is_sent;
            })
            ->sortBy(function (TaskReminder $reminder) {
                return $reminder->task->due_date;
            });
    }

    /**
     * Get upcoming reminders (di dekat deadline)
     */
    public function getUpcomingReminders(User $user, int $daysAhead = 7): Collection
    {
        $now = Carbon::now();
        $future = $now->copy()->addDays($daysAhead);

        return TaskReminder::where('user_id', $user->id)
            ->active()
            ->with('task')
            ->get()
            ->filter(function (TaskReminder $reminder) use ($now, $future) {
                $dueDate = $reminder->task->due_date;
                return $dueDate >= $now && $dueDate <= $future;
            })
            ->sortBy(function (TaskReminder $reminder) {
                return $reminder->task->due_date;
            });
    }

    /**
     * Get overdue reminders
     */
    public function getOverdueReminders(User $user): Collection
    {
        return TaskReminder::where('user_id', $user->id)
            ->active()
            ->with('task')
            ->get()
            ->filter(function (TaskReminder $reminder) {
                $task = $reminder->task;
                return $task->due_date < now() && $task->status !== 'completed';
            })
            ->sortBy(function (TaskReminder $reminder) {
                return $reminder->task->due_date;
            });
    }

    /**
     * Deactivate reminder
     */
    public function deactivateReminder(TaskReminder $reminder): bool
    {
        return $reminder->update(['is_active' => false]);
    }

    /**
     * Delete reminder
     */
    public function deleteReminder(TaskReminder $reminder): bool
    {
        return $reminder->delete();
    }

    /**
     * Snooze reminder (disable untuk sekarang, akan enable kembali nanti)
     */
    public function snoozeReminder(TaskReminder $reminder, int $hours = 24): TaskReminder
    {
        return tap($reminder, function ($r) use ($hours) {
            $r->update([
                'is_active' => false,
                'updated_at' => now()->subHours($hours), // trick untuk resume nanti
            ]);
        });
    }

    /**
     * Resume snoozed reminder
     */
    public function resumeReminder(TaskReminder $reminder): TaskReminder
    {
        return tap($reminder, function ($r) {
            $r->update(['is_active' => true]);
        });
    }

    /**
     * Get statistics untuk user
     */
    public function getRemindersStats(User $user): array
    {
        $allReminders = TaskReminder::where('user_id', $user->id)->get();
        $activeTasks = Task::where('user_id', $user->id)->pending()->get();

        return [
            'total_reminders' => $allReminders->count(),
            'active_reminders' => $allReminders->where('is_active', true)->count(),
            'sent_reminders' => $allReminders->where('is_sent', true)->count(),
            'unsent_reminders' => $allReminders->where('is_sent', false)->count(),
            'pending_tasks' => $activeTasks->count(),
            'overdue_tasks' => $this->getOverdueReminders($user)->count(),
            'upcoming_tasks' => $this->getUpcomingReminders($user)->count(),
        ];
    }
}
