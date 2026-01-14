<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskReminder;
use App\Services\TaskReminderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskReminderController extends Controller
{
    public function __construct(
        protected TaskReminderService $reminderService
    ) {}

    /**
     * Get pending reminders untuk user
     */
    public function getPendingReminders()
    {
        $user = Auth::user();
        $reminders = $this->reminderService->getPendingReminders($user);
        $stats = $this->reminderService->getRemindersStats($user);

        return response()->json([
            'success' => true,
            'reminders' => $reminders->load('task')->values(),
            'stats' => $stats,
        ]);
    }

    /**
     * Get upcoming reminders
     */
    public function getUpcomingReminders(Request $request)
    {
        $user = Auth::user();
        $days = $request->query('days', 7);
        
        $reminders = $this->reminderService->getUpcomingReminders($user, $days);

        return response()->json([
            'success' => true,
            'reminders' => $reminders->load('task')->values(),
            'days_ahead' => $days,
        ]);
    }

    /**
     * Get overdue reminders
     */
    public function getOverdueReminders()
    {
        $user = Auth::user();
        $reminders = $this->reminderService->getOverdueReminders($user);

        return response()->json([
            'success' => true,
            'reminders' => $reminders->load('task')->values(),
            'count' => $reminders->count(),
        ]);
    }

    /**
     * Create reminder untuk task
     */
    public function createReminder(Request $request)
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'reminder_time' => 'required|in:on_deadline,1_day_before,3_days_before,1_week_before,custom',
            'reminder_time_custom' => 'nullable|date_format:H:i',
        ]);

        $task = Task::findOrFail($validated['task_id']);
        
        // Check authorization - owner atau dosen
        if ($task->user_id !== Auth::id() && Auth::user()->role !== 'dosen') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $reminder = TaskReminder::create([
                'task_id' => $task->id,
                'user_id' => $task->user_id,
                'reminder_type' => 'user_created',
                'reminder_time' => $validated['reminder_time'],
                'reminder_time_custom' => $validated['reminder_time_custom'] ?? null,
                'is_active' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Reminder berhasil dibuat',
                'reminder' => $reminder->load('task'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update reminder
     */
    public function updateReminder(Request $request, TaskReminder $reminder)
    {
        // Check authorization
        if ($reminder->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'reminder_time' => 'required|in:on_deadline,1_day_before,3_days_before,1_week_before,custom',
            'reminder_time_custom' => 'nullable|date_format:H:i',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $reminder->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Reminder berhasil diperbarui',
                'reminder' => $reminder->load('task'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Delete reminder
     */
    public function deleteReminder(TaskReminder $reminder)
    {
        // Check authorization
        if ($reminder->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $this->reminderService->deleteReminder($reminder);

            return response()->json([
                'success' => true,
                'message' => 'Reminder berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Deactivate reminder
     */
    public function deactivateReminder(TaskReminder $reminder)
    {
        // Check authorization
        if ($reminder->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $this->reminderService->deactivateReminder($reminder);

            return response()->json([
                'success' => true,
                'message' => 'Reminder berhasil dinonaktifkan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Snooze reminder (jangan kirim untuk beberapa jam)
     */
    public function snoozeReminder(Request $request, TaskReminder $reminder)
    {
        // Check authorization
        if ($reminder->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'hours' => 'nullable|integer|min:1|max:168', // max 1 minggu
        ]);

        try {
            $hours = $validated['hours'] ?? 24;
            $this->reminderService->snoozeReminder($reminder, $hours);

            return response()->json([
                'success' => true,
                'message' => "Reminder berhasil di-snooze selama $hours jam",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get reminder detail
     */
    public function getDetail(TaskReminder $reminder)
    {
        // Check authorization
        if ($reminder->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'reminder' => $reminder->load(['task', 'user']),
        ]);
    }

    /**
     * Get stats
     */
    public function getStats()
    {
        $user = Auth::user();
        $stats = $this->reminderService->getRemindersStats($user);

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }
}
