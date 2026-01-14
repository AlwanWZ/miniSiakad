<?php

/**
 * TEST SCRIPT - Notification Deletion Diagnostic
 * 
 * Pastikan sudah login ke aplikasi, kemudian buka browser console dan jalankan:
 * 
 * // Check basic setup
 * fetch('/diagnostic/notification-test').then(r => r.json()).then(d => console.log(d))
 * 
 * // Get first notification
 * fetch('/api/notifications').then(r => r.json()).then(d => console.log('Notifications:', d))
 * 
 * // Test delete
 * fetch('/api/notifications/1', { method: 'DELETE', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }, credentials: 'same-origin' }).then(r => r.json()).then(d => console.log('Delete result:', d))
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class DiagnosticNotificationController extends Controller
{
    public function test(Request $request)
    {
        return response()->json([
            'user' => [
                'id' => auth()->id(),
                'name' => auth()->user()?->name,
                'email' => auth()->user()?->email,
            ],
            'auth_check' => auth()->check(),
            'session_id' => session()->getId(),
            'csrf_token_exists' => session()->has('_token'),
            'notifications_count' => Notification::where('user_id', auth()->id())->count(),
            'notifications_sample' => Notification::where('user_id', auth()->id())
                ->select('id', 'user_id', 'title', 'created_at')
                ->limit(3)
                ->get(),
            'delete_test' => 'Can you delete notification ID 1? (Only if you own it)'
        ]);
    }

    public function testDelete($id)
    {
        try {
            $notification = Notification::find($id);
            
            if (!$notification) {
                return response()->json([
                    'error' => 'Notification not found',
                    'id_requested' => $id
                ], 404);
            }

            if ($notification->user_id !== auth()->id()) {
                return response()->json([
                    'error' => 'Unauthorized',
                    'notification_owner' => $notification->user_id,
                    'your_id' => auth()->id()
                ], 403);
            }

            return response()->json([
                'can_delete' => true,
                'notification' => $notification,
                'message' => 'You can delete this notification'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
?>
