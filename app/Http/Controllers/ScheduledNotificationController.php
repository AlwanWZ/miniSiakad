<?php

namespace App\Http\Controllers;

use App\Models\NotificationSchedule;
use App\Services\NotificationService;
use Illuminate\Http\Request;

/**
 * @method void middleware(string $middleware, array $options = [])
 */
class ScheduledNotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Show form to create scheduled notification
     */
    public function create()
    {
        return view('notifications.schedule-create');
    }

    /**
     * Store a scheduled notification
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:task,schedule,message,announcement,system',
            'frequency' => 'required|in:daily,weekly,once,custom',
            'send_time' => 'required|date_format:H:i',
            'days' => 'required_if:frequency,weekly|array',
            'send_date' => 'required_if:frequency,once,custom|date',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // If no specific user, create for all users
        if (!$validated['user_id']) {
            // Create for all students/users
            $userIds = \App\Models\User::where('role', 'mahasiswa')->pluck('id');
            foreach ($userIds as $userId) {
                NotificationSchedule::create(array_merge($validated, ['user_id' => $userId]));
            }
        } else {
            NotificationSchedule::create($validated);
        }

        return redirect()->back()->with('success', 'Scheduled notification created');
    }

    /**
     * Show list of scheduled notifications
     */
    public function index()
    {
        $schedules = NotificationSchedule::latest()->paginate(10);
        return view('notifications.schedule-list', compact('schedules'));
    }

    /**
     * Show scheduled notification details
     */
    public function show(NotificationSchedule $scheduledNotification)
    {
        return view('notifications.schedule-show', compact('scheduledNotification'));
    }

    /**
     * Edit scheduled notification
     */
    public function edit(NotificationSchedule $scheduledNotification)
    {
        return view('notifications.schedule-edit', compact('scheduledNotification'));
    }

    /**
     * Update scheduled notification
     */
    public function update(Request $request, NotificationSchedule $scheduledNotification)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:task,schedule,message,announcement,system',
            'frequency' => 'required|in:daily,weekly,once,custom',
            'send_time' => 'required|date_format:H:i',
            'days' => 'required_if:frequency,weekly|array',
            'send_date' => 'required_if:frequency,once,custom|date',
            'is_active' => 'boolean',
        ]);

        $scheduledNotification->update($validated);

        return redirect()->back()->with('success', 'Scheduled notification updated');
    }

    /**
     * Delete scheduled notification
     */
    public function destroy(NotificationSchedule $scheduledNotification)
    {
        $scheduledNotification->delete();
        return redirect()->back()->with('success', 'Scheduled notification deleted');
    }

    /**
     * Toggle active status via API
     */
    public function toggleStatus(NotificationSchedule $scheduledNotification)
    {
        $scheduledNotification->update(['is_active' => !$scheduledNotification->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated',
            'is_active' => $scheduledNotification->is_active,
        ]);
    }

    /**
     * Send scheduled notification immediately
     */
    public function sendNow(NotificationSchedule $scheduledNotification)
    {
        if ($scheduledNotification->user_id) {
            $user = \App\Models\User::find($scheduledNotification->user_id);
            if ($user) {
                $this->notificationService->sendNotification($user, [
                    'title' => $scheduledNotification->title,
                    'message' => $scheduledNotification->message,
                    'type' => $scheduledNotification->type,
                    'related_type' => $scheduledNotification->related_type,
                    'extra_data' => $scheduledNotification->data,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Notification sent');
    }
}
