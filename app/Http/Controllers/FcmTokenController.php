<?php

namespace App\Http\Controllers;

use App\Models\FcmToken;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class FcmTokenController extends Controller
{
    /**
     * Register/update FCM token for user
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|string|min:100', // FCM tokens are usually long strings
            'device_name' => 'nullable|string|max:255',
            'browser_type' => 'nullable|string|max:50',
            'user_agent' => 'nullable|string',
        ]);

        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $token = $request->input('token');
            $deviceName = $request->input('device_name', 'Unknown Device');
            $browserType = $request->input('browser_type', 'Web');
            $userAgent = $request->input('user_agent', $request->header('User-Agent'));

            // Check if token already exists for user
            $existingToken = FcmToken::where('user_id', $user->id)
                ->where('token', $token)
                ->first();

            if ($existingToken) {
                // Update existing token
                $existingToken->update([
                    'device_name' => $deviceName,
                    'browser_type' => $browserType,
                    'user_agent' => $userAgent,
                    'active' => true,
                    'last_used_at' => now(),
                ]);

                Log::info("FCM token updated for user {$user->id}");

                return response()->json([
                    'success' => true,
                    'message' => 'FCM token updated',
                    'token_id' => $existingToken->id,
                ]);
            }

            // Create new token
            $newToken = FcmToken::create([
                'user_id' => $user->id,
                'token' => $token,
                'device_name' => $deviceName,
                'browser_type' => $browserType,
                'user_agent' => $userAgent,
                'active' => true,
                'last_used_at' => now(),
            ]);

            Log::info("FCM token registered for user {$user->id}");

            return response()->json([
                'success' => true,
                'message' => 'FCM token registered',
                'token_id' => $newToken->id,
            ]);

        } catch (\Exception $e) {
            Log::error('FCM token registration error: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to register FCM token',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get user's FCM tokens
     */
    public function getTokens(): JsonResponse
    {
        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $tokens = $user->fcmTokens()
                ->orderBy('created_at', 'desc')
                ->get(['id', 'device_name', 'browser_type', 'active', 'last_used_at', 'created_at']);

            return response()->json([
                'success' => true,
                'tokens' => $tokens,
                'count' => $tokens->count(),
            ]);

        } catch (\Exception $e) {
            Log::error('Get FCM tokens error: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to get tokens',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Deactivate a specific FCM token
     */
    public function deactivate(Request $request, FcmToken $token): JsonResponse
    {
        try {
            $user = auth()->user();

            if (!$user || $token->user_id !== $user->id) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $token->deactivate();

            Log::info("FCM token deactivated for user {$user->id}");

            return response()->json([
                'success' => true,
                'message' => 'FCM token deactivated',
            ]);

        } catch (\Exception $e) {
            Log::error('Deactivate FCM token error: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to deactivate token',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a specific FCM token
     */
    public function delete(Request $request, FcmToken $token): JsonResponse
    {
        try {
            $user = auth()->user();

            if (!$user || $token->user_id !== $user->id) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $token->delete();

            Log::info("FCM token deleted for user {$user->id}");

            return response()->json([
                'success' => true,
                'message' => 'FCM token deleted',
            ]);

        } catch (\Exception $e) {
            Log::error('Delete FCM token error: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to delete token',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cleanup all inactive tokens
     */
    public function cleanup(): JsonResponse
    {
        try {
$deleted = FcmToken::where('active', false)
                ->delete();

            Log::info("Cleaned up {$deleted} FCM tokens");

            return response()->json([
                'success' => true,
                'message' => "Deleted {$deleted} inactive tokens",
                'count' => $deleted,
            ]);

        } catch (\Exception $e) {
            Log::error('FCM token cleanup error: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to cleanup tokens',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
