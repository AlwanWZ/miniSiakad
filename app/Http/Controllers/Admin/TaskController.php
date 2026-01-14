<?php

namespace App\Http\Controllers\Admin;

use App\Models\Task;
use App\Models\User;
use App\Models\Notification;
use App\Services\NotificationFcmService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('dosen')->latest()->paginate(15);
        return view('admin.tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('admin.tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|datetime',
            'file' => 'nullable|file|max:10240',
            'send_notification' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_url'] = $request->file('file')->store('tasks', 'public');
        }

        $validated['dosen_id'] = auth()->id();
        $task = Task::create($validated);

        // Send notifications if enabled
        if ($request->send_notification) {
            try {
                $this->sendTaskNotifications($task);
            } catch (\Exception $e) {
                \Log::error('Task notification error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Tugas berhasil dibuat');
    }

    /**
     * Send notifications for new task to all students
     */
    private function sendTaskNotifications($task)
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
                'type' => 'task',
                'title' => 'Tugas Baru: ' . $task->title,
                'body' => 'Ada tugas baru dengan deadline ' . $task->due_date->format('d-m-Y H:i'),
                'related_type' => 'Task',
                'related_id' => $task->id,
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
        $task = Task::findOrFail($id);
        $this->authorize('update', $task);
        return view('admin.tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|datetime',
            'file' => 'nullable|file|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_url'] = $request->file('file')->store('tasks', 'public');
        }

        $task->update($validated);

        return back()->with('success', 'Tugas berhasil diperbarui');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $this->authorize('delete', $task);
        $task->delete();

        return back()->with('success', 'Tugas berhasil dihapus');
    }
}
