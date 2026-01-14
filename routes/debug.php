<?php

use Illuminate\Support\Facades\Route;
use App\Models\Announcement;
use Illuminate\Support\Facades\DB;

// Debug: Check announcements
Route::get('/debug/announcements', function () {
    // All announcements
    $all = Announcement::all();
    echo "<h2>All Announcements: " . count($all) . "</h2>";
    foreach ($all as $a) {
        echo "ID: {$a->id} | Title: {$a->title} | Status: {$a->status} | Target: {$a->target_role} | Start: {$a->start_date} | End: {$a->end_date}<br>";
    }
    
    echo "<hr>";
    
    // Published only
    $published = Announcement::where('status', 'published')->get();
    echo "<h2>Published: " . count($published) . "</h2>";
    foreach ($published as $a) {
        echo "ID: {$a->id} | Title: {$a->title} | Status: {$a->status}<br>";
    }
    
    echo "<hr>";
    
    // Active
    $active = Announcement::active()->get();
    echo "<h2>Active: " . count($active) . "</h2>";
    foreach ($active as $a) {
        echo "ID: {$a->id} | Title: {$a->title} | Start: {$a->start_date} | End: {$a->end_date}<br>";
    }
    
    echo "<hr>";
    
    // By role mahasiswa
    $byRole = Announcement::active()->byRole('mahasiswa')->get();
    echo "<h2>By Role (Mahasiswa): " . count($byRole) . "</h2>";
    foreach ($byRole as $a) {
        echo "ID: {$a->id} | Title: {$a->title} | Target: {$a->target_role}<br>";
    }
    
    echo "<hr>";
    
    // Check NOW
    echo "<h2>Current Time: " . now() . "</h2>";
});
