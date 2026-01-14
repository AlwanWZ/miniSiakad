<?php

namespace App\Services;

use App\Services\FirestoreRestService;
use Carbon\Carbon;

class FirestoreCalendarService
{
    protected $firestoreService;

    public function __construct()
    {
        $this->firestoreService = new FirestoreRestService();
    }

    /**
     * Get all calendar events for a user
     */
    public function getEvents($userId, $month = null)
    {
        try {
            // Query Firestore REST API to get all calendar events
            $projectId = config('firebase.project_id');
            $baseUrl = "https://firestore.googleapis.com/v1/projects/{$projectId}/databases/(default)/documents/calendar";
            
            $response = \Illuminate\Support\Facades\Http::get($baseUrl);
            
            if ($response->ok()) {
                $data = $response->json();
                $events = [];
                
                if (isset($data['documents']) && is_array($data['documents'])) {
                    foreach ($data['documents'] as $doc) {
                        $fields = $doc['fields'] ?? [];
                        $event = [];
                        
                        // Parse Firestore field values
                        foreach ($fields as $key => $field) {
                            if (isset($field['stringValue'])) {
                                $event[$key] = $field['stringValue'];
                            } elseif (isset($field['booleanValue'])) {
                                $event[$key] = $field['booleanValue'];
                            } elseif (isset($field['integerValue'])) {
                                $event[$key] = intval($field['integerValue']);
                            }
                        }
                        
                        if (!empty($event)) {
                            $events[] = $event;
                        }
                    }
                }
                
                // Filter by month if provided
                if ($month) {
                    $events = array_filter($events, function ($event) use ($month) {
                        return isset($event['date']) && strpos($event['date'], $month) === 0;
                    });
                }
                
                \Log::info('FirestoreCalendarService - getEvents', [
                    'user_id' => $userId,
                    'count' => count($events),
                    'month' => $month
                ]);
                
                return array_values($events);
            }
            
            \Log::warning('Firestore REST API returned non-ok status: ' . $response->status());
            return [];
        } catch (\Exception $e) {
            \Log::error('FirestoreCalendarService - getEvents error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Create new calendar event in Firestore
     */
    public function createEvent($userId, $eventData)
    {
        try {
            $event = [
                'id' => $eventData['id'] ?? 'event_' . uniqid(),
                'userId' => $userId,
                'title' => $eventData['title'] ?? 'Untitled Event',
                'description' => $eventData['description'] ?? '',
                'date' => $eventData['date'] ?? Carbon::now()->format('Y-m-d'),
                'time' => $eventData['time'] ?? '00:00',
                'type' => $eventData['type'] ?? 'assignment',
                'color' => $eventData['color'] ?? '#3b82f6',
                'status' => $eventData['status'] ?? 'pending',
                'created_at' => Carbon::now()->toIso8601String(),
                'updated_at' => Carbon::now()->toIso8601String(),
            ];

            \Log::info('Saving event to Firestore', [
                'user_id' => $userId,
                'event_id' => $event['id'],
                'title' => $event['title'],
            ]);

            // Save to Firestore via REST API
            $result = $this->firestoreService->createCalendarEvent($event['id'], $event);

            if ($result) {
                \Log::info('Event saved to Firestore successfully', ['event_id' => $event['id']]);
                return $event;
            } else {
                throw new \Exception('Failed to save event to Firestore');
            }
        } catch (\Exception $e) {
            \Log::error('FirestoreCalendarService - createEvent error', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Update existing calendar event
     */
    public function updateEvent($userId, $eventId, $updateData)
    {
        try {
            $event = [
                'id' => $eventId,
                'userId' => $userId,
                'title' => $updateData['title'] ?? '',
                'description' => $updateData['description'] ?? '',
                'date' => $updateData['date'] ?? '',
                'time' => $updateData['time'] ?? '00:00',
                'type' => $updateData['type'] ?? '',
                'color' => $updateData['color'] ?? '#3b82f6',
                'status' => $updateData['status'] ?? 'pending',
                'updated_at' => Carbon::now()->toIso8601String(),
            ];

            $result = $this->firestoreService->createCalendarEvent($eventId, $event);

            if ($result) {
                \Log::info('Event updated in Firestore', ['event_id' => $eventId]);
                return $event;
            } else {
                throw new \Exception('Failed to update event in Firestore');
            }
        } catch (\Exception $e) {
            \Log::error('FirestoreCalendarService - updateEvent error', [
                'event_id' => $eventId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Delete calendar event
     */
    public function deleteEvent($userId, $eventId)
    {
        try {
            \Log::info('Deleting event from Firestore', ['event_id' => $eventId]);

            // Query Firestore REST API to delete event
            $projectId = config('firebase.project_id');
            $deleteUrl = "https://firestore.googleapis.com/v1/projects/{$projectId}/databases/(default)/documents/calendar/{$eventId}";
            
            $response = \Illuminate\Support\Facades\Http::delete($deleteUrl);
            
            if ($response->ok()) {
                \Log::info('Event deleted successfully', ['event_id' => $eventId]);
                return true;
            }
            
            \Log::warning('Firestore delete returned status: ' . $response->status());
            throw new \Exception('Failed to delete event from Firestore');
        } catch (\Exception $e) {
            \Log::error('FirestoreCalendarService - deleteEvent error', [
                'event_id' => $eventId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Get events for specific month
     */
    public function getEventsByMonth($userId, $month)
    {
        return $this->getEvents($userId, $month);
    }

    /**
     * Get upcoming events (next 30 days)
     */
    public function getUpcomingEvents($userId)
    {
        try {
            $today = Carbon::now();
            $thirtyDaysLater = $today->copy()->addDays(30);

            $events = $this->getEvents($userId);
            
            return array_filter($events, function ($event) use ($today, $thirtyDaysLater) {
                $eventDate = Carbon::createFromFormat('Y-m-d', $event['date']);
                return $eventDate->between($today, $thirtyDaysLater);
            });
        } catch (\Exception $e) {
            \Log::error('FirestoreCalendarService - getUpcomingEvents error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Initialize dummy data for testing
     */
    public function initializeDummyData($userId)
    {
        try {
            $now = Carbon::now();
            
            $dummyEvents = [
                [
                    'id' => 'event_test_1',
                    'title' => 'Sample Assignment',
                    'description' => 'This is a sample assignment',
                    'date' => $now->format('Y-m-d'),
                    'time' => '23:59',
                    'type' => 'assignment',
                    'color' => '#3b82f6',
                ],
                [
                    'id' => 'event_test_2',
                    'title' => 'Class Meeting',
                    'description' => 'Regular class meeting',
                    'date' => $now->addDays(3)->format('Y-m-d'),
                    'time' => '10:00',
                    'type' => 'meeting',
                    'color' => '#10b981',
                ],
            ];

            foreach ($dummyEvents as $eventData) {
                $this->createEvent($userId, $eventData);
            }

            return [
                'success' => true,
                'message' => 'Dummy events created',
                'count' => count($dummyEvents),
            ];
        } catch (\Exception $e) {
            \Log::error('FirestoreCalendarService - initializeDummyData error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get ALL calendar events (for students to see events from all courses/dosen)
     */
    public function getAllEvents($month = null)
    {
        try {
            $projectId = config('firebase.project_id');
            $baseUrl = "https://firestore.googleapis.com/v1/projects/{$projectId}/databases/(default)/documents/calendar";
            
            $response = \Illuminate\Support\Facades\Http::get($baseUrl);
            
            if ($response->ok()) {
                $data = $response->json();
                $events = [];
                
                if (isset($data['documents']) && is_array($data['documents'])) {
                    foreach ($data['documents'] as $doc) {
                        $fields = $doc['fields'] ?? [];
                        $event = ['id' => basename($doc['name'])];
                        
                        foreach ($fields as $key => $field) {
                            if (isset($field['stringValue'])) {
                                $event[$key] = $field['stringValue'];
                            } elseif (isset($field['booleanValue'])) {
                                $event[$key] = $field['booleanValue'];
                            } elseif (isset($field['integerValue'])) {
                                $event[$key] = intval($field['integerValue']);
                            }
                        }
                        
                        if (!empty($event) && isset($event['date'])) {
                            $events[] = $event;
                        }
                    }
                }
                
                // Filter by month if provided
                if ($month) {
                    $events = array_filter($events, function ($event) use ($month) {
                        return strpos($event['date'] ?? '', $month) === 0;
                    });
                }
                
                return array_values($events);
            }
            
            return [];
        } catch (\Exception $e) {
            \Log::error('FirestoreCalendarService - getAllEvents error: ' . $e->getMessage());
            return [];
        }
    }
}

