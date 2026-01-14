<?php

namespace App\Http\Controllers\Admin;

use App\Models\Schedule;
use App\Models\User;
use App\Models\Notification;
use App\Services\NotificationFcmService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('dosen')->latest()->paginate(15);
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('admin.schedules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
            'course_code' => 'required|string|max:50',
            'day_of_week' => 'required|in:0,1,2,3,4,5,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'required|string|max:100',
            'class_type' => 'required|in:R,NR',
            'semester' => 'required|integer|min:1|max:8',
        ]);

        $validated['dosen_id'] = auth()->id();
        $validated['year'] = date('Y');

        $schedule = Schedule::create($validated);

        // Send notifications for new schedule
        try {
            $this->sendScheduleNotifications($schedule);
        } catch (\Exception $e) {
            \Log::error('Schedule notification error: ' . $e->getMessage());
        }

        return back()->with('success', 'Jadwal kelas berhasil dibuat');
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

        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $dayName = $dayNames[$schedule->day_of_week];

        // Create notification for each student and send to FCM
        foreach ($studentIds as $studentId) {
            $notification = Notification::create([
                'user_id' => $studentId,
                'type' => 'schedule',
                'title' => 'Jadwal Baru: ' . $schedule->course_name,
                'body' => $dayName . ' ' . $schedule->start_time . '-' . $schedule->end_time . ' di ' . $schedule->room,
                'related_type' => 'Schedule',
                'related_id' => $schedule->id,
            ]);

            // Send to FCM
            try {
                $fcmService->sendToFcmOnNotificationCreated($notification);
            } catch (\Exception $e) {
                \Log::error('FCM notification failed: ' . $e->getMessage());
            }
        }
    }

    public function edit($id)
    {
        $schedule = Schedule::findOrFail($id);
        $this->authorize('update', $schedule);
        return view('admin.schedules.edit', compact('schedule'));
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        $this->authorize('update', $schedule);

        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
            'course_code' => 'required|string|max:50',
            'day_of_week' => 'required|in:0,1,2,3,4,5,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'required|string|max:100',
            'class_type' => 'required|in:R,NR',
            'semester' => 'required|integer|min:1|max:8',
        ]);

        $schedule->update($validated);

        return back()->with('success', 'Jadwal kelas berhasil diperbarui');
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $this->authorize('delete', $schedule);
        $schedule->delete();

        return back()->with('success', 'Jadwal kelas berhasil dihapus');
    }
}
