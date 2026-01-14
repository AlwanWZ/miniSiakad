<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;

/**
 * @method void middleware(string $middleware, array $options = [])
 */
class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $filterType = $request->query('type', 'all');
        
        // Get user's notifications with optional type filter
        $query = $user->notifications();
        
        if ($filterType !== 'all') {
            if ($filterType === 'task') {
                $query->whereIn('type', ['task', 'task_new']);
            } elseif ($filterType === 'message') {
                $query->whereIn('type', ['message', 'message_new']);
            } elseif ($filterType === 'announcement') {
                $query->where('type', 'announcement');
            } elseif ($filterType === 'schedule') {
                $query->where('type', 'schedule');
            }
        }
        
        $notifications = $query->latest()->paginate(15);
        
        // Get announcements for user based on their role
        $announcements = Announcement::query()
            ->where(function ($query) use ($user) {
                $query->where('target_role', 'all')
                      ->orWhere('target_role', $user->role);
            })
            ->where('start_date', '<=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', now()->toDateString());
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('notifications.index', compact('notifications', 'announcements', 'filterType'));
    }

    /**
     * Get unread notifications (API)
     */
    public function getUnread()
    {
        $notifications = $this->notificationService->getUnreadNotifications(auth()->user());
        $unreadCount = $this->notificationService->getUnreadCount(auth()->user());

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'data' => $notifications,
        ]);
    }

    /**
     * Get all notifications (API)
     */
    public function getAll()
    {
        $notifications = $this->notificationService->getAllNotifications(auth()->user());
        return response()->json([
            'success' => true,
            'data' => $notifications,
        ]);
    }

    /**
     * Get notifications by type (API)
     */
    public function getByType(Request $request)
    {
        $type = $request->query('type', 'system');
        $notifications = $this->notificationService->getNotificationsByType(auth()->user(), $type);

        return response()->json([
            'success' => true,
            'type' => $type,
            'data' => $notifications,
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $this->notificationService->markAsRead($notification);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
            'data' => $notification,
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        $this->notificationService->markAllAsRead(auth()->user());

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read',
        ]);
    }

    /**
     * Delete all notifications
     */
    public function deleteAll()
    {
        $this->notificationService->deleteAllNotifications(auth()->user());

        return response()->json([
            'success' => true,
            'message' => 'All notifications deleted',
        ]);
    }

    /**
     * Delete notification
     */
    public function destroy(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $this->notificationService->deleteNotification($notification);

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted',
        ]);
    }

    /**
     * Get notification stats
     */
    public function getStats()
    {
        $user = auth()->user();
        $stats = [
            'total_unread' => $this->notificationService->getUnreadCount($user),
            'task_notifications' => $user->notifications()->where('type', 'task')->count(),
            'schedule_notifications' => $user->notifications()->where('type', 'schedule')->count(),
            'message_notifications' => $user->notifications()->where('type', 'message')->count(),
            'announcement_notifications' => $user->notifications()->where('type', 'announcement')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
