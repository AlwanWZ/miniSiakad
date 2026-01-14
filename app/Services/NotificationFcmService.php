<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\FcmToken;
use App\Models\User;
use App\Models\NotificationSchedule;
use Illuminate\Support\Facades\Log;

/**
 * Service untuk mengirim notifikasi ke FCM (Desktop Notifications)
 * Integrate dengan sistem notifikasi yang sudah ada
 */
class NotificationFcmService
{
    protected $fcmService;

    public function __construct(FcmNotificationService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Kirim notifikasi ke FCM saat ada notifikasi baru dibuat
     * Dipanggil setelah Notification::create() di berbagai controller
     */
    public function sendToFcmOnNotificationCreated(Notification $notification)
    {
        try {
            $user = $notification->user;
            if (!$user) {
                return false;
            }

            // Get user's FCM tokens
            $tokens = FcmToken::where('user_id', $user->id)
                ->where('is_active', true)
                ->pluck('token')
                ->toArray();

            if (empty($tokens)) {
                Log::info('No FCM tokens found for user: ' . $user->id);
                return false;
            }

            // Map notifikasi type ke icon/color
            $typeConfig = $this->getTypeConfig($notification->type);

            // Prepare FCM payload
            $payload = [
                'notification' => [
                    'title' => $notification->title ?? 'Notifikasi Baru',
                    'body' => $this->truncateBody($notification->body ?? $notification->message ?? ''),
                    'image' => $typeConfig['icon'] ?? null,
                ],
                'data' => [
                    'type' => $notification->type ?? 'notification',
                    'notification_id' => (string)$notification->id,
                    'user_id' => (string)$user->id,
                    'color' => $typeConfig['color'] ?? '#0d47a1',
                    'click_action' => $this->getClickAction($notification->type),
                    'timestamp' => now()->toIso8601String(),
                ],
                'android' => [
                    'priority' => 'high',
                    'notification' => [
                        'sound' => 'default',
                        'color' => $typeConfig['color'] ?? '#0d47a1',
                        'tag' => 'notification_' . $notification->id,
                        'click_action' => $this->getClickAction($notification->type),
                    ],
                    'ttl' => '86400s', // 24 hours
                ],
                'apns' => [
                    'headers' => [
                        'apns-priority' => '10',
                    ],
                    'payload' => [
                        'aps' => [
                            'sound' => 'default',
                            'badge' => 1,
                        ],
                    ],
                ],
            ];

            // Send to all user's devices
            foreach ($tokens as $token) {
                try {
                    $this->fcmService->sendToToken($token, $payload);
                } catch (\Exception $e) {
                    Log::error('FCM send failed for token: ' . $e->getMessage());
                    // Mark token as inactive if failed
                    FcmToken::where('token', $token)->update(['is_active' => false]);
                }
            }

            Log::info('Notification sent to FCM for notification ID: ' . $notification->id);
            return true;

        } catch (\Exception $e) {
            Log::error('NotificationFcmService error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Kirim notifikasi ke FCM untuk scheduled notification
     * Dipanggil oleh SendScheduledNotifications command
     */
    public function sendScheduledNotificationToFcm(NotificationSchedule $schedule, ?User $user = null)
    {
        try {
            // If no specific user, send to all users based on type
            $users = $user ? [$user] : $this->getTargetUsers($schedule);

            foreach ($users as $targetUser) {
                // Check if user wants this type of notification
                if (!$this->userWantsNotificationType($targetUser, $schedule->type)) {
                    continue;
                }

                // Get user's FCM tokens
                $tokens = FcmToken::where('user_id', $targetUser->id)
                    ->where('is_active', true)
                    ->pluck('token')
                    ->toArray();

                if (empty($tokens)) {
                    continue;
                }

                $typeConfig = $this->getTypeConfig($schedule->type);

                $payload = [
                    'notification' => [
                        'title' => $schedule->title ?? 'Penjadwalan Notifikasi',
                        'body' => $this->truncateBody($schedule->message ?? ''),
                        'image' => $typeConfig['icon'] ?? null,
                    ],
                    'data' => [
                        'type' => $schedule->type ?? 'scheduled',
                        'schedule_id' => (string)$schedule->id,
                        'user_id' => (string)$targetUser->id,
                        'color' => $typeConfig['color'] ?? '#0d47a1',
                        'click_action' => $this->getClickAction($schedule->type),
                        'frequency' => $schedule->frequency,
                        'timestamp' => now()->toIso8601String(),
                    ],
                    'android' => [
                        'priority' => 'high',
                        'notification' => [
                            'sound' => 'default',
                            'color' => $typeConfig['color'] ?? '#0d47a1',
                            'tag' => 'scheduled_' . $schedule->id,
                        ],
                        'ttl' => '86400s',
                    ],
                ];

                foreach ($tokens as $token) {
                    try {
                        $this->fcmService->sendToToken($token, $payload);
                    } catch (\Exception $e) {
                        Log::error('FCM send failed: ' . $e->getMessage());
                        FcmToken::where('token', $token)->update(['is_active' => false]);
                    }
                }
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Error sending scheduled notification to FCM: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Broadcast notifikasi ke semua user
     * Untuk pengumuman atau notifikasi sistem
     */
    public function broadcastNotificationToAllUsers(array $data, ?string $targetRole = null)
    {
        try {
            // Get all users or specific role
            $query = User::query();
            if ($targetRole && $targetRole !== 'all') {
                $query->where('role', $targetRole);
            }

            $users = $query->get();
            $typeConfig = $this->getTypeConfig($data['type'] ?? 'announcement');

            $payload = [
                'notification' => [
                    'title' => $data['title'] ?? 'Pengumuman Baru',
                    'body' => $this->truncateBody($data['body'] ?? $data['message'] ?? ''),
                    'image' => $typeConfig['icon'] ?? null,
                ],
                'data' => [
                    'type' => $data['type'] ?? 'announcement',
                    'color' => $typeConfig['color'] ?? '#0d47a1',
                    'click_action' => $this->getClickAction($data['type'] ?? 'announcement'),
                    'timestamp' => now()->toIso8601String(),
                    'broadcast' => 'true',
                ],
                'android' => [
                    'priority' => 'high',
                    'notification' => [
                        'sound' => 'default',
                        'color' => $typeConfig['color'] ?? '#0d47a1',
                    ],
                ],
            ];

            $successCount = 0;
            foreach ($users as $user) {
                $tokens = FcmToken::where('user_id', $user->id)
                    ->where('is_active', true)
                    ->pluck('token')
                    ->toArray();

                foreach ($tokens as $token) {
                    try {
                        $this->fcmService->sendToToken($token, $payload);
                        $successCount++;
                    } catch (\Exception $e) {
                        Log::error('FCM broadcast failed: ' . $e->getMessage());
                        FcmToken::where('token', $token)->update(['is_active' => false]);
                    }
                }
            }

            Log::info('Broadcast sent to ' . $successCount . ' devices');
            return true;

        } catch (\Exception $e) {
            Log::error('Broadcast error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get configuration berdasarkan notification type
     */
    private function getTypeConfig(string $type): array
    {
        $configs = [
            'task' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995506.png',
                'color' => '#FF6B6B', // Red
            ],
            'task_new' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995506.png',
                'color' => '#FF6B6B',
            ],
            'schedule' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/2371/2371385.png',
                'color' => '#4ECDC4', // Teal
            ],
            'message' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995466.png',
                'color' => '#45B7D1', // Blue
            ],
            'message_new' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995466.png',
                'color' => '#45B7D1',
            ],
            'message_dosen' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995466.png',
                'color' => '#45B7D1',
            ],
            'message_akademik' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995466.png',
                'color' => '#45B7D1',
            ],
            'announcement' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995526.png',
                'color' => '#F0AD4E', // Orange
            ],
            'announcement_new' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995526.png',
                'color' => '#F0AD4E',
            ],
            'system' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995490.png',
                'color' => '#0d47a1', // Dark Blue
            ],
            'deadline' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/2371/2371385.png',
                'color' => '#E74C3C', // Dark Red
            ],
            'reminder' => [
                'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995494.png',
                'color' => '#9B59B6', // Purple
            ],
        ];

