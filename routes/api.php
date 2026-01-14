<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\MarkedDateController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\KhsController;
use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\DiagnosticController;
use App\Http\Controllers\Api\FirebaseConnectivityController;
use App\Http\Controllers\DiagnosticNotificationController;
use App\Http\Controllers\FcmTokenController;
use App\Http\Controllers\Api\SimpleNotificationController;
use App\Http\Controllers\Api\NotificationPollingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Test Endpoints - Public with CSRF (testing)
Route::post('/test-notification', [SimpleNotificationController::class, 'sendTest'])->middleware('web');
Route::get('/test-status', [SimpleNotificationController::class, 'getStatus'])->middleware('web');

// Notification Polling - for real-time desktop notifications
Route::middleware(['web', 'auth:web'])->group(function () {
    Route::get('/notifications/unread', [NotificationPollingController::class, 'getUnread']);
    Route::post('/notifications/mark-read', [NotificationPollingController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationPollingController::class, 'markAllAsRead']);
});

// Diagnostic Routes (for testing - remove in production)
Route::middleware('auth:web')->group(function () {
    Route::get('/diagnostic/notifications', [DiagnosticNotificationController::class, 'test']);
    Route::get('/diagnostic/notifications/{id}/can-delete', [DiagnosticNotificationController::class, 'testDelete']);
});

// NOTE: Public calendar routes are now in web.php to avoid automatic API middleware
// Route::post('/auth/login', [AuthApiController::class, 'login']);
// Route::post('/calendar/events', [CalendarController::class, 'store']);
// Route::get('/calendar/events', [CalendarController::class, 'index']);

// PROTECTED ROUTES - Authentication required via Web guard
// PUBLIC TEST ENDPOINT - no auth required
Route::post('/test-public', function (Request $request) {
    return response()->json([
        'success' => true,
        'message' => 'Public endpoint works',
        'session_id' => session()->getId(),
        'session_data_keys' => array_keys(session()->all()),
        'session_has_auth' => session()->has('login_web'),
        'driver' => config('session.driver'),
        'cookies_received' => array_keys($request->cookies->all()),
        'laravel_session_cookie' => $request->cookie('laravel-session'),
    ]);
});

