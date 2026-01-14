<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\FirebaseNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncCalendarToFirestore implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function handle(FirebaseNotificationService $firebaseService)
    {
        $user = User::find($this->userId);
        
        if (!$user) {
            return;
        }

        // Get user's schedules (classes)
        $schedules = $user->schedules()
            ->get()
            ->map(function ($schedule) {
                return [
                    'id' => $schedule->id,
                    'course_name' => $schedule->course_name,
                    'course_code' => $schedule->course_code,
                    'lecturer' => $schedule->lecturer,
                    'day' => $schedule->day,
                    'start_time' => $schedule->start_time,
                    'end_time' => $schedule->end_time,
                    'room' => $schedule->room,
                    'credits' => $schedule->credits,
                ];
            })
            ->toArray();

        // Get user's tasks/assignments
        $tasks = $user->tasks()
            ->get()
            ->map(function ($task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'course' => $task->course,
                    'due_date' => $task->due_date->toDateTimeString(),
                    'status' => $task->status,
                    'progress' => $task->progress,
                ];
            })
            ->toArray();

        // Get announcements (if any)
        $announcements = \App\Models\Announcement::query()
            ->where(function ($query) use ($user) {
                $query->where('target_role', 'all')
                      ->orWhere('target_role', $user->role);
            })
            ->where('start_date', '<=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', now()->toDateString());
            })
            ->get()
            ->map(function ($announcement) {
                return [
                    'id' => $announcement->id,
                    'title' => $announcement->title,
                    'content' => $announcement->content,
                    'category' => $announcement->category,
                    'start_date' => $announcement->start_date->toDateString(),
                    'end_date' => $announcement->end_date ? $announcement->end_date->toDateString() : null,
                    'is_important' => $announcement->is_important,
                ];
            })
            ->toArray();

        // Save to Firestore
        $firebaseService->saveCalendarToFirestore($user->id, [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => $user->role,
            'schedules' => $schedules,
            'tasks' => $tasks,
            'announcements' => $announcements,
            'last_updated' => now()->toDateTimeString(),
        ]);

        \Log::info("Calendar synced to Firestore for user: {$user->name}");
    }
}
