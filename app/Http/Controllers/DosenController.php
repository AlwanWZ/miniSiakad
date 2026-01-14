<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Course;
use App\Models\DosenTask;
use App\Models\DosenSchedule;
use App\Models\DosenMessage;
use App\Models\DosenNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DosenController extends Controller
{
    use AuthorizesRequests;

    public function dashboard()
    {
        $dosen = auth()->user();
        
        // Check if user is dosen
        if ($dosen->role !== 'dosen') {
            abort(403, 'Unauthorized access');
        }

        // Ringkasan mengajar
        $courses = $dosen->courses()->where('status', 'active')->get();
        $totalMataKuliah = $courses->count();
        $totalKelas = $courses->sum('student_count'); // Bisa juga count schedules
        $totalMahasiswa = $courses->sum('student_count');
        $activeTasks = $dosen->dosenTasks()->where('status', 'active')->count();

        // Jadwal hari ini
        $now = Carbon::now();
        $todaySchedules = $dosen->dosenSchedules()
            ->where('day', $now->format('l'))
            ->orderBy('start_time')
            ->get();

        // Tugas yang sudah dibuat
        $recentTasks = $dosen->dosenTasks()
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // Pesan dari mahasiswa
        $messages = $dosen->dosenMessages()
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // Notifikasi terkirim
        $notifications = $dosen->dosenNotifications()
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // Get announcements for dosen based on their role
        $announcements = Announcement::query()
            ->where(function ($query) {
                $query->where('target_role', 'all')
                      ->orWhere('target_role', 'dosen');
            })
            ->where('start_date', '<=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', now()->toDateString());
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dosen.dashboard', [
            'dosen' => $dosen,
            'courses' => $courses,
            'totalMataKuliah' => $totalMataKuliah,
            'totalKelas' => $totalKelas,
            'totalMahasiswa' => $totalMahasiswa,
            'activeTasks' => $activeTasks,
            'todaySchedules' => $todaySchedules,
            'recentTasks' => $recentTasks,
            'messages' => $messages,
            'notifications' => $notifications,
            'announcements' => $announcements,
        ]);
    }

    // Manajemen Tugas
    public function listTasks()
    {
        $dosen = auth()->user();
        $courses = $dosen->courses()->where('status', 'active')->get();
        $tasks = $dosen->dosenTasks()->with('course')->orderByDesc('created_at')->get();
        return view('dosen.tasks.index', ['dosen' => $dosen, 'tasks' => $tasks, 'courses' => $courses]);
    }

    public function createTask()
    {
        $dosen = auth()->user();
        $courses = $dosen->courses()->where('status', 'active')->get();
        return view('dosen.tasks.create', ['dosen' => $dosen, 'courses' => $courses]);
    }

    public function storeTask(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'status' => 'required|in:open,closed',
        ]);

        $dosen = auth()->user();
        $task = $dosen->dosenTasks()->create($validated);

        // Get all mahasiswa yang terdaftar di kelas ini
        $course = \App\Models\Course::find($task->course_id);
        $mahasiswaIds = \DB::table('schedules')
            ->whereRaw('LOWER(course_code) = ?', [strtolower($course->code)])
            ->distinct('user_id')
            ->pluck('user_id')
            ->toArray();

        // Send notification to all mahasiswa in this course
        if (!empty($mahasiswaIds)) {
            foreach ($mahasiswaIds as $mahasiswaId) {
                $mahasiswa = User::find($mahasiswaId);
                if ($mahasiswa) {
                    \App\Services\NotificationManager::create(
                        $mahasiswa,
                        'task',
                        'Tugas Baru: ' . $task->title,
                        "Dosen {$dosen->name} memberikan tugas baru: {$task->title} untuk {$course->name}",
                        $dosen
                    );
                }
            }
        }

        // Buat notifikasi bahwa tugas baru dibuat
        $dosen->dosenNotifications()->create([
            'type' => 'task_assigned',
            'content' => "Tugas baru: {$task->title} untuk {$task->course->name}",
            'status' => 'sent',
            'sent_count' => count($mahasiswaIds),
        ]);

        return redirect()->route('dosen.tasks.index')->with('success', 'Tugas berhasil dibuat dan notifikasi dikirim ke ' . count($mahasiswaIds) . ' mahasiswa');
    }

    public function editTask(DosenTask $task)
    {
        $this->authorize('update', $task);
        $dosen = auth()->user();
        $courses = $dosen->courses()->where('status', 'active')->get();
        return view('dosen.tasks.edit', ['dosen' => $dosen, 'task' => $task, 'courses' => $courses]);
    }

    // View detail tugas untuk mahasiswa
    public function showTask(DosenTask $task)
    {
        $user = auth()->user();
        
        // Check if user is mahasiswa and has access to this task
        if ($user->role === 'mahasiswa') {
            $hasAccess = \DB::table('schedules')
                ->where('user_id', $user->id)
                ->whereRaw('LOWER(course_code) = ?', [strtolower($task->course->code)])
                ->exists();

            if (!$hasAccess) {
                abort(403, 'Anda tidak memiliki akses ke tugas ini');
            }

            // Mark notification as read
            \App\Models\Notification::where('user_id', $user->id)
                ->where('related_id', $task->id)
                ->where('related_type', 'DosenTask')
                ->update(['read' => true]);
        }

        return view('tasks.show', ['task' => $task]);
    }

    public function updateTask(Request $request, DosenTask $task)
    {
        $this->authorize('update', $task);
        
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'status' => 'required|in:open,closed',
        ]);

        $task->update($validated);
        return redirect()->route('dosen.tasks.index')->with('success', 'Tugas berhasil diubah');
    }

    public function deleteTask(DosenTask $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return back()->with('success', 'Tugas berhasil dihapus');
    }

    public function viewSubmissions(DosenTask $task)
    {
        $this->authorize('view', $task);
        
        $submissions = $task->submissions()
            ->with('student')
            ->orderBy('submitted_at', 'desc')
            ->get();

        $stats = [
            'total' => $task->getTotalSubmissions(),
            'graded' => $task->getGradedCount(),
            'pending' => $task->getPendingCount(),
            'average_score' => $task->getAverageScore(),
        ];

        return view('dosen.submissions.index', [
            'task' => $task,
            'submissions' => $submissions,
            'stats' => $stats,
        ]);
    }

    // Kirim Pesan
    public function createMessage()
    {
        $dosen = auth()->user();
        
        // Get all active courses taught by this dosen
        $courses = $dosen->courses()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        
        // Get ALL students from users table (not just enrolled in dosen's courses)
        $students = User::where('role', 'mahasiswa')
            ->orderBy('name')
            ->get();
        
        return view('dosen.messages.create', [
            'dosen' => $dosen,
            'courses' => $courses,
            'students' => $students,
        ]);
    }

    public function storeMessage(Request $request)
    {
        // Validate based on recipient type
        $recipientType = $request->input('recipient_type');
        
        $rules = [
            'recipient_type' => 'required|in:student,class,all',
            'message' => 'required|string|min:1',
        ];
        
        if ($recipientType === 'student') {
            $rules['recipient_id'] = 'required|exists:users,id';
        } elseif ($recipientType === 'class') {
            $rules['course_id'] = 'required|exists:courses,id';
        }
        
        $validated = $request->validate($rules);

        try {
            $dosen = auth()->user();
            
            // Siapkan data message
            $messageData = [
                'recipient_type' => $validated['recipient_type'],
                'message' => $validated['message'],
            ];
            
            // Tambahkan course_id jika diperlukan
            if ($recipientType === 'class' && isset($validated['course_id'])) {
                $messageData['course_id'] = $validated['course_id'];
            }
            
            // Tambahkan recipient_id jika tipe student
            if ($recipientType === 'student' && isset($validated['recipient_id'])) {
                $messageData['recipient_id'] = $validated['recipient_id'];
            }
            
            $message = $dosen->dosenMessages()->create($messageData);

            // Tentukan mahasiswa yang akan menerima notifikasi
            $recipientIds = [];
            if ($recipientType === 'student') {
                $recipientIds = [$validated['recipient_id']];
            } elseif ($recipientType === 'class') {
                // Cari mahasiswa yang terdaftar di kelas berdasarkan course
                $course = \App\Models\Course::find($validated['course_id']);
                if ($course) {
                    $recipientIds = \DB::table('schedules')
                        ->whereRaw('LOWER(course_code) = ?', [strtolower($course->code)])
                        ->distinct()
                        ->pluck('user_id')
                        ->toArray();
                }
            } else {
                // recipient_type === 'all'
                $recipientIds = User::where('role', 'mahasiswa')->pluck('id')->toArray();
            }

            // Buat notifikasi untuk setiap mahasiswa
            $notificationErrors = [];
            $fcmService = app(\App\Services\NotificationFcmService::class);
            $notificationManager = app(\App\Services\NotificationManager::class);
            
            foreach ($recipientIds as $mahasiswaId) {
                try {
                    $mahasiswa = User::find($mahasiswaId);
                    
                    // Gunakan NotificationManager untuk membuat notifikasi
                    $notification = \App\Services\NotificationManager::create(
                        $mahasiswa,
                        'message',
                        'Pesan dari ' . $dosen->name,
                        \Str::limit($validated['message'], 100),
                        $dosen,
                        ['message_id' => $message->id]
                    );

                    // SEND TO FCM - Desktop Push Notification
                    try {
                        $fcmService->sendToFcmOnNotificationCreated($notification);
                    } catch (\Exception $e) {
                        \Log::error('FCM send failed for message notification: ' . $e->getMessage());
                    }
                } catch (\Exception $e) {
                    $notificationErrors[] = "Gagal membuat notifikasi untuk user {$mahasiswaId}: " . $e->getMessage();
                    \Log::error("Notification creation error for user {$mahasiswaId}", ['error' => $e->getMessage()]);
                }
            }

            $sentCount = count($recipientIds);

            if ($sentCount === 0) {
                return back()->with('warning', 'Pesan disimpan namun tidak ada mahasiswa yang menerima');
            }

            if (!empty($notificationErrors)) {
                \Log::warning('Notification creation errors:', $notificationErrors);
                return back()->with('success', "Pesan berhasil dikirim kepada {$sentCount} mahasiswa (dengan beberapa error notifikasi)")->with('errors', $notificationErrors);
            }

            return back()->with('success', "Pesan berhasil dikirim kepada {$sentCount} mahasiswa");
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation Error in storeMessage:', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error in storeMessage:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Gagal mengirim pesan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Delete dosen message
     */
    public function deleteMessage(DosenMessage $message)
    {
        try {
            // Ensure this message belongs to current dosen
            if ($message->user_id !== auth()->id()) {
                return back()->with('error', 'Anda tidak berhak menghapus pesan ini');
            }

            $message->delete();

            return back()->with('success', 'Pesan berhasil dihapus');
        } catch (\Exception $e) {
            \Log::error('Error deleting message:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal menghapus pesan: ' . $e->getMessage());
        }
    }

    // Notifikasi
    public function createNotification()
    {
        $dosen = auth()->user();
        $courses = $dosen->courses()->where('status', 'active')->get();
        return view('dosen.notifications.create', ['dosen' => $dosen, 'courses' => $courses]);
    }

    public function storeNotification(Request $request)
    {
        $dosen = auth()->user();

        $validated = $request->validate([
            'content' => 'required|string|max:500',
            'type' => 'required|in:announcement,alert,reminder',
        ]);

        $validated['user_id'] = $dosen->id;
        $validated['status'] = 'active';
        $validated['sent_count'] = User::where('role', 'mahasiswa')->count();

        $dosen->dosenNotifications()->create($validated);

        return back()->with('success', 'Notifikasi berhasil dikirim');
    }

    /**
     * Show dosen profile page
     */
    public function showProfile()
    {
        $dosen = auth()->user();
        
        if ($dosen->role !== 'dosen') {
            abort(403, 'Unauthorized access');
        }

        return view('dosen.profile.index', compact('dosen'));
    }

    /**
     * Update dosen profile
     */
    public function updateProfile(Request $request)
    {
        $dosen = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $dosen->id,
            'phone' => 'nullable|string|max:20',
            'nidn' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:20',
            'faculty' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'biography' => 'nullable|string|max:1000',
        ]);

        $dosen->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    /**
     * Upload dosen avatar
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        try {
            $dosen = auth()->user();
            $file = $request->file('avatar');
            
            // Delete old avatar if exists
            if ($dosen->avatar && Storage::disk('public')->exists($dosen->avatar)) {
                Storage::disk('public')->delete($dosen->avatar);
            }

            // Store new avatar - same as mahasiswa
            $path = $file->store('avatars', 'public');
            
            // Update user avatar
            $dosen->update(['avatar' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Avatar berhasil diperbarui',
                'avatar' => $path,
                'avatar_url' => asset('storage/' . $path)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload avatar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $dosen = auth()->user();

        if (!\Hash::check($request->old_password, $dosen->password)) {
            return back()->with('error', 'Kata sandi lama tidak sesuai');
        }

        $dosen->update([
            'password' => \Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi berhasil diubah');
    }
}

