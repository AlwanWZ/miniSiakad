<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the main dashboard
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get announcements for user based on their role
        $announcements = Announcement::query()
            ->where(function ($query) {
                $query->where('target_role', 'all')
                      ->orWhere('target_role', auth()->user()->role);
            })
            ->where('start_date', '<=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', now()->toDateString());
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('announcements'));
    }
}
