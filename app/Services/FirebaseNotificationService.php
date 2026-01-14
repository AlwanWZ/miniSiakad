<?php

namespace App\Services;

use App\Models\FcmToken;
use App\Models\User;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Exception;

class FirebaseNotificationService
{
    protected $messaging;
    protected $database;

    public function __construct()
    {
        try {
            $factory = new Factory();
            
            // Initialize Firebase with credentials from file or env
            if (file_exists(base_path('firebase_credentials.json'))) {
                $this->messaging = $factory
                    ->withServiceAccount(base_path('firebase_credentials.json'))
                    ->createMessaging();
                    
                $this->database = $factory
                    ->withServiceAccount(base_path('firebase_credentials.json'))
                    ->createDatabase();
            }
        } catch (Exception $e) {
            \Log::error('Firebase initialization error: ' . $e->getMessage());
        }
    }

    /**
     * Send push notification to user
     */
    public function sendToUser(User $user, $title, $body, $data = [])
    {
        $fcmTokens = FcmToken::where('user_id', $user->id)
            ->where('is_active', true)
            ->pluck('token')
            ->toArray();

        if (empty($fcmTokens)) {
            return false;
        }

        try {
            foreach ($fcmTokens as $token) {
                $message = CloudMessage::withTarget('token', $token)
                    ->withNotification(Notification::create($title, $body))
                    ->withData($data);

                $this->messaging->send($message);
            }

            return true;
        } catch (Exception $e) {
            \Log::error('FCM send error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send to multiple users
     */
    public function sendToMultipleUsers($userIds, $title, $body, $data = [])
    {
        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if ($user) {
                $this->sendToUser($user, $title, $body, $data);
            }
        }
    }

    /**
     * Save KHS to Firestore
     */
    public function saveKhsToFirestore($studentId, $khsData)
    {
        try {
            if (!$this->database) {
                return false;
            }

            $reference = 'khs/' . $studentId;
            $this->database->getReference($reference)->set($khsData);

            return true;
        } catch (Exception $e) {
            \Log::error('Firestore KHS save error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Save Calendar to Firestore
     */
    public function saveCalendarToFirestore($userId, $calendarData)
    {
        try {
            if (!$this->database) {
                return false;
            }

            $reference = 'calendars/' . $userId;
            $this->database->getReference($reference)->set($calendarData);

            return true;
        } catch (Exception $e) {
            \Log::error('Firestore Calendar save error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get KHS from Firestore
     */
    public function getKhsFromFirestore($studentId)
    {
        try {
            if (!$this->database) {
                return null;
            }

            $reference = 'khs/' . $studentId;
            $snapshot = $this->database->getReference($reference)->getSnapshot();

            return $snapshot->getValue();
        } catch (Exception $e) {
            \Log::error('Firestore KHS get error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get Calendar from Firestore
     */
    public function getCalendarFromFirestore($userId)
    {
        try {
            if (!$this->database) {
                return null;
            }

            $reference = 'calendars/' . $userId;
            $snapshot = $this->database->getReference($reference)->getSnapshot();

            return $snapshot->getValue();
        } catch (Exception $e) {
            \Log::error('Firestore Calendar get error: ' . $e->getMessage());
            return null;
        }
    }
}
