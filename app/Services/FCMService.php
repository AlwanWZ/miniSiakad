<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FCMService
{
    private static $messaging = null;

    /**
     * Get Firebase Messaging instance with OAuth 2.0 Service Account
     * Requires: FIREBASE_CREDENTIALS env variable pointing to service account JSON file
     */
    private static function getMessaging()
    {
        if (self::$messaging === null) {
            try {
                $credentialsPath = config('firebase.credentials_path');
                
                if (!$credentialsPath || !file_exists($credentialsPath)) {
                    throw new \Exception('Firebase credentials file not found at: ' . $credentialsPath);
                }

                $factory = (new Factory)
                    ->withServiceAccount($credentialsPath);
                
                $firebase = $factory->create();
                self::$messaging = $firebase->messaging();
            } catch (\Exception $e) {
                Log::error('FCM: Failed to initialize Firebase Messaging: ' . $e->getMessage());
                throw $e;
            }
        }

        return self::$messaging;
    }

    /**
     * Send FCM notification to user devices via FCM API v1
     * Uses OAuth 2.0 Service Account authentication
     */
    public static function sendNotificationToUser($userId, $title, $message, $data = [])
    {
        try {
            $user = \App\Models\User::find($userId);
            if (!$user) {
                Log::warning('FCM: User not found', ['user_id' => $userId]);
                return false;
            }

            // Get user's active FCM tokens
            $tokens = \App\Models\FcmToken::where('user_id', $userId)
                ->where('is_active', true)
                ->pluck('token')
                ->toArray();

            if (empty($tokens)) {
                Log::info('FCM: No active tokens for user', ['user_id' => $userId]);
                return false;
            }

            Log::info('FCM: Sending to ' . count($tokens) . ' devices', ['user_id' => $userId]);

            $successCount = 0;
            foreach ($tokens as $token) {
                if (self::sendToToken($token, $title, $message, $data)) {
                    $successCount++;
                }
            }

            Log::info('FCM: Sent to ' . $successCount . '/' . count($tokens) . ' devices', ['user_id' => $userId]);
            return $successCount > 0;
        } catch (\Exception $e) {
            Log::error('FCM Service Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send notification to specific token using FCM API v1
     * Authenticates via OAuth 2.0 with Service Account
     * Uses send2() for Web Push compatibility
     */
    private static function sendToToken($token, $title, $message, $data = [])
    {
        try {
            $messaging = self::getMessaging();

            // Create notification object with required fields for Web Push
            $notification = Notification::create($title, $message);

            // Build cloud message with FCM v1 API format
            // IMPORTANT: For Web Push, we need to include notification in the message
            $cloudMessage = CloudMessage::withTarget('token', $token)
                ->withNotification($notification)
                ->withData($data);

            // Send via FCM API v1
            // For Web Push to show desktop notification, we must use send() method
            $report = $messaging->send($cloudMessage);

            Log::info('FCM: Notification sent successfully', [
                'token' => substr($token, 0, 20) . '...',
                'title' => $title,
            ]);
            return true;
        } catch (\Kreait\Firebase\Exception\Messaging\InvalidArgument $e) {
            Log::warning('FCM: Invalid token (deactivating)', [
                'token' => substr($token, 0, 20) . '...',
                'error' => $e->getMessage(),
            ]);
            // Deactivate invalid token
            \App\Models\FcmToken::where('token', $token)->update(['is_active' => false]);
            return false;
        } catch (\Kreait\Firebase\Exception\Messaging\InvalidMessage $e) {
            Log::error('FCM: Invalid message format: ' . $e->getMessage());
            return false;
        } catch (\Exception $e) {
            Log::error('FCM: Token send error: ' . $e->getMessage(), [
                'token' => substr($token, 0, 20) . '...',
            ]);
            return false;
        }
    }

    /**
     * Save FCM token from frontend
     * Called by frontend after token registration
     */
    public static function saveFcmToken($userId, $token, $userAgent = null)
    {
        try {
            \App\Models\FcmToken::updateOrCreate(
                [
                    'user_id' => $userId,
                    'token' => $token,
                ],
                [
                    'user_agent' => $userAgent,
                    'is_active' => true,
                    'last_used_at' => now(),
                ]
            );

            Log::info('FCM: Token saved', ['user_id' => $userId]);
            return true;
        } catch (\Exception $e) {
            Log::error('FCM: Save token error: ' . $e->getMessage());
            return false;
        }
    }
}
