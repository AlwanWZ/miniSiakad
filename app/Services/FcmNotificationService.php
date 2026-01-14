<?php

namespace App\Services;

use App\Models\FcmToken;
use App\Models\User;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class FcmNotificationService
{
    private $messaging;

    public function __construct()
    {
        try {
            $credentialsPath = config('firebase.credentials_path');
            if (!file_exists($credentialsPath)) {
                Log::warning('Firebase credentials file not found: ' . $credentialsPath);
            }

            $factory = (new Factory)
                ->withServiceAccount($credentialsPath);

            $this->messaging = $factory->createMessaging();
        } catch (\Exception $e) {
            Log::error('FCM Service initialization error: ' . $e->getMessage());
            $this->messaging = null;
        }
    }

    /**
     * Send FCM notification to a single user
     */
    public function sendToUser(
        User $user,
        string $title,
        string $body,
        array $data = [],
        ?string $imageUrl = null
    ): array {
        $tokens = $user->fcmTokens()->valid()->pluck('token')->toArray();

        if (empty($tokens)) {
            Log::warning("No valid FCM tokens for user: {$user->id}");
            return ['success' => 0, 'failed' => 0, 'message' => 'No valid tokens'];
        }

        return $this->sendToTokens($tokens, $title, $body, $data, $imageUrl);
    }

    /**
     * Send FCM notification to multiple users
     */
    public function sendToUsers(
        array $userIds,
        string $title,
        string $body,
        array $data = [],
        ?string $imageUrl = null
    ): array {
        $tokens = FcmToken::valid()
            ->whereIn('user_id', $userIds)
            ->pluck('token')
            ->toArray();

        if (empty($tokens)) {
            Log::warning('No valid FCM tokens found for user IDs: ' . json_encode($userIds));
            return ['success' => 0, 'failed' => 0, 'message' => 'No valid tokens'];
        }

        return $this->sendToTokens($tokens, $title, $body, $data, $imageUrl);
    }

    /**
     * Send FCM notification to specific tokens
     */
    public function sendToTokens(
        array $tokens,
        string $title,
        string $body,
        array $data = [],
        ?string $imageUrl = null
    ): array {
        if (!$this->messaging) {
            Log::error('FCM messaging service not initialized');
            return ['success' => 0, 'failed' => count($tokens), 'message' => 'Service not initialized'];
        }

        $results = [
            'success' => 0,
            'failed' => 0,
            'tokens' => [],
        ];

        // Build notification
        $notification = Notification::create($title, $body);

        // Add image if provided
        if ($imageUrl) {
            $notification = $notification->withImage($imageUrl);
        }

        // Send to each token
        foreach ($tokens as $token) {
            try {
                $message = CloudMessage::withTarget('token', $token)
                    ->withNotification($notification);

                // Add data if provided
                if (!empty($data)) {
                    $message = $message->withData($data);
                }

                $this->messaging->send($message);
                $results['success']++;

                // Update last used time
                FcmToken::where('token', $token)->update(['last_used_at' => now()]);

            } catch (\Exception $e) {
                $results['failed']++;
                Log::error("FCM send error for token: {$token}", [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        Log::info('FCM notification sent', [
            'title' => $title,
            'success' => $results['success'],
            'failed' => $results['failed'],
        ]);

        return $results;
    }

    /**
     * Send to a specific topic
     */
    public function sendToTopic(
        string $topic,
        string $title,
        string $body,
        array $data = [],
        ?string $imageUrl = null
    ): bool {
        if (!$this->messaging) {
            Log::error('FCM messaging service not initialized');
            return false;
        }

        try {
            $notification = Notification::create($title, $body);

            if ($imageUrl) {
                $notification = $notification->withImage($imageUrl);
            }

            $message = CloudMessage::withTarget('topic', $topic)
                ->withNotification($notification);

            if (!empty($data)) {
                $message = $message->withData($data);
            }

            $this->messaging->send($message);

            Log::info('FCM topic notification sent', [
                'topic' => $topic,
                'title' => $title,
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("FCM topic send error: {$topic}", [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Subscribe user to topic
     */
    public function subscribeToTopic(User $user, string $topic): bool
    {
        if (!$this->messaging) {
            Log::error('FCM messaging service not initialized');
            return false;
        }

        try {
            $tokens = $user->fcmTokens()->valid()->pluck('token')->toArray();

            if (empty($tokens)) {
                return false;
            }

            foreach ($tokens as $token) {
                $this->messaging->subscribeToTopic($topic, $token);
            }

            Log::info("User {$user->id} subscribed to topic: {$topic}");
            return true;

        } catch (\Exception $e) {
            Log::error("FCM topic subscription error", [
                'user_id' => $user->id,
                'topic' => $topic,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Unsubscribe user from topic
     */
    public function unsubscribeFromTopic(User $user, string $topic): bool
    {
        if (!$this->messaging) {
            return false;
        }

        try {
            $tokens = $user->fcmTokens()->valid()->pluck('token')->toArray();

            if (empty($tokens)) {
                return false;
            }

            foreach ($tokens as $token) {
                $this->messaging->unsubscribeFromTopic($topic, $token);
            }

            Log::info("User {$user->id} unsubscribed from topic: {$topic}");
            return true;

        } catch (\Exception $e) {
            Log::error("FCM topic unsubscription error", [
                'user_id' => $user->id,
                'topic' => $topic,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Cleanup invalid/expired tokens
     */
    public function cleanupInvalidTokens(): int
    {
        return FcmToken::where('active', false)
            ->delete();
    }

    /**
     * Check if FCM is properly configured
     */
    public function isConfigured(): bool
    {
        return $this->messaging !== null && file_exists(config('firebase.credentials_path'));
    }
}
