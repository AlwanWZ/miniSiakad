<?php

namespace App\Http\Controllers\Api;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use App\Services\FcmService;

class MessageApiController extends Controller
{
    protected $fcmService;

    public function __construct(?FcmService $fcmService = null)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Send message with FCM push notification
     * POST /api/messages/send
     */
    public function send(Request $request)
    {
        try {
            $validated = $request->validate([
                'messageType' => 'required|in:dosen,akademik,class',
                'subject' => 'required|string|max:255',
                'content' => 'required|string|max:5000',
                'recipients' => 'required|in:all-students,course-specific',
                'courseId' => 'nullable|string',
                'sendPushNotif' => 'required|boolean',
                'notification.title' => 'nullable|string|max:255',
                'notification.message' => 'nullable|string|max:500',
                'notification.timing' => 'nullable|in:immediately,scheduled',
                'notification.scheduledDate' => 'nullable|date_format:Y-m-d',
                'notification.scheduledTime' => 'nullable|date_format:H:i'
            ]);

            // Create message
            $message = Message::create([
                'type' => $validated['messageType'],
                'subject' => $validated['subject'],
                'content' => $validated['content'],
                'course_id' => $validated['recipients'] === 'course-specific' ? $validated['courseId'] : null,
                'created_by' => auth()->id(),
                'recipient_type' => $validated['recipients']
            ]);

            // Send FCM push notification if enabled
            if ($validated['sendPushNotif']) {
                $this->sendPushNotification(
                    $message,
                    $validated['notification'],
                    $validated['recipients'],
                    $validated['courseId'] ?? null
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully',
                'data' => $message
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Message send error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send FCM push notification
     */
    private function sendPushNotification($message, $notificationData, $recipients, $courseId = null)
    {
        try {
            // Get recipients based on type
            $students = [];
            if ($recipients === 'course-specific' && $courseId) {
                // Get students enrolled in this course
                $students = \App\Models\User::whereHas('courses', function ($q) use ($courseId) {
                    $q->where('course_id', $courseId);
                })->where('role', 'mahasiswa')->get();
            } else {
                // Get all students
                $students = \App\Models\User::where('role', 'mahasiswa')->get();
            }

            // Determine when to send
            $sendAt = null;
            if (($notificationData['timing'] ?? null) === 'scheduled') {
                $sendAt = \Carbon\Carbon::createFromFormat(
                    'Y-m-d H:i',
                    ($notificationData['scheduledDate'] ?? '') . ' ' . ($notificationData['scheduledTime'] ?? '00:00')
                );
            }

            // Send to each student
            foreach ($students as $student) {
                $fcmTokens = \App\Models\FcmToken::where('user_id', $student->id)->pluck('token')->toArray();

                foreach ($fcmTokens as $token) {
                    $payload = [
                        'title' => $notificationData['title'],
                        'message' => $notificationData['message'],
                        'data' => [
                            'type' => 'message',
                            'message_id' => $message->id,
                            'message_type' => $message->type,
                            'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
                        ]
                    ];

                    if ($sendAt) {
                        // Schedule for later
                        \App\Models\NotificationSchedule::create([
                            'user_id' => $student->id,
                            'title' => $payload['title'],
                            'message' => $payload['message'],
                            'data' => json_encode($payload['data']),
                            'scheduled_at' => $sendAt,
                            'status' => 'pending'
                        ]);
                    } else {
                        // Send immediately
                        if ($this->fcmService) {
                            $this->fcmService->sendNotification($token, $payload);
                        }
                    }
                }
            }

            Log::info("Push notification sent for message {$message->id} to " . count($students) . " students");
        } catch (\Exception $e) {
            Log::error('FCM push notification error: ' . $e->getMessage());
        }
    }

    /**
     * Get all messages
     * GET /api/messages
     */
    public function index(Request $request)
    {
        try {
            $messages = Message::with('creator')
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return response()->json($messages, 200);
        } catch (\Exception $e) {
            Log::error('Error fetching messages: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch messages'
            ], 500);
        }
    }

    /**
     * Get single message
     * GET /api/messages/{id}
     */
    public function show($id)
    {
        try {
            $message = Message::with('creator')->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => $message
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Message not found'
            ], 404);
        }
    }
}
