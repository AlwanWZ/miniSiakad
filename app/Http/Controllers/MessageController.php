<?php

namespace App\Http\Controllers;

use App\Models\DosenMessage;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    /**
     * Display a listing of messages for the authenticated mahasiswa.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get notifications of type message_new
        $notifications = Notification::where('user_id', $user->id)
            ->where('related_type', 'DosenMessage')
            ->with(['relatedMessage' => function ($query) {
                $query->with('dosen');
            }])
            ->orderByDesc('created_at')
            ->paginate(15);

        // Get messages
        $messages = collect();
        $totalMessages = 0;
        $unreadMessages = 0;

        foreach ($notifications as $notification) {
            $message = DosenMessage::find($notification->related_id);
            if ($message) {
                $messages->push($message);
                $totalMessages++;
                if (!$notification->read) {
                    $unreadMessages++;
                }
            }
        }

        return view('messages.index', [
            'messages' => $messages,
            'totalMessages' => $totalMessages,
            'unreadMessages' => $unreadMessages,
        ]);
    }

    /**
     * Display the specified message.
     */
    public function show(DosenMessage $message)
    {
        $user = auth()->user();
        
        // Check if user can view this message
        $notification = Notification::where('user_id', $user->id)
            ->where('related_id', $message->id)
            ->where('related_type', 'DosenMessage')
            ->first();

        if (!$notification) {
            // Check if user can access this message based on recipient type
            if ($message->recipient_type === 'student' && $message->recipient_id !== $user->id) {
                abort(403);
            } elseif ($message->recipient_type === 'class') {
                // Check if user is in the class
                $course = $message->course;
                $hasAccess = \DB::table('schedules')
                    ->where('user_id', $user->id)
                    ->whereRaw('LOWER(course_code) = ?', [strtolower($course->code)])
                    ->exists();
                if (!$hasAccess) {
                    abort(403);
                }
            }
            // If recipient_type is 'all', allow viewing
        }

        // Mark notification as read
        if ($notification && !$notification->read) {
            $notification->update(['read' => true]);
        }

        $readByCurrentUser = $notification && $notification->read;

        return view('messages.show', [
            'message' => $message,
            'notification' => $notification,
            'readByCurrentUser' => $readByCurrentUser,
        ]);
    }
}
