<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Database;
use Carbon\Carbon;

class FirebaseCalendarService
{
    protected $database;
    protected $calendarRef;

    public function __construct()
    {
        try {
            $credentialsPath = storage_path('app/firebase-credentials.json');
            
            if (!file_exists($credentialsPath)) {
                throw new \Exception("Firebase credentials file not found at: {$credentialsPath}");
            }

            $factory = new Factory();
            $this->database = $factory
                ->withServiceAccount($credentialsPath)
                ->createDatabase();

            $this->calendarRef = $this->database->getReference('calendar');
            
            \Log::info('FirebaseCalendarService initialized successfully');
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService initialization error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get all calendar events for a user
     * 
     * @param string $userId - User ID (NIM or NIDN)
     * @param string $month - Optional: filter by month (YYYY-MM)
     * @return array
     */
    public function getEvents($userId, $month = null)
    {
        try {
            $userCalendarRef = $this->calendarRef->getChild($userId);
            $snapshot = $userCalendarRef->getSnapshot();

            if (!$snapshot->exists()) {
                return [];
            }

            $events = $snapshot->getValue() ?? [];
            
            if (!is_array($events)) {
                return [];
            }

            // Filter by month if provided
            if ($month) {
                $events = array_filter($events, function ($event) use ($month) {
                    return strpos($event['date'], $month) === 0;
                });
            }

            return array_values($events); // Re-index array
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - getEvents error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get events for a specific month
     * 
     * @param string $userId
     * @param string $yearMonth - Format: YYYY-MM
     * @return array
     */
    public function getEventsByMonth($userId, $yearMonth)
    {
        return $this->getEvents($userId, $yearMonth);
    }

    /**
     * Create new calendar event
     * 
     * @param string $userId
     * @param array $eventData - ['date', 'title', 'description', 'time', 'location', 'type', 'status']
     * @return array - Event data with ID
     */
    public function createEvent($userId, $eventData)
    {
        try {
            if (!$userId) {
                throw new \Exception('User ID is required');
            }

            $userCalendarRef = $this->calendarRef->getChild($userId);
            
            $event = [
                'id' => uniqid('event_', true),
                'title' => $eventData['title'] ?? 'Untitled Event',
                'description' => $eventData['description'] ?? '',
                'date' => $eventData['date'] ?? Carbon::now()->format('Y-m-d'),
                'time' => $eventData['time'] ?? '00:00',
                'location' => $eventData['location'] ?? '',
                'type' => $eventData['type'] ?? 'assignment',
                'status' => $eventData['status'] ?? 'pending',
                'color' => $eventData['color'] ?? '#3b82f6',
                'created_at' => Carbon::now()->toIso8601String(),
                'updated_at' => Carbon::now()->toIso8601String(),
            ];

            $eventKey = $event['id'];
            
            \Log::info('Saving event to Firebase', [
                'user_id' => $userId,
                'event_id' => $eventKey,
                'title' => $event['title'],
                'date' => $event['date'],
            ]);

            $userCalendarRef->getChild($eventKey)->set($event);

            \Log::info('Event saved successfully to Firebase', ['event_id' => $eventKey]);

            return $event;
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - createEvent error', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Update existing calendar event
     * 
     * @param string $userId
     * @param string $eventId
     * @param array $updateData
     * @return array - Updated event data
     */
    public function updateEvent($userId, $eventId, $updateData)
    {
        try {
            $eventRef = $this->calendarRef->getChild($userId)->getChild($eventId);
            $snapshot = $eventRef->getSnapshot();

            if (!$snapshot->exists()) {
                throw new \Exception('Event not found');
            }

            $event = $snapshot->getValue();

            // Update allowed fields
            $allowedFields = ['title', 'description', 'date', 'time', 'location', 'type', 'status', 'color'];
            foreach ($allowedFields as $field) {
                if (isset($updateData[$field])) {
                    $event[$field] = $updateData[$field];
                }
            }

            $event['updated_at'] = Carbon::now()->toIso8601String();

            $eventRef->set($event);

            return $event;
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - updateEvent error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete calendar event
     * 
     * @param string $userId
     * @param string $eventId
     * @return bool
     */
    public function deleteEvent($userId, $eventId)
    {
        try {
            $eventRef = $this->calendarRef->getChild($userId)->getChild($eventId);
            $eventRef->remove();
            return true;
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - deleteEvent error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get single event details
     * 
     * @param string $userId
     * @param string $eventId
     * @return array|null
     */
    public function getEvent($userId, $eventId)
    {
        try {
            $eventRef = $this->calendarRef->getChild($userId)->getChild($eventId);
            $snapshot = $eventRef->getSnapshot();

            if (!$snapshot->exists()) {
                return null;
            }

            return $snapshot->getValue();
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - getEvent error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get upcoming events (next 30 days)
     * 
     * @param string $userId
     * @param int $days - Number of days to look ahead (default: 30)
     * @return array
     */
    public function getUpcomingEvents($userId, $days = 30)
    {
        try {
            $events = $this->getEvents($userId);
            
            $now = Carbon::now();
            $future = Carbon::now()->addDays($days);

            $upcomingEvents = array_filter($events, function ($event) use ($now, $future) {
                $eventDate = Carbon::createFromFormat('Y-m-d', $event['date']);
                return $eventDate >= $now && $eventDate <= $future;
            });

            // Sort by date
            usort($upcomingEvents, function ($a, $b) {
                return strcmp($a['date'], $b['date']);
            });

            return array_values($upcomingEvents);
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - getUpcomingEvents error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get events by type
     * 
     * @param string $userId
     * @param string $type - assignment, exam, meeting, deadline, etc
     * @return array
     */
    public function getEventsByType($userId, $type)
    {
        try {
            $events = $this->getEvents($userId);
            
            $filteredEvents = array_filter($events, function ($event) use ($type) {
                return $event['type'] === $type;
            });

            return array_values($filteredEvents);
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - getEventsByType error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get events by status
     * 
     * @param string $userId
     * @param string $status - pending, completed, cancelled
     * @return array
     */
    public function getEventsByStatus($userId, $status)
    {
        try {
            $events = $this->getEvents($userId);
            
            $filteredEvents = array_filter($events, function ($event) use ($status) {
                return $event['status'] === $status;
            });

            return array_values($filteredEvents);
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - getEventsByStatus error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Bulk create events (for seeding demo data)
     * 
     * @param string $userId
     * @param array $eventsData
     * @return array - All created events
     */
    public function bulkCreateEvents($userId, $eventsData)
    {
        $createdEvents = [];
        
        foreach ($eventsData as $eventData) {
            try {
                $event = $this->createEvent($userId, $eventData);
                $createdEvents[] = $event;
            } catch (\Exception $e) {
                \Log::warning('FirebaseCalendarService - bulkCreateEvents error for event: ' . $e->getMessage());
                continue;
            }
        }

        return $createdEvents;
    }

    /**
     * Clear all events for user (use with caution)
     * 
     * @param string $userId
     * @return bool
     */
    public function clearAllEvents($userId)
    {
        try {
            $userCalendarRef = $this->calendarRef->getChild($userId);
            $userCalendarRef->remove();
            return true;
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - clearAllEvents error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get statistics for calendar
     * 
     * @param string $userId
     * @return array
     */
    public function getStatistics($userId)
    {
        try {
            $events = $this->getEvents($userId);
            
            $stats = [
                'total_events' => count($events),
                'pending' => count(array_filter($events, fn($e) => $e['status'] === 'pending')),
                'completed' => count(array_filter($events, fn($e) => $e['status'] === 'completed')),
                'cancelled' => count(array_filter($events, fn($e) => $e['status'] === 'cancelled')),
                'assignments' => count(array_filter($events, fn($e) => $e['type'] === 'assignment')),
                'exams' => count(array_filter($events, fn($e) => $e['type'] === 'exam')),
                'meetings' => count(array_filter($events, fn($e) => $e['type'] === 'meeting')),
                'deadlines' => count(array_filter($events, fn($e) => $e['type'] === 'deadline')),
            ];

            return $stats;
        } catch (\Exception $e) {
            \Log::error('FirebaseCalendarService - getStatistics error: ' . $e->getMessage());
            return [];
        }
    }
}
