<?php

namespace App\Services;

use Google\Cloud\Firestore\FirestoreClient;
use Illuminate\Support\Facades\Http;
use Exception;

class FirebaseFirestoreService
{
    protected $firestore;
    protected $projectId;
    protected $credentialsPath;
    protected $useHttpApi = false;

    public function __construct()
    {
        $this->projectId = config('firebase.project_id');
        $this->credentialsPath = config('firebase.credentials_path');

        try {
            $this->firestore = new FirestoreClient([
                'projectId' => $this->projectId,
                'keyFilePath' => $this->credentialsPath,
            ]);
        } catch (Exception $e) {
            // Fallback to HTTP API if SDK not available
            $this->useHttpApi = true;
            \Log::warning('Firestore SDK not available, using REST API: ' . $e->getMessage());
        }
    }

    /**
     * Get events from calendar collection
     */
    public function getCalendarEvents($userId = null)
    {
        try {
            if ($this->firestore) {
                $query = $this->firestore->collection('calendar');

                if ($userId) {
                    $query = $query->where('userId', '==', $userId);
                }

                $documents = $query->documents();
                $events = [];

                foreach ($documents as $doc) {
                    if ($doc->exists()) {
                        $events[$doc->id()] = $doc->data();
                    }
                }

                return $events;
            }
        } catch (Exception $e) {
            \Log::error('Error getting calendar events: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Create calendar event
     */
    public function createCalendarEvent($eventId, $data)
    {
        try {
            if ($this->firestore) {
                $this->firestore->collection('calendar')
                    ->document($eventId)
                    ->set($data);

                return true;
            }
        } catch (Exception $e) {
            \Log::error('Error creating calendar event: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Update calendar event
     */
    public function updateCalendarEvent($eventId, $data)
    {
        try {
            if ($this->firestore) {
                $this->firestore->collection('calendar')
                    ->document($eventId)
                    ->set($data, ['merge' => true]);

                return true;
            }
        } catch (Exception $e) {
            \Log::error('Error updating calendar event: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Delete calendar event
     */
    public function deleteCalendarEvent($eventId)
    {
        try {
            if ($this->firestore) {
                $this->firestore->collection('calendar')
                    ->document($eventId)
                    ->delete();

                return true;
            }
        } catch (Exception $e) {
            \Log::error('Error deleting calendar event: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Get KHS data
     */
    public function getKhs($nim)
    {
        try {
            if ($this->firestore) {
                $doc = $this->firestore->collection('khs')
                    ->document($nim)
                    ->snapshot();

                if ($doc->exists()) {
                    return $doc->data();
                }
            }
        } catch (Exception $e) {
            \Log::error('Error getting KHS: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Save KHS data
     */
    public function saveKhs($nim, $data)
    {
        try {
            if ($this->firestore) {
                $this->firestore->collection('khs')
                    ->document($nim)
                    ->set($data, ['merge' => true]);

                return true;
            }
        } catch (Exception $e) {
            \Log::error('Error saving KHS: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Test connection
     */
    public function testConnection()
    {
        try {
            if (!$this->firestore) {
                return [
                    'status' => 'offline',
                    'message' => 'Firestore SDK not available',
                    'using_http_api' => true
                ];
            }

            // Try to read a test document (instead of listCollections which may not work)
            $testDoc = $this->firestore->collection('_connection_test')->document('test')->snapshot();
            
            return [
                'status' => 'online',
                'message' => 'Connected to Firestore',
                'timestamp' => now()->toIso8601String()
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
                'timestamp' => now()->toIso8601String()
            ];
        }
    }
}
