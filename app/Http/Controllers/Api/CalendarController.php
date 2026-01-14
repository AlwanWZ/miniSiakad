<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FirestoreCalendarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CalendarController extends Controller
{
    protected $calendarService;

    public function __construct(FirestoreCalendarService $calendarService)
    {
        $this->calendarService = $calendarService;
    }

    /**
     * Get all calendar events for authenticated user + all dosen events
     * GET /api/calendar
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            $userId = $user ? ($user->nim ?? $user->nidn) : 'G6401231001';
            $month = $request->query('month'); // Optional: YYYY-MM
            
            // Include all parameter to get all events (not just user's own)
            $includeAll = $request->query('all', false) === 'true' || $request->query('all') === '1';

            \Log::info('Loading calendar events', [
                'user_id' => $userId, 
                'month' => $month,
                'include_all' => $includeAll
            ]);

            if ($includeAll) {
                // Get all events from all users (for students to see dosen's events)
                $events = $month 
                    ? $this->calendarService->getAllEvents($month)
                    : $this->calendarService->getAllEvents();
            } else {
                // Get only user's own events
                $events = $month 
                    ? $this->calendarService->getEventsByMonth($userId, $month)
                    : $this->calendarService->getEvents($userId);
            }

            return response()->json([
                'success' => true,
                'message' => 'Events retrieved successfully',
                'data' => $events,
                'count' => count($events),
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Calendar index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve events: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create new calendar event
     * POST /api/calendar/events
     */
    public function store(Request $request)
    {
        try {
            \Log::info('API Calendar store request', [
                'method' => $request->getMethod(),
                'path' => $request->path(),
                'body' => $request->all()
            ]);

            $validator = Validator::make($request->all(), [
                'id' => 'nullable|string',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'date' => 'required|date_format:Y-m-d',
                'time' => 'nullable|date_format:H:i',
                'type' => 'nullable|string',
                'color' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
            ]);

            if ($validator->fails()) {
                \Log::warning('Calendar validation failed', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $user = $request->user();
            
            // For dashboard testing, use default user ID if not authenticated
            $userId = $user ? ($user->nim ?? $user->nidn) : 'guest_' . auth()->id();
            
            if (!$userId || $userId === 'guest_') {
                // Use a test user ID for development
                $userId = 'G6401231001';
                \Log::warning('Using default user ID for event', ['user_id' => $userId]);
            }

            \Log::info('Creating calendar event', [
                'user_id' => $userId,
                'title' => $request->title,
                'date' => $request->date,
            ]);

            $event = $this->calendarService->createEvent($userId, [
                'id' => $request->id,
                'title' => $request->title,
                'description' => $request->description,
                'date' => $request->date,
                'time' => $request->time,
                'type' => $request->type,
                'color' => $request->color ?? '#3b82f6',
            ]);

            \Log::info('Calendar event created successfully', ['event_id' => $event['id']]);

            return response()->json([
                'success' => true,
                'message' => 'Event created successfully',
                'data' => $event,
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Failed to create calendar event', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create event: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single event details
     * GET /api/calendar/{eventId}
     */
    public function show(Request $request, $eventId)
    {
        try {
            $user = $request->user();
            $userId = $user->nim ?? $user->nidn;

            $event = $this->calendarService->getEvent($userId, $eventId);

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Event retrieved successfully',
                'data' => $event,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve event: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update calendar event
     * PUT /api/calendar/{eventId}
     */
    public function update(Request $request, $eventId)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'date' => 'sometimes|date_format:Y-m-d',
                'time' => 'sometimes|date_format:H:i',
                'location' => 'nullable|string|max:255',
                'type' => 'sometimes|in:assignment,exam,meeting,deadline,other',
                'status' => 'sometimes|in:pending,completed,cancelled',
                'color' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $user = $request->user();
            $userId = $user->nim ?? $user->nidn;

            $event = $this->calendarService->updateEvent($userId, $eventId, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Event updated successfully',
                'data' => $event,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update event: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete calendar event
     * DELETE /api/calendar/{eventId}
     */
    public function destroy(Request $request, $eventId)
    {
        try {
            $user = $request->user();
            $userId = $user->nim ?? $user->nidn;

            $this->calendarService->deleteEvent($userId, $eventId);

            return response()->json([
                'success' => true,
                'message' => 'Event deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete event: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get upcoming events (next 30 days)
     * GET /api/calendar/upcoming
     */
    public function upcoming(Request $request)
    {
        try {
            $user = $request->user();
            $userId = $user->nim ?? $user->nidn;
            $days = $request->query('days', 30);

            $events = $this->calendarService->getUpcomingEvents($userId, (int)$days);

            return response()->json([
                'success' => true,
                'message' => 'Upcoming events retrieved successfully',
                'data' => $events,
                'count' => count($events),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve upcoming events: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get events by type
     * GET /api/calendar/type/{type}
     */
    public function getByType(Request $request, $type)
    {
        try {
            $validator = Validator::make(['type' => $type], [
                'type' => 'required|in:assignment,exam,meeting,deadline,other',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid event type',
                ], 422);
            }

            $user = $request->user();
            $userId = $user->nim ?? $user->nidn;

            $events = $this->calendarService->getEventsByType($userId, $type);

            return response()->json([
                'success' => true,
                'message' => 'Events retrieved successfully',
                'data' => $events,
                'count' => count($events),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve events: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get events by status
     * GET /api/calendar/status/{status}
     */
    public function getByStatus(Request $request, $status)
    {
        try {
            $validator = Validator::make(['status' => $status], [
                'status' => 'required|in:pending,completed,cancelled',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid status',
                ], 422);
            }

            $user = $request->user();
            $userId = $user->nim ?? $user->nidn;

            $events = $this->calendarService->getEventsByStatus($userId, $status);

            return response()->json([
                'success' => true,
                'message' => 'Events retrieved successfully',
                'data' => $events,
                'count' => count($events),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve events: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get calendar statistics
     * GET /api/calendar/statistics
     */
    public function statistics(Request $request)
    {
        try {
            $user = $request->user();
            $userId = $user->nim ?? $user->nidn;

            $stats = $this->calendarService->getStatistics($userId);

            return response()->json([
                'success' => true,
                'message' => 'Statistics retrieved successfully',
                'data' => $stats,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve statistics: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Initialize dummy calendar data
     * POST /api/calendar/initialize-dummy
     * (Admin only)
     */
    public function initializeDummyData(Request $request)
    {
        try {
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized - Admin only',
                ], 403);
            }

            $user = $request->user();
            $userId = $user->nim ?? $user->nidn;

            $dummyEvents = [
                [
                    'title' => 'Algorithms & Data Structures Lecture',
                    'description' => 'Weekly lecture on algorithms',
                    'date' => date('Y-m-d'),
                    'time' => '10:00',
                    'location' => 'Ruang 302',
                    'type' => 'meeting',
                    'status' => 'completed',
                    'color' => '#3b82f6',
                ],
                [
                    'title' => 'Mobile App Assignment Deadline',
                    'description' => 'Submit mobile app project',
                    'date' => date('Y-m-d', strtotime('+3 days')),
                    'time' => '23:59',
                    'location' => 'Online Submission',
                    'type' => 'deadline',
                    'status' => 'pending',
                    'color' => '#ef4444',
                ],
                [
                    'title' => 'Midterm Exam - OOP',
                    'description' => 'Object-Oriented Programming Midterm',
                    'date' => date('Y-m-d', strtotime('+7 days')),
                    'time' => '09:00',
                    'location' => 'Aula Utama',
                    'type' => 'exam',
                    'status' => 'pending',
                    'color' => '#ec4899',
                ],
                [
                    'title' => 'Database Design Assignment',
                    'description' => 'Design a relational database schema',
                    'date' => date('Y-m-d', strtotime('+5 days')),
                    'time' => '00:00',
                    'location' => 'Online',
                    'type' => 'assignment',
                    'status' => 'pending',
                    'color' => '#f59e0b',
                ],
                [
                    'title' => 'Mentor Session - Web Development',
                    'description' => 'Discussion on Laravel best practices',
                    'date' => date('Y-m-d', strtotime('+2 days')),
                    'time' => '15:30',
                    'location' => 'Ruang Konsultasi',
                    'type' => 'meeting',
                    'status' => 'pending',
                    'color' => '#10b981',
                ],
            ];

            $events = $this->calendarService->bulkCreateEvents($userId, $dummyEvents);

            return response()->json([
                'success' => true,
                'message' => 'Dummy calendar data created successfully',
                'data' => $events,
                'count' => count($events),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create dummy data: ' . $e->getMessage(),
            ], 500);
        }
    }
}