        return $configs[$type] ?? [
            'icon' => 'https://cdn-icons-png.flaticon.com/512/1995/1995490.png',
            'color' => '#0d47a1',
        ];
    }

    /**
     * Get click action URL berdasarkan notification type
     */
    private function getClickAction(string $type): string
    {
        $actions = [
            'task' => '/tasks',
            'task_new' => '/tasks',
            'schedule' => '/schedules',
            'message' => '/messages',
            'message_new' => '/messages',
            'message_dosen' => '/messages',
            'message_akademik' => '/messages',
            'announcement' => '/announcements',
            'announcement_new' => '/announcements',
            'system' => '/',
            'deadline' => '/tasks',
            'reminder' => '/notifications',
        ];

        return $actions[$type] ?? '/notifications';
    }

    /**
     * Truncate body agar tidak terlalu panjang untuk mobile
     */
    private function truncateBody(string $body, int $maxLength = 150): string
    {
        if (strlen($body) > $maxLength) {
            return substr($body, 0, $maxLength) . '...';
        }
        return $body;
    }

    /**
     * Get target users untuk scheduled notification
     */
    private function getTargetUsers(NotificationSchedule $schedule): array
    {
        // If specific user is set, return only that user
        if ($schedule->user_id) {
            $user = User::find($schedule->user_id);
            return $user ? [$user] : [];
        }

        // Otherwise, get based on type or all users
        return User::where('role', '!=', 'admin')
            ->get()
            ->toArray();
    }

    /**
     * Check apakah user ingin menerima notifikasi type tertentu
     */
    private function userWantsNotificationType(User $user, string $type): bool
    {
        $settings = $user->notificationSetting;
        if (!$settings) {
            return true; // Default accept if no settings
        }

        $typeMap = [
            'task' => 'task_notifications',
            'task_new' => 'task_notifications',
            'schedule' => 'schedule_notifications',
            'message' => 'message_notifications',
            'message_new' => 'message_notifications',
            'message_dosen' => 'message_notifications',
            'message_akademik' => 'message_notifications',
            'announcement' => 'announcement_notifications',
            'announcement_new' => 'announcement_notifications',
        ];

        $settingKey = $typeMap[$type] ?? null;
        if ($settingKey) {
            return (bool)$settings->$settingKey;
        }

        return true;
    }

    /**
     * Send test notification to verify setup
     */
    public function sendTestNotification(User $user, string $title = 'Test Notification', string $body = 'This is a test notification from miniSiakad'): bool
    {
        try {
            $tokens = FcmToken::where('user_id', $user->id)
                ->where('is_active', true)
                ->pluck('token')
                ->toArray();

            if (empty($tokens)) {
                Log::warning('No FCM tokens for test notification to user: ' . $user->id);
                return false;
            }

            $payload = [
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => [
                    'type' => 'test',
                    'test' => 'true',
                    'timestamp' => now()->toIso8601String(),
                ],
                'android' => [
                    'priority' => 'high',
                    'notification' => [
                        'sound' => 'default',
                        'color' => '#0d47a1',
                    ],
                ],
            ];

            foreach ($tokens as $token) {
                try {
                    $this->fcmService->sendToToken($token, $payload);
                } catch (\Exception $e) {
                    Log::error('Test notification send failed: ' . $e->getMessage());
                }
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Test notification error: ' . $e->getMessage());
            return false;
        }
    }
}
