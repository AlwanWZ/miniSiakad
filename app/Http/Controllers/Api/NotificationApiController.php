<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationApiController extends Controller
{
    public function __construct()
    {
        // Ensure user is authenticated for all methods
        $this->middleware('auth:web');
    }

    /**
     * Get user's notifications (latest 20)
     * GET /api/notifications/list
     */
    public function list(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            $notifications = $user->notifications()
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'title' => $notification->title,
                        'message' => $notification->message,
                        'type' => $notification->type ?? 'system',
                        'read' => (bool) $notification->read,
                        'created_at' => $notification->created_at,
                        'related_url' => $this->getRelatedUrl($notification),
                        'data' => $notification->data,
                    ];
                });

            return response()->json($notifications);
        } catch (\Exception $e) {
            \Log::error('Error getting notifications: ' . $e->getMessage());
            return response()->json(['error' => 'Error fetching notifications'], 500);
        }
    }

    /**
     * Get unread notification count
     * GET /api/notifications/unread-count
     */
    public function unreadCount(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated', 'count' => 0], 401);
            }

            $count = $user->notifications()
                ->where('read', false)
                ->count();

            return response()->json([
                'count' => $count,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting unread count: ' . $e->getMessage());
            return response()->json(['count' => 0, 'error' => 'Error fetching count'], 500);
        }
    }

    /**
     * Mark notification as read
     * PATCH /api/notifications/{id}/mark-read
     */
    public function markRead($id)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            $notification = $user->notifications()
                ->findOrFail($id);

            $notification->update(['read' => true]);

            return response()->json([
                'message' => 'Notification marked as read',
                'data' => $notification,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error marking notification as read: ' . $e->getMessage());
            return response()->json(['error' => 'Error marking as read'], 500);
        }
    }

    /**
     * Mark all notifications as read
     * PATCH /api/notifications/mark-all-read
     */
    public function markAllRead()
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            $user->notifications()
                ->where('read', false)
                ->update(['read' => true]);

            return response()->json([
                'message' => 'All notifications marked as read',
            ]);
        } catch (\Exception $e) {
            \Log::error('Error marking all as read: ' . $e->getMessage());
            return response()->json(['error' => 'Error marking all as read'], 500);
        }
    }

    /**
     * Delete notification
     * DELETE /api/notifications/{id}
     */
    public function destroy($id)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            $notification = $user->notifications()
                ->findOrFail($id);

            $notification->delete();

            return response()->json([
                'message' => 'Notification deleted',
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting notification: ' . $e->getMessage());
            return response()->json(['error' => 'Error deleting notification'], 500);
        }
    }

    /**
     * Delete all notifications
     * DELETE /api/notifications
     */
    public function destroyAll()
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            $user->notifications()->delete();

            return response()->json([
                'message' => 'All notifications deleted',
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting all notifications: ' . $e->getMessage());
            return response()->json(['error' => 'Error deleting notifications'], 500);
        }
    }

    /**
     * Get related URL based on notification type
     */
    private function getRelatedUrl($notification)
    {
        $data = $notification->data ?? [];

        switch ($notification->type) {
            case 'task':
                return '/tasks';
            case 'schedule':
                return '/schedules';
            case 'message':
                return '/messages';
            case 'announcement':
                return '/announcements';
            case 'admin':
                return '/admin/dashboard';
            default:
                return '/notifications';
        }
    }
}