// NOTE: Session middleware required for auth:web guard to work with cookies
Route::middleware(['session', 'auth:web'])->group(function () {
    
    // Auth endpoints
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me']);
        Route::post('/logout', [AuthApiController::class, 'logout']);
        Route::post('/complete-profile', [AuthApiController::class, 'completeProfile']); // First-time setup
        Route::post('/force-change-password', [AuthApiController::class, 'forceChangePassword']); // Deprecated, use change-password
        Route::post('/change-password', [AuthApiController::class, 'changePassword']);
        
        // TEST endpoint to verify session auth works
        Route::post('/test-auth', function (Request $request) {
            \Log::info('TEST-AUTH endpoint called', [
                'session_id' => session()->getId(),
                'cookies' => $request->cookies->all(),
                'session_driver' => config('session.driver'),
                'auth_user' => Auth::user(),
                'auth_check' => Auth::check(),
            ]);
            
            $user = Auth::user();
            return response()->json([
                'success' => true,
                'message' => 'Auth test successful',
                'user_id' => $user->id ?? null,
                'user_name' => $user->name ?? null,
                'session_id' => session()->getId(),
                'driver' => config('session.driver'),
            ]);
        });
    });

    // User endpoint
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    });

    // KHS (Kartu Hasil Studi) API Routes - Firebase
    Route::prefix('khs')->group(function () {
        Route::get('/current-semester', [KhsController::class, 'getCurrentSemester']);
        Route::get('/all-semesters', [KhsController::class, 'getAllSemesters']);
        Route::get('/semester/{semester}', [KhsController::class, 'getSemester']);
        Route::get('/cumulative-ip', [KhsController::class, 'getCumulativeIp']);
        Route::post('/initialize-dummy', [KhsController::class, 'initializeDummyKhs']); // Admin only
    });

    // Calendar API Routes - Firebase (Level 13)
    Route::prefix('calendar')->group(function () {
        Route::get('/', [CalendarController::class, 'index']); // Get all events (optional month filter)
        Route::get('/events', [CalendarController::class, 'index']); // Alias for GET events
        Route::get('/upcoming', [CalendarController::class, 'upcoming']); // Get upcoming events (next 30 days)
        Route::get('/statistics', [CalendarController::class, 'statistics']); // Get calendar statistics
        Route::get('/type/{type}', [CalendarController::class, 'getByType']); // Get events by type
        Route::get('/status/{status}', [CalendarController::class, 'getByStatus']); // Get events by status
        Route::get('/{eventId}', [CalendarController::class, 'show']); // Get single event
        Route::put('/{eventId}', [CalendarController::class, 'update']); // Update event
        Route::delete('/{eventId}', [CalendarController::class, 'destroy']); // Delete event
        Route::post('/initialize-dummy', [CalendarController::class, 'initializeDummyData']); // Admin only
    });

    // Schedule API Routes
    Route::prefix('schedules')->group(function () {
        Route::get('/', [ScheduleController::class, 'index']);
        Route::post('/', [ScheduleController::class, 'store']);
        Route::get('/{id}', [ScheduleController::class, 'show']);
        Route::put('/{id}', [ScheduleController::class, 'update']);
        Route::delete('/{id}', [ScheduleController::class, 'destroy']);
        Route::get('/day/{day}', [ScheduleController::class, 'getByDay']);
        Route::get('/today/list', [ScheduleController::class, 'getToday']);
    });

    // Task API Routes
    Route::prefix('tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index']);
        Route::post('/', [TaskController::class, 'store']);
        Route::post('/create', [\App\Http\Controllers\Api\TaskApiController::class, 'create']); // Create with FCM
        Route::get('/{id}', [TaskController::class, 'show']);
        Route::put('/{id}', [TaskController::class, 'update']);
        Route::delete('/{id}', [TaskController::class, 'destroy']);
        Route::get('/status/{status}', [TaskController::class, 'getByStatus']);
        Route::get('/pending/list', [TaskController::class, 'getPending']);
        Route::get('/completed/list', [TaskController::class, 'getCompleted']);
    });

    // Task Submission API Routes
    Route::prefix('submissions')->group(function () {
        Route::get('/{submission}', [\App\Http\Controllers\TaskSubmissionController::class, 'show']);
        Route::post('/{submission}/grade', [\App\Http\Controllers\Api\TaskSubmissionApiController::class, 'grade']); // Dosen beri nilai
        Route::get('/{submission}/download', [\App\Http\Controllers\Api\TaskSubmissionApiController::class, 'downloadFile']); // Download file
        Route::delete('/{submission}', [\App\Http\Controllers\Api\TaskSubmissionApiController::class, 'delete']); // Delete submission
    });

    // Dosen Task Management Routes
    Route::prefix('dosen/tasks')->group(function () {
        Route::get('/{dosenTask}/submissions', [\App\Http\Controllers\Api\TaskSubmissionApiController::class, 'listForDosen']); // Get all submissions untuk task
    });

    // REMOVED DUPLICATE ROUTES - Use NotificationApiController below instead
    // Old routes removed to avoid conflicts with NotificationApiController

    // Message API Routes (with FCM support)
    Route::prefix('messages')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\MessageApiController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\Api\MessageApiController::class, 'show']);
        Route::post('/send', [\App\Http\Controllers\Api\MessageApiController::class, 'send']); // Send with FCM
    });

    // Announcement API Routes
    Route::prefix('announcements')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\AnnouncementApiController::class, 'index']);
        Route::get('/my-announcements', [\App\Http\Controllers\Api\AnnouncementApiController::class, 'getByRole']);
        Route::get('/category/{category}', [\App\Http\Controllers\Api\AnnouncementApiController::class, 'getByCategory']);
        Route::get('/{id}', [\App\Http\Controllers\Api\AnnouncementApiController::class, 'show']);
    });

    // Marked Dates API Routes
    Route::prefix('marked-dates')->group(function () {
        Route::get('/', [MarkedDateController::class, 'index']);
        Route::post('/', [MarkedDateController::class, 'store']);
        Route::get('/{id}', [MarkedDateController::class, 'show']);
        Route::put('/{id}', [MarkedDateController::class, 'update']);
        Route::delete('/{id}', [MarkedDateController::class, 'destroy']);
        Route::get('/month/{year}/{month}', [MarkedDateController::class, 'getByMonth']);
        Route::get('/type/{type}', [MarkedDateController::class, 'getByType']);
        Route::get('/upcoming/list', [MarkedDateController::class, 'getUpcoming']);
        Route::post('/between', [MarkedDateController::class, 'getBetween']);
    });

    // Diagnostic Routes (Admin only)
    Route::prefix('diagnostic')->group(function () {
        Route::get('/firebase', [DiagnosticController::class, 'testFirebase']);
        Route::post('/create-test-event', [DiagnosticController::class, 'createTestEvent']);
        Route::post('/cleanup', [DiagnosticController::class, 'cleanup']);
    });

    // Firebase Connectivity Check Routes
    Route::prefix('firebase')->group(function () {
        Route::get('/health', [FirebaseConnectivityController::class, 'health']); // Public health check
        Route::get('/check', [FirebaseConnectivityController::class, 'check']); // Full connectivity check
        Route::get('/user-data', [FirebaseConnectivityController::class, 'userDataTest']); // User-specific data check
    });

    // FCM Token Management
    Route::prefix('fcm-tokens')->group(function () {
        Route::post('/register', [FcmTokenController::class, 'register']); // Register new FCM token
        Route::get('/', [FcmTokenController::class, 'getTokens']); // Get user's tokens
        Route::delete('/{token}/deactivate', [FcmTokenController::class, 'deactivate']); // Deactivate token
        Route::delete('/{token}', [FcmTokenController::class, 'delete']); // Delete token
        Route::post('/cleanup', [FcmTokenController::class, 'cleanup']); // Admin: cleanup old tokens
    });

    // Notification API Routes
    Route::prefix('notifications')->group(function () {
        Route::get('/list', [NotificationApiController::class, 'list']);
        Route::get('/unread-count', [NotificationApiController::class, 'unreadCount']);
        Route::patch('/mark-all-read', [NotificationApiController::class, 'markAllRead']);
        Route::patch('/{id}/mark-read', [NotificationApiController::class, 'markRead']);
        Route::delete('/{id}', [NotificationApiController::class, 'destroy']);
        Route::delete('/', [NotificationApiController::class, 'destroyAll']);
        // Simple test endpoints (non-critical, just for testing)
        Route::post('/test-send', [\App\Http\Controllers\Api\SimpleNotificationController::class, 'sendTest']);
        Route::get('/check-status', [\App\Http\Controllers\Api\SimpleNotificationController::class, 'getStatus']);
    });

    // Admin stats endpoint
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/fcm-stats', 'App\Http\Controllers\Api\FCMTokenController@stats');
    });
});
