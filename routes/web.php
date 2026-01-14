<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarkedDateController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NotificationSettingsController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\FcmNotificationController;
use App\Http\Controllers\Admin\TaskController as AdminTaskController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskSubmissionController;
use App\Http\Controllers\StudentKhsController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\NotificationScheduleController;
use App\Http\Controllers\Admin\MonitoringController;

Route::get('/', function () {
    return view('landing');
})->name('landing');

// Debug routes
Route::get('/debug/submission', function () {
    return view('debug-submission');
})->name('debug.submission');

Route::get('/test-submit-form', function () {
    return view('test-submit-form');
})->middleware('auth')->name('test.submit');

Route::get('/test-task-submission', function () {
    return view('test-task-submission');
})->middleware('auth')->name('test.task.submission');

Route::get('/comprehensive-test', function () {
    return view('comprehensive-test');
})->middleware('auth')->name('comprehensive.test');

Route::get('/test-submission-detail', function () {
    return view('test-submission-detail');
})->middleware('auth')->name('test.submission.detail');

Route::get('/test-submission-system', function () {
    return view('test-submission-system');
})->middleware('auth')->name('test.submission.system');

Route::get('/task-submission-status', function () {
    return view('task-submission-status');
})->middleware('auth')->name('task.submission.status');

Route::get('/debug/announcements', function () {
    $all = \App\Models\Announcement::all();
    echo "<h2>All Announcements: " . count($all) . "</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Title</th><th>Status</th><th>Target</th><th>Start</th><th>End</th><th>Important</th><th>Created By</th></tr>";
    foreach ($all as $a) {
        echo "<tr>";
        echo "<td>{$a->id}</td>";
        echo "<td>{$a->title}</td>";
        echo "<td>{$a->status}</td>";
        echo "<td>{$a->target_role}</td>";
        echo "<td>{$a->start_date}</td>";
        echo "<td>{$a->end_date}</td>";
        echo "<td>" . ($a->is_important ? 'Yes' : 'No') . "</td>";
        echo "<td>{$a->created_by}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    
    $published = \App\Models\Announcement::where('status', 'published')->get();
    echo "<h2>Published: " . count($published) . "</h2>";
    
    echo "<hr>";
    
    $active = \App\Models\Announcement::active()->get();
    echo "<h2>Active (date-filtered): " . count($active) . "</h2>";
    foreach ($active as $a) {
        echo $a->title . " | Start: " . $a->start_date . "<br>";
    }
    
    echo "<hr>";
    echo "<h3>Current Time: " . now() . "</h3>";
    echo "<h3>Today: " . today() . "</h3>";
});

Route::get('/debug/api/announcements', function () {
    // Simulate authenticated request
    $user = \App\Models\User::find(2); // Admin/test user
    if (!$user) {
        return "No user found";
    }
    
    $role = $user->role === 'mahasiswa' ? 'mahasiswa' : 'dosen';
    
    $announcements = \App\Models\Announcement::active()
        ->byRole($role)
        ->orderBy('is_important', 'desc')
        ->orderBy('start_date', 'desc')
        ->limit(20)
        ->get();
    
    return response()->json([
        'success' => true,
        'data' => $announcements,
        'count' => count($announcements),
        'user_id' => $user->id,
        'user_role' => $role
    ], 200);
});

// Test form submission
Route::post('/debug/test-announcement-submit', function () {
    $data = request()->all();
    \Log::info('Test announcement submit:', $data);
    
    return response()->json([
        'success' => true,
        'message' => 'Form data received',
        'data' => $data
    ]);
});

// Test axios
Route::get('/debug/test-axios', function () {
    return view('debug-axios');
});
Route::get('/debug/calendar', function () {
    return view('debug-calendar-test');
})->name('debug.calendar');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Removed registration routes - accounts created by campus

// Logout route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require auth)
Route::middleware('auth')->group(function () {
    // Mahasiswa Routes (role-protected)
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Academic feature pages
        Route::get('/tasks', function () {
            return view('tasks');
        })->name('tasks');
        
        Route::get('/schedules', function () {
            return view('schedules');
        })->name('schedules');
        
        Route::get('/calendar', function () {
            return view('calendar');
        })->name('calendar');
        
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
        
        Route::get('/notifications/test', function () {
            return view('notifications-test-v2');
        })->name('notifications.test');

        Route::get('/notifications/debug', function () {
            return view('notification-debug');
        })->name('notifications.debug');

        Route::get('/notifications/test-api', function () {
            return view('test-api-direct');
        })->name('notifications.test-api');
        
        Route::get('/announcements', function () {
            return view('announcements');
        })->name('announcements');
        
        Route::get('/khs', [StudentKhsController::class, 'index'])->name('khs');
        Route::get('/khs/semester/{semester}', [StudentKhsController::class, 'getSemesterSummary'])->name('khs.semester');
        
        // Task CRUD Routes
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::put('/tasks/{id}', [TaskController::class, 'update'])->where('id', '[0-9]+')->name('tasks.update');
        Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->where('id', '[0-9]+')->name('tasks.destroy');
        Route::post('/tasks/submit', [TaskController::class, 'submitTask'])->name('tasks.submit');
        
        // Submission Routes (Student viewing their own submissions)
        Route::get('/submissions/{submission}', [TaskSubmissionController::class, 'showDetail'])->name('submission.detail');
        Route::get('/submissions/{submission}/download', [TaskSubmissionController::class, 'downloadFile'])->name('submission.download');
        
        Route::get('/profile/setup', [ProfileController::class, 'setup'])->name('profile.setup');
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
        Route::post('/profile/upload-avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.upload-avatar');
        Route::delete('/profile/delete-avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.delete-avatar');
        Route::post('/profile/update-biodata', [ProfileController::class, 'updateBiodata'])->name('profile.update-biodata');
        Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
        
        // Notification Settings Routes
        Route::get('/notification-settings', [NotificationSettingsController::class, 'show'])->name('notification-settings.show');
        Route::put('/notification-settings', [NotificationSettingsController::class, 'update'])->name('notification-settings.update');
        Route::get('/notification-settings/api', [NotificationSettingsController::class, 'get'])->name('notification-settings.get');
        
        // Calendar Routes
        Route::get('/calendar', [\App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
        Route::get('/calendar/api/day', [\App\Http\Controllers\CalendarController::class, 'getDay'])->name('calendar.day');
        Route::get('/calendar/api/schedules', [\App\Http\Controllers\CalendarController::class, 'getSchedules'])->name('calendar.schedules');

        // Marked Dates Routes (mahasiswa only)
        Route::post('/marked-dates', [MarkedDateController::class, 'store'])->name('marked-dates.store');
        Route::get('/marked-dates', [MarkedDateController::class, 'index'])->name('marked-dates.index');
        Route::get('/marked-dates/month/{year}/{month}', [MarkedDateController::class, 'getByMonth'])->name('marked-dates.month');
        Route::delete('/marked-dates/{id}', [MarkedDateController::class, 'destroy'])->name('marked-dates.destroy');

        // Task Detail Routes (mahasiswa) - DISABLED for now as it conflicts with CRUD routes
        // Route::get('/tasks/{task}', [DosenController::class, 'showTask'])->name('tasks.show');

        // Message Routes (mahasiswa)
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');

        // Task Reminder Routes (mahasiswa) - DISABLED: TaskReminderController not implemented yet
        /*
        Route::prefix('task-reminders')->group(function () {
            Route::get('/pending', [TaskReminderController::class, 'getPendingReminders'])->name('reminders.pending');
            Route::get('/upcoming', [TaskReminderController::class, 'getUpcomingReminders'])->name('reminders.upcoming');
            Route::get('/overdue', [TaskReminderController::class, 'getOverdueReminders'])->name('reminders.overdue');
            Route::get('/stats', [TaskReminderController::class, 'getStats'])->name('reminders.stats');
            Route::post('/create', [TaskReminderController::class, 'createReminder'])->name('reminders.create');
            Route::post('/{reminder}/snooze', [TaskReminderController::class, 'snoozeReminder'])->name('reminders.snooze');
            Route::patch('/{reminder}', [TaskReminderController::class, 'updateReminder'])->name('reminders.update');
            Route::delete('/{reminder}', [TaskReminderController::class, 'deleteReminder'])->name('reminders.delete');
            Route::post('/{reminder}/deactivate', [TaskReminderController::class, 'deactivateReminder'])->name('reminders.deactivate');
            Route::get('/{reminder}', [TaskReminderController::class, 'getDetail'])->name('reminders.detail');
        });
        */
    });

    // Dosen Routes
    Route::middleware(['auth', 'role:dosen'])->group(function () {
        Route::get('/dosen/dashboard', [DosenController::class, 'dashboard'])->name('dosen.dashboard');
        
        // Task Management
        Route::get('/dosen/tasks', [DosenController::class, 'listTasks'])->name('dosen.tasks.index');
        Route::get('/dosen/tasks/create', [DosenController::class, 'createTask'])->name('dosen.tasks.create');
        Route::post('/dosen/tasks', [DosenController::class, 'storeTask'])->name('dosen.tasks.store');
        Route::get('/dosen/tasks/{task}/edit', [DosenController::class, 'editTask'])->name('dosen.tasks.edit');
        Route::put('/dosen/tasks/{task}', [DosenController::class, 'updateTask'])->name('dosen.tasks.update');
        Route::delete('/dosen/tasks/{task}', [DosenController::class, 'deleteTask'])->name('dosen.tasks.destroy');
        Route::get('/dosen/tasks/{task}/submissions', [DosenController::class, 'viewSubmissions'])->name('dosen.submissions.index');
        
        // Schedule
        Route::get('/dosen/schedules', function () {
            $dosen = auth()->user();
            $courses = $dosen->courses()->where('status', 'active')->get();
            $schedules = $dosen->dosenSchedules()->with('course')->orderBy('day')->orderBy('start_time')->get();
            return view('dosen.schedules.index', ['dosen' => $dosen, 'courses' => $courses, 'schedules' => $schedules]);
        })->name('dosen.schedules.index');
        
        // Messages
        Route::get('/dosen/messages', function () {
            $dosen = auth()->user();
            $courses = $dosen->courses()->where('status', 'active')->get();
            $messages = $dosen->dosenMessages()->with('course')->orderByDesc('created_at')->get();
            return view('dosen.messages.index', ['dosen' => $dosen, 'courses' => $courses, 'messages' => $messages]);
        })->name('dosen.messages.index');
        Route::get('/dosen/messages/create', [DosenController::class, 'createMessage'])->name('dosen.messages.create');
        Route::post('/dosen/messages', [DosenController::class, 'storeMessage'])->name('dosen.messages.store');
        Route::delete('/dosen/messages/{message}', [DosenController::class, 'deleteMessage'])->name('dosen.messages.destroy');
        
        // Announcements
        Route::get('/dosen/announcements', function () {
            return view('announcements');
        })->name('dosen.announcements');
        
        // Students
        Route::get('/dosen/students', function () {
            $dosen = auth()->user();
            $courses = $dosen->courses()->where('status', 'active')->get();
            $students = \App\Models\User::where('role', 'mahasiswa')->get();
            return view('dosen.students.index', ['dosen' => $dosen, 'courses' => $courses, 'students' => $students]);
        })->name('dosen.students.index');
        
        // Grades
        Route::get('/dosen/grades', function () {
            $dosen = auth()->user();
            $courses = $dosen->courses()->where('status', 'active')->get();
            return view('dosen.grades.index', ['dosen' => $dosen, 'courses' => $courses]);
        })->name('dosen.grades.index');
        
        // Attendance
        Route::get('/dosen/attendance', function () {
            $dosen = auth()->user();
            $courses = $dosen->courses()->where('status', 'active')->get();
            $attendance = collect([]); // Empty collection for now
            return view('dosen.attendance.index', ['dosen' => $dosen, 'courses' => $courses, 'attendance' => $attendance]);
        })->name('dosen.attendance.index');
        Route::post('/dosen/attendance', function () {
            // Placeholder for attendance creation
            return redirect()->route('dosen.attendance.index')->with('success', 'Presensi berhasil dicatat');
        })->name('dosen.createAttendance');
        Route::delete('/dosen/attendance/{id}', function ($id) {
            // Placeholder for attendance deletion
            return redirect()->route('dosen.attendance.index')->with('success', 'Presensi berhasil dihapus');
        })->name('dosen.deleteAttendance');
        
        // Profile
        Route::get('/dosen/profile', [DosenController::class, 'showProfile'])->name('dosen.profile.index');
        Route::put('/dosen/profile', [DosenController::class, 'updateProfile'])->name('dosen.profile.update');
        Route::post('/dosen/profile/avatar', [DosenController::class, 'uploadAvatar'])->name('dosen.profile.upload-avatar');
        Route::post('/dosen/profile/change-password', [DosenController::class, 'changePassword'])->name('dosen.profile.change-password');
        
        // Notifications
        Route::get('/dosen/notifications/create', [DosenController::class, 'createNotification'])->name('dosen.notifications.create');
        Route::post('/dosen/notifications', [DosenController::class, 'storeNotification'])->name('dosen.notifications.store');
    });

    // Admin Routes
    Route::middleware(['auth', 'role:admin'])->group(function () {
        // Dashboard
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // Test Form Submission
        Route::get('/admin/test-form', function () {
            return view('test-form-submission');
        })->name('admin.test-form');

        // User Management
        Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
        Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

        // Role & Access Management
        Route::get('/admin/roles', function () {
            return view('admin.roles.index');
        })->name('admin.roles.index');
        Route::get('/admin/roles/create', function () {
            return view('admin.roles.create');
        })->name('admin.roles.create');
        Route::get('/admin/roles/{role}/edit', function ($role) {
            return view('admin.roles.edit');
        })->name('admin.roles.edit');

        // Data Akademik - Prodi
        Route::get('/admin/prodi', function () {
            return view('admin.prodi.index');
        })->name('admin.prodi.index');
        Route::get('/admin/prodi/create', function () {
            return view('admin.prodi.create');
        })->name('admin.prodi.create');
        Route::get('/admin/prodi/{prodi}/edit', function ($prodi) {
            return view('admin.prodi.edit');
        })->name('admin.prodi.edit');

        // Data Akademik - Mata Kuliah
        Route::get('/admin/mata-kuliah', function () {
            return view('admin.mataKuliah.index');
        })->name('admin.mata-kuliah.index');
        Route::get('/admin/mata-kuliah/create', function () {
            return view('admin.mataKuliah.create');
        })->name('admin.mata-kuliah.create');
        Route::get('/admin/mata-kuliah/{mk}/edit', function ($mk) {
            return view('admin.mataKuliah.edit');
        })->name('admin.mata-kuliah.edit');

        // Data Akademik - Kelas
        Route::get('/admin/kelas', function () {
            return view('admin.kelas.index');
        })->name('admin.kelas.index');
        Route::get('/admin/kelas/create', function () {
            return view('admin.kelas.create');
        })->name('admin.kelas.create');
        Route::get('/admin/kelas/{kelas}/edit', function ($kelas) {
            return view('admin.kelas.edit');
        })->name('admin.kelas.edit');

        // Data Akademik - Semester
        Route::get('/admin/semester', function () {
            return view('admin.semester.index');
        })->name('admin.semester.index');
        Route::get('/admin/semester/create', function () {
            return view('admin.semester.create');
        })->name('admin.semester.create');
        Route::get('/admin/semester/{semester}/edit', function ($semester) {
            return view('admin.semester.edit');
        })->name('admin.semester.edit');

        // Jadwal
        Route::get('/admin/jadwal', function () {
            return view('admin.jadwal.index');
        })->name('admin.jadwal.index');
        Route::get('/admin/jadwal/create', function () {
            return view('admin.jadwal.create');
        })->name('admin.jadwal.create');
        Route::get('/admin/jadwal/{jadwal}/edit', function ($jadwal) {
            return view('admin.jadwal.edit');
        })->name('admin.jadwal.edit');

        // KHS (Kartu Hasil Studi)
        Route::get('/admin/khs', function () {
            return view('admin.khs.index');
        })->name('admin.khs.index');
        Route::get('/admin/khs/{student}/view', function ($student) {
            return view('admin.khs.view');
        })->name('admin.khs.view');

        // Pengumuman (Announcements)
        Route::get('/admin/pengumuman', [\App\Http\Controllers\AnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/announcements/create', [\App\Http\Controllers\AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements', [\App\Http\Controllers\AnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/announcements/{announcement}', [\App\Http\Controllers\AnnouncementController::class, 'show'])->name('announcements.show');
        Route::get('/announcements/{announcement}/edit', [\App\Http\Controllers\AnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/announcements/{announcement}', [\App\Http\Controllers\AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{announcement}', [\App\Http\Controllers\AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        // Monitoring
        Route::get('/admin/monitoring', [MonitoringController::class, 'index'])->name('admin.monitoring.index');

        // ========== LEVEL 10-13 FEATURES ==========
        
        // Notifications Management (Send manual notifications)
        Route::get('/admin/notifications/send', [AdminNotificationController::class, 'send'])->name('admin.notifications.send');
        Route::post('/admin/notifications', [AdminNotificationController::class, 'store'])->name('admin.notifications.store');
        Route::get('/admin/notifications', [AdminNotificationController::class, 'index'])->name('admin.notifications.index');
        Route::get('/admin/notifications/{notification}', [AdminNotificationController::class, 'show'])->name('admin.notifications.show');

        // FCM Notifications Management
        Route::prefix('admin/fcm')->group(function () {
            Route::get('/send', [FcmNotificationController::class, 'send'])->name('admin.fcm.send');
            Route::post('/send', [FcmNotificationController::class, 'store'])->name('admin.fcm.store');
            Route::get('/tokens', [FcmNotificationController::class, 'tokens'])->name('admin.fcm.tokens');
            Route::get('/status', [FcmNotificationController::class, 'status'])->name('admin.fcm.status');
        });

        // Tasks Management
        Route::get('/admin/tasks', [AdminTaskController::class, 'index'])->name('admin.tasks.index');
        Route::get('/admin/tasks/create', [AdminTaskController::class, 'create'])->name('admin.tasks.create');
        Route::post('/admin/tasks', [AdminTaskController::class, 'store'])->name('admin.tasks.store');
        Route::get('/admin/tasks/{task}/edit', [AdminTaskController::class, 'edit'])->name('admin.tasks.edit');
        Route::put('/admin/tasks/{task}', [AdminTaskController::class, 'update'])->name('admin.tasks.update');
        Route::delete('/admin/tasks/{task}', [AdminTaskController::class, 'destroy'])->name('admin.tasks.destroy');

        // Messages Management - DISABLED: AdminMessageController not implemented
        /*
        Route::get('/admin/messages', [AdminMessageController::class, 'index'])->name('admin.messages.index');
        Route::get('/admin/messages/create', [AdminMessageController::class, 'create'])->name('admin.messages.create');
        Route::post('/admin/messages', [AdminMessageController::class, 'store'])->name('admin.messages.store');
        Route::get('/admin/messages/{message}/edit', [AdminMessageController::class, 'edit'])->name('admin.messages.edit');
        Route::put('/admin/messages/{message}', [AdminMessageController::class, 'update'])->name('admin.messages.update');
        Route::delete('/admin/messages/{message}', [AdminMessageController::class, 'destroy'])->name('admin.messages.destroy');
        */

        // Schedules Management
        Route::get('/admin/schedules', [AdminScheduleController::class, 'index'])->name('admin.schedules.index');
        Route::get('/admin/schedules/create', [AdminScheduleController::class, 'create'])->name('admin.schedules.create');
        Route::post('/admin/schedules', [AdminScheduleController::class, 'store'])->name('admin.schedules.store');
        Route::get('/admin/schedules/{schedule}/edit', [AdminScheduleController::class, 'edit'])->name('admin.schedules.edit');
        Route::put('/admin/schedules/{schedule}', [AdminScheduleController::class, 'update'])->name('admin.schedules.update');
        Route::delete('/admin/schedules/{schedule}', [AdminScheduleController::class, 'destroy'])->name('admin.schedules.destroy');

        // Notification Schedules Management (Level 12)
        Route::get('/admin/notification-schedules', [NotificationScheduleController::class, 'index'])->name('admin.notification-schedules.index');
        Route::get('/admin/notification-schedules/create', [NotificationScheduleController::class, 'create'])->name('admin.notification-schedules.create');
        Route::post('/admin/notification-schedules', [NotificationScheduleController::class, 'store'])->name('admin.notification-schedules.store');
        Route::get('/admin/notification-schedules/{schedule}/edit', [NotificationScheduleController::class, 'edit'])->name('admin.notification-schedules.edit');
        Route::put('/admin/notification-schedules/{schedule}', [NotificationScheduleController::class, 'update'])->name('admin.notification-schedules.update');
        Route::delete('/admin/notification-schedules/{schedule}', [NotificationScheduleController::class, 'destroy'])->name('admin.notification-schedules.destroy');

        // ========== END LEVEL 10-13 FEATURES ==========

        // Settings
        Route::get('/admin/settings', function () {
            return view('admin.settings.index');
        })->name('admin.settings.index');
        Route::post('/admin/settings', function () {
            // Save settings logic
            return redirect()->route('admin.settings.index')->with('success', 'Pengaturan berhasil disimpan');
        })->name('admin.settings.store');

        // Notification Management (Dosen/Admin)
        Route::resource('notifications/schedules', \App\Http\Controllers\ScheduledNotificationController::class)
            ->names([
                'index' => 'notifications.schedule.index',
                'create' => 'notifications.schedule.create',
                'store' => 'notifications.schedule.store',
                'show' => 'notifications.schedule.show',
                'edit' => 'notifications.schedule.edit',
                'update' => 'notifications.schedule.update',
                'destroy' => 'notifications.schedule.destroy',
            ]);
        
        // Additional scheduled notification actions
        Route::post('/notifications/schedules/{scheduledNotification}/send-now', [\App\Http\Controllers\ScheduledNotificationController::class, 'sendNow'])->name('notifications.schedule.send-now');
        Route::post('/notifications/schedules/{scheduledNotification}/toggle', [\App\Http\Controllers\ScheduledNotificationController::class, 'toggleStatus'])->name('notifications.schedule.toggle');
    });

    // Notification Settings & History (All authenticated users)
    Route::get('/notification-settings', [\App\Http\Controllers\NotificationSettingController::class, 'show'])->name('notifications.settings.show');
    Route::post('/notification-settings', [\App\Http\Controllers\NotificationSettingController::class, 'update'])->name('notifications.settings.update');
    Route::resource('notifications', \App\Http\Controllers\NotificationController::class)
        ->only(['index', 'destroy']);
});

// API Routes for Notifications (mobile app / AJAX)
Route::middleware('auth')->prefix('api')->group(function () {
    // Notification endpoints
    Route::get('/notifications/unread', [\App\Http\Controllers\NotificationController::class, 'getUnread'])->name('api.notifications.unread');
    Route::get('/notifications/all', [\App\Http\Controllers\NotificationController::class, 'getAll'])->name('api.notifications.all');
    Route::get('/notifications/by-type', [\App\Http\Controllers\NotificationController::class, 'getByType'])->name('api.notifications.bytype');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('api.notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('api.notifications.readall');
    Route::get('/notifications/stats', [\App\Http\Controllers\NotificationController::class, 'getStats'])->name('api.notifications.stats');

    // Notification settings endpoints
    Route::get('/notification-settings', [\App\Http\Controllers\NotificationSettingController::class, 'getSettings'])->name('api.notifications.settings.get');
    Route::post('/notification-settings', [\App\Http\Controllers\NotificationSettingController::class, 'updateSettings'])->name('api.notifications.settings.update');

    // Scheduled notifications management (Dosen/Admin only)
    Route::middleware('role:dosen,admin')->group(function () {
        Route::post('/notifications/schedules/{scheduledNotification}/send-now', [\App\Http\Controllers\ScheduledNotificationController::class, 'sendNow'])->name('api.notifications.schedules.sendnow');
        Route::post('/notifications/schedules/{scheduledNotification}/toggle', [\App\Http\Controllers\ScheduledNotificationController::class, 'toggleStatus'])->name('api.notifications.schedules.toggle');
    });

    // Task Reminder API endpoints - DISABLED: TaskReminderController not implemented yet
    /*
    Route::prefix('task-reminders')->group(function () {
        Route::get('/pending', [TaskReminderController::class, 'getPendingReminders'])->name('api.reminders.pending');
        Route::get('/upcoming', [TaskReminderController::class, 'getUpcomingReminders'])->name('api.reminders.upcoming');
        Route::get('/overdue', [TaskReminderController::class, 'getOverdueReminders'])->name('api.reminders.overdue');
        Route::get('/stats', [TaskReminderController::class, 'getStats'])->name('api.reminders.stats');
        Route::post('/create', [TaskReminderController::class, 'createReminder'])->name('api.reminders.create');
        Route::post('/{reminder}/snooze', [TaskReminderController::class, 'snoozeReminder'])->name('api.reminders.snooze');
        Route::patch('/{reminder}', [TaskReminderController::class, 'updateReminder'])->name('api.reminders.update');
        Route::delete('/{reminder}', [TaskReminderController::class, 'deleteReminder'])->name('api.reminders.delete');
        Route::post('/{reminder}/deactivate', [TaskReminderController::class, 'deactivateReminder'])->name('api.reminders.deactivate');
        Route::get('/{reminder}', [TaskReminderController::class, 'getDetail'])->name('api.reminders.detail');
    });
    */
});
// PUBLIC API CALENDAR ROUTES - No authentication required for GET, but DELETE requires auth
// These are placed in web.php with /api prefix to avoid automatic API middleware
Route::post('/api/calendar/events', [\App\Http\Controllers\Api\CalendarController::class, 'store'])->name('api.calendar.events.store');
Route::get('/api/calendar/events', [\App\Http\Controllers\Api\CalendarController::class, 'index'])->name('api.calendar.events.index');
Route::delete('/api/calendar/{eventId}', [\App\Http\Controllers\Api\CalendarController::class, 'destroy'])->middleware('auth:web')->name('api.calendar.destroy');

// TASK SUBMISSION API ROUTE - Requires authentication, uses web middleware for session-based auth
Route::post('/api/tasks/{id}/submit', [\App\Http\Controllers\Api\TaskSubmissionApiController::class, 'submit'])
    ->middleware(['auth:web'])
    ->name('api.tasks.submit');

// DEBUG ROUTE - Check biodata
Route::get('/debug/biodata', function () {
    $user = auth()->user() ?? \App\Models\User::where('role', 'student')->first();
    if (!$user) return "No student found";
    
    return response()->json([
        'user_id' => $user->id,
        'name' => $user->name,
        'date_of_birth' => $user->date_of_birth,
        'gender' => $user->gender,
        'phone' => $user->phone,
        'address' => $user->address,
        'city' => $user->city,
        'province' => $user->province,
        'postal_code' => $user->postal_code,
        'country' => $user->country,
    ]);
})->middleware('auth');