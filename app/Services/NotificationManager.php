<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

/**
 * NotificationManager - Unified notification handling
 * 
 * Menangani semua jenis notifikasi:
 * - Messages (pesan dari dosen/mahasiswa)
 * - Tasks (tugas/deadline)
 * - Announcements (pengumuman)
 * - System (notifikasi sistem)
 */
class NotificationManager
{
    /**
     * Create notification untuk user
     */
    public static function create(
        User $user,
        string $type,        // 'message', 'task', 'announcement', 'system'
        string $title,
        string $message,     // Changed from $body to $message (match DB column)
        ?User $fromUser = null,
        array $metadata = []
    ): Notification {
        $notification = Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,  // Changed from 'body' to 'message'
            'from' => $fromUser?->name ?? 'System',
            'read' => false,
        ]);

        return $notification;
    }

    /**
     * Broadcast ke multiple users
     */
    public static function broadcast(
        array $userIds,
        string $type,
        string $title,
        string $message,  // Changed from $body to $message
        ?User $fromUser = null,
        array $metadata = []
    ): array {
        $notifications = [];

        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if ($user) {
                $notifications[] = self::create(
                    $user,
                    $type,
                    $title,
                    $message,  // Pass $message instead of $body
                    $fromUser,
                    $metadata
                );
            }
        }

        return $notifications;
    }

    /**
     * Get unread notifications untuk user
     */
    public static function getUnread(User $user, int $limit = 10): array
    {
        return $user->notifications()
            ->where('read', false)
            ->latest()
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Mark notification sebagai read
     */
    public static function markAsRead(Notification $notification): void
    {
        $notification->update([
            'read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Mark all notifications sebagai read untuk user
     */
    public static function markAllAsRead(User $user): void
    {
        $user->notifications()
            ->where('read', false)
            ->update([
                'read' => true,
                'read_at' => now(),
            ]);
    }
}
