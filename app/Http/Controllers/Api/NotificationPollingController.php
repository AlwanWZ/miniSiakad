<?php

namespace App\Http\Controllers\Api;

use App\Services\NotificationManager;
use Illuminate\Http\Request;

/**
 * NotificationPollingController - Real-time notification polling
 * 
 * Digunakan untuk browser polling - check notifikasi terbaru
 * Response format untuk desktop notification trigger
 */
class NotificationPollingController
{
    /**
     * Get unread notifications
     * 
     * Query params:
     * - last_check: timestamp (ISO8601) untuk hanya get notifikasi lebih baru
     * 
     * Response:
     * {
     *   "success": true,
     *   "unread_count": 5,
     *   "notifications": [
     *     {
     *       "id": 1,
     *       "type": "message",
     *       "title": "Pesan dari Dr. Budi",
     *       "body": "Silahkan submit tugas...",
     *       "from": "Dr. Budi",
     *       "created_at": "2026-01-13T10:30:00Z"
     *     }
     *   ]
     * }
     */
    public function getUnread(Request $request)
    {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Not authenticated'
            ], 401);
        }

        // Get unread notifications
        $notifications = $user->notifications()
            ->where('read', false)
            ->latest('created_at')
            ->limit(10)
            ->get()
            ->map(function ($notif) {
                return [
                    'id' => $notif->id,
                    'type' => $notif->type,
                    'title' => $notif->title,
                    'body' => $notif->message,  // Use 'message' column from DB
                    'from' => $notif->from,
                    'created_at' => $notif->created_at->toIso8601String(),
                ];
            });

        return response()->json([
            'success' => true,
            'unread_count' => $user->notifications()->where('read', false)->count(),
            'notifications' => $notifications,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request)
    {
        $notificationId = $request->input('notification_id');
        $notification = auth()->user()->notifications()->find($notificationId);

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }

        NotificationManager::markAsRead($notification);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request)
    {
        NotificationManager::markAllAsRead(auth()->user());

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read'
        ]);
    }
}
