<?php

namespace App\Http\Controllers\Admin;

use App\Services\FcmNotificationService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

class FcmNotificationController extends Controller
{
    private $fcmService;

    public function __construct(FcmNotificationService $fcmService)
    {
        $this->fcmService = $fcmService;
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Show FCM notification sender form
     */
    public function send(): View
    {
        return view('admin.fcm.send', [
            'users' => User::orderBy('name')->get(),
            'roles' => ['student', 'dosen', 'admin'],
        ]);
    }

    /**
     * Send FCM notification
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'body' => 'required|string|max:500',
            'recipient_type' => 'required|in:user,role,all',
            'user_id' => 'nullable|required_if:recipient_type,user|exists:users,id',
            'role' => 'nullable|required_if:recipient_type,role|string',
            'image_url' => 'nullable|url',
            'data' => 'nullable|json',
        ]);

        try {
            $title = $request->input('title');
            $body = $request->input('body');
            $recipientType = $request->input('recipient_type');
            $imageUrl = $request->input('image_url');
            $data = $request->input('data') ? json_decode($request->input('data'), true) : [];

            $results = [];

            switch ($recipientType) {
                case 'user':
                    $userId = $request->input('user_id');
                    $user = User::find($userId);

                    if (!$user) {
                        return back()->with('error', 'User not found');
                    }

                    $results = $this->fcmService->sendToUser($user, $title, $body, $data, $imageUrl);
                    break;

                case 'role':
                    $role = $request->input('role');
                    $userIds = User::where('role', $role)->pluck('id')->toArray();

                    if (empty($userIds)) {
                        return back()->with('error', "No users found with role: {$role}");
                    }

                    $results = $this->fcmService->sendToUsers($userIds, $title, $body, $data, $imageUrl);
                    break;

                case 'all':
                    $userIds = User::pluck('id')->toArray();
                    $results = $this->fcmService->sendToUsers($userIds, $title, $body, $data, $imageUrl);
                    break;
            }

            $message = "✅ FCM notification sent! Success: {$results['success']}, Failed: {$results['failed']}";

            Log::info('FCM notification sent by admin', [
                'title' => $title,
                'recipient_type' => $recipientType,
                'results' => $results,
            ]);

            return back()->with('success', $message);

        } catch (\Exception $e) {
            Log::error('FCM notification send error: ' . $e->getMessage());
            return back()->with('error', 'Failed to send notification: ' . $e->getMessage());
        }
    }

    /**
     * Show FCM token management
     */
    public function tokens()
    {
        $tokens = \App\Models\FcmToken::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.fcm.tokens', [
            'tokens' => $tokens,
        ]);
    }

    /**
     * Get FCM status
     */
    public function status()
    {
        $totalTokens = \App\Models\FcmToken::count();
        $activeTokens = \App\Models\FcmToken::active()->count();
        $usersWithTokens = \App\Models\FcmToken::distinct('user_id')->count('user_id');
        $isConfigured = $this->fcmService->isConfigured();

        return view('admin.fcm.status', [
            'total_tokens' => $totalTokens,
            'active_tokens' => $activeTokens,
            'users_with_tokens' => $usersWithTokens,
            'is_configured' => $isConfigured,
        ]);
    }
}
