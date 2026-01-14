<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use App\Services\NotificationFcmService;

class TaskApiController extends Controller
{
    protected $fcmService;

    public function __construct(?NotificationFcmService $fcmService = null)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Create new task with FCM push notification
     * POST /api/tasks/create
     */
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'course' => 'required|string',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'deadline' => 'required|date_format:Y-m-d H:i',
                'status' => 'required|in:open,closed',
                'sendPushNotif' => 'required|boolean',
                'notification.title' => 'nullable|string|max:255',
                'notification.message' => 'nullable|string|max:500',
                'notification.timing' => 'nullable|in:immediately,scheduled',
                'notification.scheduledDate' => 'nullable|date_format:Y-m-d',
                'notification.scheduledTime' => 'nullable|date_format:H:i',
                'notification.recipients' => 'nullable|in:all-course,all-students'
            ]);

            // Create task
            $task = Task::create([
                'course_id' => $validated['course'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'deadline' => $validated['deadline'],
                'status' => $validated['status'],
                'created_by' => auth()->id()
            ]);

            // Send FCM push notification if enabled
            if ($validated['sendPushNotif']) {
                $this->sendPushNotification(
                    $task,
                    $validated['notification'],
                    $validated['notification']['recipients'] ?? 'all-course'
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Task created successfully',
                'task' => $task
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Task creation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send FCM push notification
     */
    private function sendPushNotification($task, $notificationData, $recipients)
    {
        try {
            $fcmService = app(NotificationFcmService::class);

            // Get recipients based on type
            $students = [];
            if ($recipients === 'all-course') {
                // Get students enrolled in this course
                $students = User::whereHas('courses', function ($q) use ($task) {
                    $q->where('course_id', $task->course_id);
                })->where('role', 'mahasiswa')->get();
            } else {
                // Get all students
                $students = User::where('role', 'mahasiswa')->get();
            }

            // Create notification and send to each student via FCM
            foreach ($students as $student) {
                $notification = Notification::create([
                    'user_id' => $student->id,
                    'type' => 'task',
                    'title' => $notificationData['title'] ?? 'Tugas Baru: ' . $task->title,
                    'body' => $notificationData['message'] ?? 'Ada tugas baru untuk Anda',
                    'related_type' => 'Task',
                    'related_id' => $task->id,
                ]);

                // Send to FCM
                try {
                    $fcmService->sendToFcmOnNotificationCreated($notification);
                } catch (\Exception $e) {
                    Log::error('FCM notification failed for student ' . $student->id . ': ' . $e->getMessage());
                }
            }

            Log::info("Push notification sent for task {$task->id} to " . count($students) . " students");
        } catch (\Exception $e) {
            Log::error('FCM push notification error: ' . $e->getMessage());
        }
    }

    /**
     * Get all tasks
     * GET /api/tasks
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            $tasks = Task::with('creator')
                ->where('status', 'open')
                ->orderBy('deadline', 'asc')
                ->paginate(10);

            return response()->json($tasks, 200);
        } catch (\Exception $e) {
            Log::error('Error fetching tasks: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch tasks'
            ], 500);
        }
    }

    /**
     * Get single task
     * GET /api/tasks/{id}
     */
    public function show($id)
    {
        try {
            $task = Task::with('creator')->findOrFail($id);

            return response()->json([
                'success' => true,
                'task' => $task
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }
    }
}
