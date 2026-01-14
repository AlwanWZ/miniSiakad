<?php

namespace App\Http\Controllers;

use App\Models\NotificationSetting;
use Illuminate\Http\Request;

class NotificationSettingsController extends Controller
{
    /**
     * Show notification settings page
     */
    public function show()
    {
        $user = auth()->user();
        
        // Get or create user's notification settings
        $settings = $user->notificationSettings()->firstOrCreate([
            'user_id' => $user->id
        ], [
            'task_notifications' => true,
            'schedule_notifications' => true,
            'message_notifications' => true,
            'announcement_notifications' => true,
            'email_notifications' => false,
            'quiet_hours_start' => '22:00',
            'quiet_hours_end' => '08:00',
            'notification_frequency' => 'immediate'
        ]);

        return view('notification-settings', compact('settings'));
    }

    /**
     * Update notification settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'task_notifications' => 'boolean',
            'schedule_notifications' => 'boolean',
            'message_notifications' => 'boolean',
            'announcement_notifications' => 'boolean',
            'email_notifications' => 'boolean',
            'quiet_hours_start' => 'required|date_format:H:i',
            'quiet_hours_end' => 'required|date_format:H:i',
            'notification_frequency' => 'required|in:immediate,daily,weekly'
        ]);

        $user = auth()->user();
        $settings = $user->notificationSettings()->firstOrCreate(['user_id' => $user->id]);
        $settings->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengaturan notifikasi berhasil disimpan',
                'settings' => $settings->only([
                    'task_notifications',
                    'schedule_notifications',
                    'message_notifications',
                    'announcement_notifications',
                    'email_notifications',
                    'quiet_hours_start',
                    'quiet_hours_end',
                    'notification_frequency'
                ])
            ]);
        }

        return back()->with('success', 'Pengaturan notifikasi berhasil disimpan');
    }

    /**
     * Get user notification settings (API)
     */
    public function get()
    {
        $user = auth()->user();
        $settings = $user->notificationSettings()->firstOrCreate(['user_id' => $user->id]);

        return response()->json([
            'success' => true,
            'settings' => $settings
        ]);
    }
}
