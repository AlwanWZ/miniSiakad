<?php

namespace App\Http\Controllers\Api;

use App\Models\Schedule;
use App\Models\User;
use App\Models\Notification;
use App\Services\NotificationFcmService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

class ScheduleController extends Controller
{
    // Get all schedules for authenticated user
    public function index()
    {
        $schedules = auth()->user()->schedules()->get();
        return response()->json([
            'success' => true,
            'data' => $schedules,
            'count' => $schedules->count()
        ]);
    }

    // Get schedule by ID
    public function show($id)
    {
        $schedule = Schedule::find($id);
        
        if (!$schedule || $schedule->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $schedule
        ]);
    }

    // Create new schedule
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_name' => 'required|string',
            'course_code' => 'required|string',
            'lecturer' => 'required|string',
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s|after:start_time',
            'room' => 'required|string',
            'credits' => 'required|integer|min:1',
        ]);

        $schedule = auth()->user()->schedules()->create($validated);

        // Send notifications for new schedule
        try {
            $this->sendScheduleNotifications($schedule);
        } catch (\Exception $e) {
            Log::error('Schedule notification error: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Schedule created successfully',
            'data' => $schedule
        ], 201);
    }

    /**
     * Send notifications for new schedule to all students
     */
    private function sendScheduleNotifications($schedule)
    {
        $fcmService = app(NotificationFcmService::class);

        // Get all students
        $studentIds = User::where('role', 'mahasiswa')->pluck('id')->toArray();

        if (empty($studentIds)) {
            return;
        }

        // Create notification for each student and send to FCM
        foreach ($studentIds as $studentId) {
            $notification = Notification::create([
                'user_id' => $studentId,
                'type' => 'schedule',
                'title' => 'Jadwal Baru: ' . $schedule->course_name,
                'body' => $schedule->day . ' ' . $schedule->start_time . ' - ' . $schedule->end_time . ' di ' . $schedule->room,
                'related_type' => 'Schedule',
                'related_id' => $schedule->id,
            ]);

            // Send to FCM
            try {
                $fcmService->sendToFcmOnNotificationCreated($notification);
            } catch (\Exception $e) {
                Log::error('FCM notification failed: ' . $e->getMessage());
            }
        }
    }

    // Update schedule
    public function update(Request $request, $id)
    {
        $schedule = Schedule::find($id);
        
        if (!$schedule || $schedule->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule not found'
            ], 404);
        }

        $validated = $request->validate([
            'course_name' => 'sometimes|string',
            'course_code' => 'sometimes|string',
            'lecturer' => 'sometimes|string',
            'day' => 'sometimes|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'start_time' => 'sometimes|date_format:H:i:s',
            'end_time' => 'sometimes|date_format:H:i:s',
            'room' => 'sometimes|string',
            'credits' => 'sometimes|integer|min:1',
        ]);

        $schedule->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Schedule updated successfully',
            'data' => $schedule
        ]);
    }

    // Delete schedule
    public function destroy($id)
    {
        $schedule = Schedule::find($id);
        
        if (!$schedule || $schedule->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule not found'
            ], 404);
        }

        $schedule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Schedule deleted successfully'
        ]);
    }

    // Get schedules by day
    public function getByDay($day)
    {
        $schedules = auth()->user()->schedules()
            ->where('day', $day)
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'success' => true,
            'day' => $day,
            'data' => $schedules,
            'count' => $schedules->count()
        ]);
    }

    // Get today's schedule
    public function getToday()
    {
        $today = now()->format('l'); // Monday, Tuesday, etc
        $schedules = auth()->user()->schedules()
            ->where('day', $today)
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'success' => true,
            'day' => $today,
            'data' => $schedules,
            'count' => $schedules->count()
        ]);
    }
}
