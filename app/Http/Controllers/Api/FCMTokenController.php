<?php

namespace App\Http\Controllers\Api;

use App\Models\FcmToken;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FCMTokenController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    // Register or update FCM token
    public function register(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            $request->validate([
                'token' => 'required|string',
            ]);

            $token = FcmToken::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'token' => $request->token,
                ],
                [
                    'user_agent' => $request->userAgent(),
                    'device_name' => $request->input('device_name', 'Unknown'),
                    'browser_type' => $request->input('browser_type', 'web'),
                    'is_active' => true,
                    'last_used_at' => now(),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'FCM token registered successfully',
                'token_id' => $token->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('FCM Register Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error registering token'], 500);
        }
    }

    // Get user's tokens
    public function getTokens()
    {
        try {
            $tokens = FcmToken::where('user_id', auth()->id())
                ->where('is_active', true)
                ->get(['id', 'device_name', 'browser_type', 'device_type', 'last_used_at', 'created_at']);

            return response()->json([
                'success' => true,
                'count' => count($tokens),
                'tokens' => $tokens,
            ]);
        } catch (\Exception $e) {
            \Log::error('Get Tokens Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error fetching tokens'], 500);
        }
    }

    // Deactivate single token
    public function deactivate($token)
    {
        try {
            $fcmToken = FcmToken::where('user_id', auth()->id())
                ->where('token', $token)
                ->first();

            if (!$fcmToken) {
                return response()->json(['error' => 'Token not found'], 404);
            }

            $fcmToken->update(['active' => false]);

            return response()->json([
                'success' => true,
                'message' => 'Token deactivated successfully',
            ]);
        } catch (\Exception $e) {
            \Log::error('Deactivate Token Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error deactivating token'], 500);
        }
    }

    // Delete single token
    public function delete($token)
    {
        try {
            $fcmToken = FcmToken::where('user_id', auth()->id())
                ->where('token', $token)
                ->first();

            if (!$fcmToken) {
                return response()->json(['error' => 'Token not found'], 404);
            }

            $fcmToken->delete();

            return response()->json([
                'success' => true,
                'message' => 'Token deleted successfully',
            ]);
        } catch (\Exception $e) {
            \Log::error('Delete Token Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error deleting token'], 500);
        }
    }

    // Cleanup old inactive tokens
    public function cleanup()
    {
        try {
            $deleted = FcmToken::where('is_active', false)
                ->orWhere('last_used_at', '<', now()->subDays(30))
                ->delete();

            return response()->json([
                'success' => true,
                'message' => "Cleaned up $deleted old tokens",
                'count' => $deleted,
            ]);
        } catch (\Exception $e) {
            \Log::error('Cleanup Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error during cleanup'], 500);
        }
    }

    // List user tokens
    public function index()
    {
        $tokens = FcmToken::where('user_id', auth()->id())->get();
        return response()->json(['tokens' => $tokens]);
    }

    // Save new FCM token
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_token' => 'required|string|unique:fcm_tokens',
            'device_name' => 'nullable|string',
            'device_type' => 'required|in:android,ios,web',
        ]);

        $token = FcmToken::create([
            'user_id' => auth()->id(),
            'device_token' => $validated['device_token'],
            'device_name' => $validated['device_name'] ?? 'Unknown',
            'device_type' => $validated['device_type'],
            'active' => true,
        ]);

        return response()->json(['message' => 'Token saved', 'token' => $token], 201);
    }

    // Invalidate single token (logout from device)
    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'device_token' => 'required|string',
        ]);

        FcmToken::where('user_id', auth()->id())
                ->where('device_token', $validated['device_token'])
                ->update(['is_active' => false]);

        return response()->json(['message' => 'Token invalidated']);
    }

    // Invalidate all tokens (logout all devices)
    public function invalidateAll()
    {
        FcmToken::where('user_id', auth()->id())
                ->update(['is_active' => false]);

        return response()->json(['message' => 'All tokens invalidated']);
    }

    // Get FCM statistics
    public function stats()
    {
        $stats = [
            'total_tokens' => FcmToken::count(),
            'active_tokens' => FcmToken::where('active', true)->count(),
            'by_device_type' => FcmToken::where('active', true)->pluck('device_type')->unique()->toArray()
        ];
        return response()->json($stats);
    }
}
