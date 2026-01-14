<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\StudentKhs;

// Get mahasiswa user
$user = User::where('role', 'mahasiswa')->first();
echo "👤 User: " . $user->name . " (ID: " . $user->id . ")\n\n";

// Test getSemesterSummary logic (like API returns)
for ($sem = 1; $sem <= 5; $sem++) {
    echo "=== Semester $sem ===\n";
    
    $khs = $user->getKhsBySemester($sem);
    
    echo "Total courses: " . $khs->count() . "\n";
    
    if ($khs->count() === 0) {
        echo "❌ NO DATA\n";
    } else {
        echo "✓ Data exists:\n";
        foreach ($khs as $course) {
            echo "  - " . $course->course_code . " (" . $course->grade . ")\n";
        }
    }
    
    // Calculate totals like getSemesterSummary does
    $totalCredits = 0;
    $totalGradePoints = 0;
    foreach ($khs as $record) {
        $totalCredits += $record->credit;
        $totalGradePoints += ($record->grade_point * $record->credit);
    }
    $ip = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0.00;
    
    echo "IP: " . $ip . "\n";
    echo "Total Credits: " . $totalCredits . "\n\n";
}
