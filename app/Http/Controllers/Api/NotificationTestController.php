<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Services\NotificationFcmService;
use Illuminate\Http\Request;

class NotificationTestController extends Controller
{
    protected $fcmService;

    public function __construct(NotificationFcmService $fcmService = null)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Send test notification to authenticated user
     */
    public function sendTestNotification(Request $request)
    {
        try {
            $user = auth()->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            // Create a test notification
            $notification = Notification::create([
                'user_id' => $user->id,
                'type' => 'test',
                'title' => 'Test Notifikasi Desktop',
                'message' => 'Ini adalah notifikasi test untuk mengecek desktop notification system',
                'read' => false,
            ]);

            // Send via FCM (optional - if service available)
            if ($this->fcmService) {
                try {
                    $this->fcmService->sendToFcmOnNotificationCreated($notification);
                } catch (\Exception $fcmError) {
                    \Log::warning('FCM send warning: ' . $fcmError->getMessage());
                    // Don't fail - notification still created
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Test notification created successfully',
                'notification_id' => $notification->id
            ]);
        } catch (\Exception $e) {
            \Log::error('Test notification error: ' . $e->getMessage() . ' | ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create notification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check notification status
     */
    public function checkNotifications()
    {
        $user = auth()->user();
        
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('read', false)
            ->count();

        $recentNotifications = Notification::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return response()->json([
            'unread_count' => $unreadCount,
            'recent_notifications' => $recentNotifications
        ]);
    }
}
