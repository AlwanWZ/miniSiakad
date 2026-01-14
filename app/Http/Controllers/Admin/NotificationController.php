<?php

namespace App\Http\Controllers\Admin;

use App\Models\Notification;
use App\Models\FcmToken;
use App\Models\User;
use App\Services\NotificationFcmService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    public function send()
    {
        $users = User::where('role', 'mahasiswa')->get();
        return view('admin.notifications.send', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'type' => 'required|in:task,message_dosen,message_akademik,schedule',
        ]);

        // Save notification to database
        $notification = Notification::create([
            'user_id' => $validated['user_id'],
            'type' => $validated['type'],
            'title' => $validated['title'],
            'body' => $validated['body'],
            'is_read' => false,
            'is_sent' => true,
            'sent_at' => now(),
        ]);

        // SEND TO FCM - Desktop Push Notification
        try {
            $fcmService = app(NotificationFcmService::class);
            $fcmService->sendToFcmOnNotificationCreated($notification);
        } catch (\Exception $e) {
            \Log::error('FCM notification send failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Notifikasi berhasil dikirim ke pengguna');
    }

    private function sendViaFCM($notification)
    {
        $tokens = FcmToken::where('user_id', $notification->user_id)
                          ->where('is_active', true)
                          ->pluck('device_token')
                          ->toArray();

        if (empty($tokens)) {
            return;
        }

        // Firebase implementation will go here
        // For now, just mark as sent in database
    }

    public function index()
    {
        $notifications = Notification::with('user')->latest()->paginate(15);
        return view('admin.notifications.index', compact('notifications'));
    }

    public function show($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => true]);
        return view('admin.notifications.show', compact('notification'));
    }
}
