<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

/**
 * Ultra-Simple Test Notification API
 * Minimal dependencies - just return JSON
 */
class SimpleNotificationController
{
    /**
     * Send a simple test notification
     * Response: Plain JSON
     */
    public function sendTest(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Test notification sent successfully',
            'data' => [
                'notification_id' => 'test_' . time(),
                'timestamp' => now()->toIso8601String(),
                'user_id' => auth()->id() ?? null
            ]
        ]);
    }

    /**
     * Check notification status
     */
    public function getStatus(Request $request)
    {
        return response()->json([
            'success' => true,
            'unread_count' => 0,
            'total_count' => 0,
            'message' => 'Status check OK'
        ]);
    }
}
