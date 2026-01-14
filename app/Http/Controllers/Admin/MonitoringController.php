<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    /**
     * Display the monitoring dashboard
     */
    public function index()
    {
        // Get online users (simplified - users who logged in within last 30 minutes)
        $onlineUsers = User::where('last_activity_at', '>=', now()->subMinutes(30))
            ->select('id', 'name', 'email', 'role', 'last_activity_at')
            ->orderBy('last_activity_at', 'desc')
            ->limit(10)
            ->get();

        // If no tracking system or no online users, show recent users
        if ($onlineUsers->isEmpty()) {
            $onlineUsers = User::orderBy('updated_at', 'desc')
                ->select('id', 'name', 'email', 'role')
                ->limit(10)
                ->get()
                ->map(function ($user) {
                    $user->last_activity_at = $user->updated_at;
                    return $user;
                });
        }

        // Get total online users count (users by role)
        $onlineCount = $onlineUsers->count();

        // Get active schedules (current time)
        $now = now();
        $activeSchedules = Schedule::with('user')
            ->whereRaw("TIME(start_time) <= ?", [$now->format('H:i:s')])
            ->whereRaw("TIME(end_time) >= ?", [$now->format('H:i:s')])
            ->limit(5)
            ->get();

        // Get user statistics
        $userStats = [
            'total_users' => User::count(),
            'total_mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'total_dosen' => User::where('role', 'dosen')->count(),
            'total_admin' => User::where('role', 'admin')->count(),
        ];

        // Get system metrics
        $systemMetrics = [
            'memory_usage' => $this->getMemoryUsage(),
            'disk_usage' => $this->getDiskUsage(),
            'server_status' => 'Online',
            'database_status' => $this->checkDatabaseConnection(),
        ];

        // Get course statistics
        $courseStats = [
            'total_courses' => DB::table('courses')->count(),
            'active_courses' => DB::table('courses')->where('status', 'active')->count(),
            'total_schedules' => DB::table('schedules')->count(),
        ];

        return view('admin.monitoring.index', compact(
            'onlineUsers',
            'onlineCount',
            'activeSchedules',
            'userStats',
            'systemMetrics',
            'courseStats'
        ));
    }

    /**
     * Get memory usage percentage
     */
    private function getMemoryUsage()
    {
        try {
            $usedMemory = memory_get_usage(true);
            $totalMemory = $this->getTotalSystemMemory();

            if ($usedMemory && $totalMemory) {
                return round(($usedMemory / $totalMemory) * 100, 2);
            }

            return 'N/A';
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    /**
     * Get total system memory
     */
    private function getTotalSystemMemory()
    {
        // Try different methods to get total memory
        if (extension_loaded('sysinfo')) {
            return phpversion('sysinfo') ? sysinfo('memory_limit') : null;
        }

        // Fallback: get PHP memory limit
        $memoryLimit = ini_get('memory_limit');
        if ($memoryLimit === -1) {
            return 1073741824; // 1GB fallback
        }

        // Convert memory_limit string to bytes
        $memoryLimit = trim($memoryLimit);
        $last = strtolower($memoryLimit[strlen($memoryLimit) - 1]);
        $bytes = (int)$memoryLimit;

        switch ($last) {
            case 'g':
                $bytes *= 1024;
            case 'm':
                $bytes *= 1024;
            case 'k':
                $bytes *= 1024;
        }

        return $bytes ?: 134217728; // 128MB fallback
    }

    /**
     * Get disk usage percentage
     */
    private function getDiskUsage()
    {
        try {
            $totalSpace = disk_total_space('/');
            $freeSpace = disk_free_space('/');

            if ($totalSpace && $freeSpace) {
                $usedSpace = $totalSpace - $freeSpace;
                return round(($usedSpace / $totalSpace) * 100);
            }
        } catch (\Exception $e) {
            //
        }

        return 'N/A';
    }

    /**
     * Check database connection
     */
    private function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return 'Connected';
        } catch (\Exception $e) {
            return 'Error';
        }
    }
}
