<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FirebaseCalendarService;
use Illuminate\Http\Request;

class DiagnosticController extends Controller
{
    /**
     * Test Firebase Connection and Calendar Service
     * GET /api/diagnostic/firebase
     */
    public function testFirebase(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user || $user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin only',
                ], 403);
            }

            $diagnostics = [
                'timestamp' => now()->toIso8601String(),
                'user' => [
                    'id' => $user->id,
                    'nim' => $user->nim,
                    'nidn' => $user->nidn,
                    'role' => $user->role,
                ],
            ];

            // Test credentials file
            $credentialsPath = storage_path('app/firebase-credentials.json');
            $diagnostics['credentials'] = [
                'path' => $credentialsPath,
                'exists' => file_exists($credentialsPath),
                'readable' => is_readable($credentialsPath),
                'size' => file_exists($credentialsPath) ? filesize($credentialsPath) : 0,
            ];

            // Test Firebase Service
            try {
                $calendarService = new FirebaseCalendarService();
                $diagnostics['firebase_service'] = [
                    'initialized' => true,
                    'status' => 'OK',
                ];

                // Try to get events
                $userId = $user->nim ?? $user->nidn;
                $events = $calendarService->getEvents($userId);
                $diagnostics['calendar_events'] = [
                    'user_id' => $userId,
                    'count' => count($events),
                    'events' => $events,
                ];

            } catch (\Exception $e) {
                $diagnostics['firebase_service'] = [
                    'initialized' => false,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $diagnostics,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }

    /**
     * Test Calendar Event Creation
     * POST /api/diagnostic/create-test-event
     */
    public function createTestEvent(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user || $user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin only',
                ], 403);
            }

            $calendarService = new FirebaseCalendarService();
            $userId = $user->nim ?? $user->nidn;

            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User has no NIM or NIDN',
                ], 400);
            }

            $testEvent = [
                'title' => 'Test Event - ' . now()->format('Y-m-d H:i:s'),
                'date' => now()->format('Y-m-d'),
                'time' => now()->format('H:i'),
                'location' => 'Test Location',
                'description' => 'This is a test event to verify Firebase connection',
                'type' => 'assignment',
                'color' => '#3b82f6',
            ];

            $event = $calendarService->createEvent($userId, $testEvent);

            // Verify it was saved by reading it back
            $savedEvent = $calendarService->getEvent($userId, $event['id']);

            return response()->json([
                'success' => true,
                'message' => 'Test event created successfully',
                'data' => [
                    'user_id' => $userId,
                    'created_event' => $event,
                    'verified_event' => $savedEvent,
                    'verification_success' => $savedEvent !== null,
                ],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create test event: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }

    /**
     * Cleanup test events
     * POST /api/diagnostic/cleanup
     */
    public function cleanup(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user || $user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin only',
                ], 403);
            }

            $calendarService = new FirebaseCalendarService();
            $userId = $user->nim ?? $user->nidn;

            $events = $calendarService->getEvents($userId);
            $testEvents = array_filter($events, function ($event) {
                return strpos($event['title'], 'Test Event') !== false;
            });

            $deletedCount = 0;
            foreach ($testEvents as $event) {
                try {
                    $calendarService->deleteEvent($userId, $event['id']);
                    $deletedCount++;
                } catch (\Exception $e) {
                    \Log::warning('Failed to delete test event', ['event_id' => $event['id']]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Cleaned up {$deletedCount} test events",
                'data' => [
                    'deleted_count' => $deletedCount,
                    'remaining_events' => count($events) - $deletedCount,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cleanup failed: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }
}
