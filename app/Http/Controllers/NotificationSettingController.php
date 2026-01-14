<?php

namespace App\Http\Controllers;

use App\Models\NotificationSetting;
use Illuminate\Http\Request;

/**
 * @method void middleware(string $middleware, array $options = [])
 */
class NotificationSettingController extends Controller
{
    public function __construct()
    {
    }

    /**
     * Show user's notification settings
     */
    public function show()
    {
        $settings = NotificationSetting::firstOrCreate(['user_id' => auth()->id()]);
        return view('notifications.settings', compact('settings'));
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
            'quiet_hours_start' => 'nullable|date_format:H:i',
            'quiet_hours_end' => 'nullable|date_format:H:i',
            'notification_frequency' => 'in:all,daily_digest,weekly_digest',
        ]);

        $settings = NotificationSetting::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return redirect()->back()->with('success', 'Notification settings updated successfully');
    }

    /**
     * Get settings via API
     */
    public function getSettings()
    {
        $settings = NotificationSetting::firstOrCreate(['user_id' => auth()->id()]);

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    /**
     * Update settings via API
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'task_notifications' => 'boolean',
            'schedule_notifications' => 'boolean',
            'message_notifications' => 'boolean',
            'announcement_notifications' => 'boolean',
            'email_notifications' => 'boolean',
            'quiet_hours_start' => 'nullable|date_format:H:i',
            'quiet_hours_end' => 'nullable|date_format:H:i',
            'notification_frequency' => 'in:all,daily_digest,weekly_digest',
        ]);

        $settings = NotificationSetting::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Settings updated successfully',
            'data' => $settings,
        ]);
    }
}
