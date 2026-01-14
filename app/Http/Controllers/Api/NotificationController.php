<?php

namespace App\Http\Controllers\Api;

use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    /**
     * Constructor to apply auth middleware
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum,web');
    }

    // Get all notifications for authenticated user
    public function index()
    {
        try {
            $notifications = auth()->user()->notifications()->latest()->paginate(15);
            return response()->json([
                'success' => true,
                'data' => $notifications->items(),
                'count' => $notifications->total(),
                'pagination' => [
                    'current_page' => $notifications->currentPage(),
                    'last_page' => $notifications->lastPage(),
                    'total' => $notifications->total()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch notifications: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get notification by ID
    public function show($id)
    {
        try {
            $notification = Notification::find($id);
            
            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }

            // Authorization check
            if ($notification->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view this notification'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => $notification
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving notification: ' . $e->getMessage()
            ], 500);
        }
    }

    // Create new notification
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'type' => 'required|in:task,message,attendance,announcement',
                'title' => 'required|string',
                'message' => 'required|string',
                'from' => 'required|string',
            ]);

            $notification = auth()->user()->notifications()->create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Notification created successfully',
                'data' => $notification
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating notification: ' . $e->getMessage()
            ], 500);
        }
    }

    // Update notification
    public function update(Request $request, $id)
    {
        try {
            $notification = Notification::find($id);
            
            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }

            // Authorization check
            if ($notification->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to update this notification'
                ], 403);
            }

            $validated = $request->validate([
                'type' => 'sometimes|in:task,message,attendance,announcement',
                'title' => 'sometimes|string',
                'message' => 'sometimes|string',
                'from' => 'sometimes|string',
                'read' => 'sometimes|boolean',
            ]);

            $notification->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Notification updated successfully',
                'data' => $notification
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating notification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete single notification with proper authorization
     * This is the standard pattern used in Laravel applications
     */
    public function destroy($id)
    {
        try {
            \Log::info('🗑️ DELETE request received', [
                'notification_id' => $id,
                'user_id' => auth()->id(),
                'user_name' => auth()->user()?->name,
                'timestamp' => now()->toDateTimeString()
            ]);

            $notification = Notification::find($id);
            
            if (!$notification) {
                \Log::warning('❌ Notification not found', ['id' => $id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }

            \Log::info('📋 Notification found', [
                'id' => $notification->id,
                'owner_id' => $notification->user_id,
                'current_user_id' => auth()->id(),
                'title' => $notification->title,
                'read' => $notification->read,
                'created_at' => $notification->created_at->toDateTimeString()
            ]);

            // Proper authorization check
            if ($notification->user_id !== auth()->id()) {
                \Log::warning('❌ Unauthorized delete attempt', [
                    'notification_id' => $id,
                    'notification_owner' => $notification->user_id,
                    'current_user' => auth()->id(),
                    'timestamp' => now()->toDateTimeString()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to delete this notification'
                ], 403);
            }

            \Log::info('✓ Authorization passed, preparing to delete notification', ['id' => $id]);
            
            // Perform the delete
            $deleteResult = $notification->delete();
            
            // Log after delete
            if ($deleteResult) {
                \Log::info('✓ Notification deleted successfully from database', [
                    'id' => $id,
                    'deleted_at' => now()->toDateTimeString()
                ]);
                
                // Double-check that it's really gone
                $checkAfterDelete = Notification::find($id);
                if ($checkAfterDelete) {
                    \Log::warning('⚠️ WARNING: Notification still exists after delete()!', ['id' => $id]);
                } else {
                    \Log::info('✓ Verification: Notification confirmed deleted from database', ['id' => $id]);
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Notification deleted successfully',
                    'deleted_id' => $id,
                    'timestamp' => now()->toDateTimeString()
                ]);
            } else {
                \Log::error('❌ Delete operation returned false', [
                    'id' => $id,
                    'timestamp' => now()->toDateTimeString()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Delete operation failed (returned false)'
                ], 500);
            }
            
        } catch (\Exception $e) {
            \Log::error('❌ Exception in destroy method:', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'timestamp' => now()->toDateTimeString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error deleting notification: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get unread notifications
    public function getUnread()
    {
        try {
            $notifications = auth()->user()->notifications()
                ->where('read', false)
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'data' => $notifications,
                'count' => $notifications->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching unread notifications: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark single notification as read
     */
    public function markAsRead($id)
    {
        try {
            $notification = Notification::find($id);
            
            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }

            // Authorization check
            if ($notification->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to update this notification'
                ], 403);
            }

            $notification->update([
                'read' => true,
                'read_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read',
                'data' => $notification
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error marking notification as read: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     * Common pattern for bulk operations
     */
    public function markAllAsRead()
    {
        try {
            $count = auth()->user()->notifications()
                ->where('read', false)
                ->update([
                    'read' => true,
                    'read_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read',
                'updated_count' => $count
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error marking all notifications as read: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get notifications by type
    public function getByType($type)
    {
        try {
            $notifications = auth()->user()->notifications()
                ->where('type', $type)
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'type' => $type,
                'data' => $notifications,
                'count' => $notifications->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching notifications by type: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete all notifications for authenticated user
     * Common pattern for bulk delete operations
     */
    public function deleteAll()
    {
        try {
            $deletedCount = auth()->user()->notifications()->delete();

            return response()->json([
                'success' => true,
                'message' => $deletedCount . ' notifikasi telah dihapus',
                'deleted_count' => $deletedCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting all notifications: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete multiple notifications by IDs
     * Advanced pattern for batch operations
     */
    public function bulkDelete(Request $request)
    {
        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'required|integer'
            ]);

            // Delete only notifications belonging to the authenticated user
            $deletedCount = Notification::whereIn('id', $validated['ids'])
                ->where('user_id', auth()->id())
                ->delete();

            return response()->json([
                'success' => true,
                'message' => $deletedCount . ' notifikasi telah dihapus',
                'deleted_count' => $deletedCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting notifications: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Archive old notifications instead of deleting
     * Best practice for data retention
     */
    public function archiveOld(Request $request)
    {
        try {
            $days = $request->input('days', 30);
            
            $archivedCount = auth()->user()->notifications()
                ->where('created_at', '<', now()->subDays($days))
                ->update(['is_archived' => true]);

            return response()->json([
                'success' => true,
                'message' => $archivedCount . ' notifikasi telah diarsipkan',
                'archived_count' => $archivedCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error archiving notifications: ' . $e->getMessage()
            ], 500);
        }
    }
}

