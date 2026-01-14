<?php

namespace App\Http\Controllers\Admin;

use App\Models\NotificationSchedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NotificationScheduleController extends Controller
{
    public function index()
    {
        $schedules = NotificationSchedule::all();
        return view('admin.notification-schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('admin.notification-schedules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_type' => 'required|in:mahasiswa,dosen,admin',
            'class_type' => 'required|in:R,NR',
            'notification_time' => 'required|date_format:H:i',
            'message_template' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;

        NotificationSchedule::create($validated);

        return back()->with('success', 'Jadwal notifikasi berhasil dibuat');
    }

    public function edit($id)
    {
        $schedule = NotificationSchedule::findOrFail($id);
        return view('admin.notification-schedules.edit', compact('schedule'));
    }

    public function update(Request $request, $id)
    {
        $schedule = NotificationSchedule::findOrFail($id);

        $validated = $request->validate([
            'role_type' => 'required|in:mahasiswa,dosen,admin',
            'class_type' => 'required|in:R,NR',
            'notification_time' => 'required|date_format:H:i',
            'message_template' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? false;

        $schedule->update($validated);

        return back()->with('success', 'Jadwal notifikasi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $schedule = NotificationSchedule::findOrFail($id);
        $schedule->delete();

        return back()->with('success', 'Jadwal notifikasi berhasil dihapus');
    }
}
