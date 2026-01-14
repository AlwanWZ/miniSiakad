<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\NotificationLog;
use App\Models\NotificationSetting;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send notification to user
     */
    public function sendNotification(User $user, array $data)
    {
        // Check user notification settings
        $settings = NotificationSetting::firstOrCreate(['user_id' => $user->id]);

        $type = $data['type'] ?? 'system';

        // Check if user can receive this type
        if (!$settings->canReceiveNotification($type)) {
            return null;
        }

        // Check quiet hours
        if ($settings->isInQuietHours()) {
            // Queue for later or skip
            Log::info("Notification for user {$user->id} skipped due to quiet hours");
            return null;
        }

        // Create notification via NotificationManager
        $notification = NotificationManager::create(
            $user,
            $type,
            $data['title'] ?? 'Notifikasi',
            $data['message'] ?? '',
            null  // No specific from user
        );

        // Log the notification
        NotificationLog::create([
            'notification_id' => $notification->id,
            'user_id' => $user->id,
            'channel' => 'in-app',
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        return $notification;
    }

    /**
     * Send notification to multiple users
     */
    public function sendNotificationToMultiple(array $userIds, array $data)
    {
        $notifications = [];

        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if ($user) {
                $notification = $this->sendNotification($user, $data);
                if ($notification) {
                    $notifications[] = $notification;
                }
            }
        }

        return $notifications;
    }

    /**
     * Schedule a notification to send later
     */
    public function scheduleNotification(User $user, array $data)
    {
        return \App\Models\NotificationSchedule::create([
            'user_id' => $user->id,
            'title' => $data['title'] ?? 'Notifikasi Terjadwal',
            'message' => $data['message'] ?? '',
            'type' => $data['type'] ?? 'system',
            'frequency' => $data['frequency'] ?? 'once',
            'send_time' => $data['send_time'] ?? now()->addHour(),
            'send_date' => $data['send_date'] ?? now()->toDateString(),
            'days' => $data['days'] ?? [],
            'is_active' => $data['is_active'] ?? true,
            'related_type' => $data['related_type'] ?? null,
            'data' => $data['extra_data'] ?? null,
        ]);
    }

    /**
     * Get unread notification count
     */
    public function getUnreadCount(User $user)
    {
        return $user->notifications()
            ->where('read', false)
            ->count();
    }

    /**
     * Get unread notifications
     */
    public function getUnreadNotifications(User $user, $limit = 10)
    {
        return $user->notifications()
            ->where('read', false)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get all notifications
     */
    public function getAllNotifications(User $user, $limit = 20)
    {
        return $user->notifications()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get notifications by type
     */
    public function getNotificationsByType(User $user, string $type, $limit = 10)
    {
        return $user->notifications()
            ->where('type', $type)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Notification $notification)
    {
        $notification->markAsRead();
        return $notification;
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(User $user)
    {
        return $user->notifications()
            ->where('read', false)
            ->update([
                'read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Delete notification
     */
    public function deleteNotification(Notification $notification)
    {
        return $notification->delete();
    }

    /**
     * Delete all notifications for user
     */
    public function deleteAllNotifications(User $user)
    {
        return $user->notifications()->delete();
    }

    /**
     * Send schedule notifications (for cron job)
     */
    public function sendScheduledNotifications()
    {
        $schedules = \App\Models\NotificationSchedule::where('is_active', true)->get();
        $fcmService = app(NotificationFcmService::class);

        foreach ($schedules as $schedule) {
            if ($schedule->shouldSendToday()) {
                // Check if already sent today
                $lastSent = $schedule->last_sent_at ? $schedule->last_sent_at->toDateString() : null;
                if ($lastSent !== now()->toDateString()) {
                    // Send the notification
                    $notification = $this->sendNotification($schedule->user, [
                        'title' => $schedule->title,
                        'message' => $schedule->message,
                        'type' => $schedule->type,
                        'related_type' => $schedule->related_type,
                        'extra_data' => $schedule->data,
                    ]);

                    // SEND TO FCM - Desktop Push Notification
                    if ($notification) {
                        try {
                            $fcmService->sendToFcmOnNotificationCreated($notification);
                        } catch (\Exception $e) {
                            Log::error('FCM scheduled notification failed: ' . $e->getMessage());
                        }
                    }

                    // Update last sent time
                    $schedule->update(['last_sent_at' => now()]);
                }
            }
        }
    }
}
