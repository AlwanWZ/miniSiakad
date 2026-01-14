<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\NotificationSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * @method void middleware(string $middleware, array $options = [])
 */
class CalendarController extends Controller
{
    public function __construct()
    {
    }

    /**
     * Get calendar events for a specific month
     */
    public function getMonthEvents(Request $request)
    {
        $month = $request->query('month', now()->format('Y-m'));
        $user = auth()->user();

        try {
            $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();

            $events = [];

            // Get notifications for the month
            $notifications = Notification::where('user_id', $user->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();

            foreach ($notifications as $notification) {
                $date = $notification->created_at->format('Y-m-d');
                if (!isset($events[$date])) {
                    $events[$date] = [];
                }
                $events[$date][] = [
                    'type' => 'notification',
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'notif_type' => $notification->type,
                    'time' => $notification->created_at->format('H:i'),
                    'is_read' => $notification->read,
                    'id' => $notification->id,
                    'color' => $this->getColorByType($notification->type),
                ];
            }

            // Get scheduled notifications for the month
            $schedules = NotificationSchedule::where('is_active', true)
                ->where(function ($query) use ($user) {
                    $query->whereNull('user_id')
                        ->orWhere('user_id', $user->id);
                })
                ->get();

            foreach ($schedules as $schedule) {
                $dates = $this->getScheduleDatesForMonth($schedule, $startDate, $endDate);
                foreach ($dates as $date) {
                    if (!isset($events[$date])) {
                        $events[$date] = [];
                    }
                    $events[$date][] = [
                        'type' => 'scheduled_notification',
                        'title' => $schedule->title,
                        'message' => $schedule->message,
                        'notif_type' => $schedule->type,
                        'time' => $schedule->send_time ? $schedule->send_time->format('H:i') : '09:00',
                        'frequency' => $schedule->frequency,
                        'id' => $schedule->id,
                        'color' => $this->getColorByType($schedule->type),
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => $events,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching calendar events: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get events for a specific date
     */
    public function getDateEvents(Request $request, $date)
    {
        $user = auth()->user();

        try {
            $carbon = Carbon::createFromFormat('Y-m-d', $date);
            $startOfDay = $carbon->startOfDay();
            $endOfDay = $carbon->endOfDay();

            $events = [];

            // Get notifications for this date
            $notifications = Notification::where('user_id', $user->id)
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->latest()
                ->get();

            foreach ($notifications as $notification) {
                $events[] = [
                    'type' => 'notification',
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'notif_type' => $notification->type,
                    'time' => $notification->created_at->format('H:i'),
                    'is_read' => $notification->read,
                    'id' => $notification->id,
                    'color' => $this->getColorByType($notification->type),
                    'created_at' => $notification->created_at->toIso8601String(),
                ];
            }

            // Get scheduled notifications for this date
            $schedules = NotificationSchedule::where('is_active', true)
                ->where(function ($query) use ($user) {
                    $query->whereNull('user_id')
                        ->orWhere('user_id', $user->id);
                })
                ->get();

            foreach ($schedules as $schedule) {
                if ($this->shouldScheduleSendOnDate($schedule, $carbon)) {
                    $events[] = [
                        'type' => 'scheduled_notification',
                        'title' => $schedule->title,
                        'message' => $schedule->message,
                        'notif_type' => $schedule->type,
                        'time' => $schedule->send_time ? $schedule->send_time->format('H:i') : '09:00',
                        'frequency' => $schedule->frequency,
                        'id' => $schedule->id,
                        'color' => $this->getColorByType($schedule->type),
                    ];
                }
            }

            // Sort by time
            usort($events, function ($a, $b) {
                return strcmp($a['time'], $b['time']);
            });

            return response()->json([
                'success' => true,
                'date' => $date,
                'data' => $events,
                'count' => count($events),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching date events: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get event details
     */
    public function getEventDetails(Request $request, $type, $id)
    {
        $user = auth()->user();

        try {
            if ($type === 'notification') {
                $event = Notification::where('user_id', $user->id)
                    ->findOrFail($id);

                return response()->json([
                    'success' => true,
                    'type' => 'notification',
                    'data' => [
                        'id' => $event->id,
                        'title' => $event->title,
                        'message' => $event->message,
                        'event_type' => $event->type,
                        'is_read' => $event->read,
                        'created_at' => $event->created_at->toIso8601String(),
                        'read_at' => $event->read_at?->toIso8601String(),
                        'color' => $this->getColorByType($event->type),
                    ],
                ]);
            } elseif ($type === 'scheduled_notification') {
                $event = NotificationSchedule::findOrFail($id);

                // Check authorization
                if ($event->user_id && $event->user_id !== $user->id) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
                }

                return response()->json([
                    'success' => true,
                    'type' => 'scheduled_notification',
                    'data' => [
                        'id' => $event->id,
                        'title' => $event->title,
                        'message' => $event->message,
                        'event_type' => $event->type,
                        'frequency' => $event->frequency,
                        'send_time' => $event->send_time?->format('H:i'),
                        'send_date' => $event->send_date?->format('Y-m-d'),
                        'days' => $event->days,
                        'is_active' => $event->is_active,
                        'last_sent_at' => $event->last_sent_at?->toIso8601String(),
                        'color' => $this->getColorByType($event->type),
                    ],
                ]);
            } else {
                return response()->json(['success' => false, 'message' => 'Invalid event type'], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching event details: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get color by notification type
     */
    private function getColorByType($type)
    {
        $colors = [
            'task' => '#f59e0b',          // Amber
            'schedule' => '#8b5cf6',      // Purple
            'message' => '#3b82f6',       // Blue
            'announcement' => '#10b981',  // Green
            'system' => '#64748b',        // Gray
        ];

        return $colors[$type] ?? '#64748b';
    }

    /**
     * Get schedule dates for month
     */
    private function getScheduleDatesForMonth($schedule, $startDate, $endDate)
    {
        $dates = [];

        if ($schedule->frequency === 'once' && $schedule->send_date) {
            if ($schedule->send_date->between($startDate, $endDate)) {
                $dates[] = $schedule->send_date->format('Y-m-d');
            }
        } elseif ($schedule->frequency === 'daily') {
            $current = $startDate->copy();
            while ($current <= $endDate) {
                $dates[] = $current->format('Y-m-d');
                $current->addDay();
            }
        } elseif ($schedule->frequency === 'weekly' && $schedule->days) {
            $current = $startDate->copy();
            $dayMap = [
                'Monday' => 1,
                'Tuesday' => 2,
                'Wednesday' => 3,
                'Thursday' => 4,
                'Friday' => 5,
                'Saturday' => 6,
                'Sunday' => 0,
            ];

            while ($current <= $endDate) {
                $dayOfWeek = $current->dayOfWeek;
                foreach ($schedule->days as $day) {
                    if ($dayMap[$day] == $dayOfWeek) {
                        $dates[] = $current->format('Y-m-d');
                        break;
                    }
                }
                $current->addDay();
            }
        }

        return $dates;
    }

    /**
     * Check if schedule should send on specific date
     */
    private function shouldScheduleSendOnDate($schedule, $date)
    {
        if (!$schedule->is_active) {
            return false;
        }

        if ($schedule->frequency === 'once' && $schedule->send_date) {
            return $schedule->send_date->isSameDay($date);
        } elseif ($schedule->frequency === 'daily') {
            return true;
        } elseif ($schedule->frequency === 'weekly' && $schedule->days) {
            $dayMap = [
                'Monday' => 1,
                'Tuesday' => 2,
                'Wednesday' => 3,
                'Thursday' => 4,
                'Friday' => 5,
                'Saturday' => 6,
                'Sunday' => 0,
            ];

            foreach ($schedule->days as $day) {
                if ($dayMap[$day] == $date->dayOfWeek) {
                    return true;
                }
            }
        }

        return false;
    }
}
