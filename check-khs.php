<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\StudentKhs;

// Check current user (Mahasiswa)
$user = User::where('role', 'mahasiswa')->first();
if (!$user) {
    echo "❌ No mahasiswa user found\n";
    exit(1);
}

echo "📊 Checking KHS data for: " . $user->name . " (ID: " . $user->id . ")\n";
echo "---\n";

$khsCount = $user->studentKhs()->count();
echo "✓ Total KHS Records: " . $khsCount . "\n";

if ($khsCount === 0) {
    echo "\n❌ No KHS data! Creating test data...\n";
    
    // Create test data for semesters 1-5
    $courses = [
        [
            'code' => 'MTK101',
            'name' => 'Kalkulus I',
            'credits' => 3,
            'grade_point' => 4.0,
            'grade' => 'A',
        ],
        [
            'code' => 'MTK102',
            'name' => 'Aljabar Linear',
            'credits' => 3,
            'grade_point' => 3.5,
            'grade' => 'B+',
        ],
        [
            'code' => 'FIS101',
            'name' => 'Fisika Dasar I',
            'credits' => 4,
            'grade_point' => 3.8,
            'grade' => 'A-',
        ],
        [
            'code' => 'PRG101',
            'name' => 'Pemrograman Dasar',
            'credits' => 3,
            'grade_point' => 3.9,
            'grade' => 'A-',
        ],
        [
            'code' => 'ENG101',
            'name' => 'Bahasa Inggris',
            'credits' => 2,
            'grade_point' => 3.6,
            'grade' => 'B+',
        ],
    ];
    
    for ($semester = 1; $semester <= 5; $semester++) {
        foreach ($courses as $i => $course) {
            // Adjust grade slightly per semester for variation
            $adjustment = (5 - $semester) * 0.1;
            $gp = max(1.0, min(4.0, $course['grade_point'] - $adjustment));
            $grades = ['E', 'D', 'C', 'B-', 'B', 'B+', 'A-', 'A'];
            $gradeIndex = min(7, (int)($gp * 2));
            $grade = $grades[$gradeIndex];
            
            StudentKhs::create([
                'user_id' => $user->id,
                'semester' => $semester,
                'course_code' => $course['code'],
                'course_name' => $course['name'],
                'credit' => $course['credits'],
                'grade_point' => $gp,
                'grade' => $grade,
            ]);
            
            echo "  ✓ Semester $semester: {$course['code']} ({$course['name']}) - Grade: $grade\n";
        }
    }
    
    echo "\n✅ Test data created successfully!\n";
} else {
    echo "\n✅ KHS data exists!\n";
    
    $semesters = $user->studentKhs()
        ->distinct()
        ->pluck('semester')
        ->sort()
        ->reverse()
        ->values();
    
    echo "\nAvailable Semesters:\n";
    foreach ($semesters as $sem) {
        $count = $user->studentKhs()->where('semester', $sem)->count();
        echo "  • Semester $sem: $count courses\n";
    }
}
