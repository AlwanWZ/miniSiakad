<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\StudentKhs;

// Get logged in user (if any) or get mahasiswa user
$user = User::where('role', 'mahasiswa')->first();

if (!$user) {
    echo "❌ No mahasiswa user found\n";
    exit(1);
}

echo "👤 Creating KHS data for: " . $user->name . " (ID: " . $user->id . ")\n";
echo "---\n\n";

// Check existing data
$existingCount = $user->studentKhs()->count();
echo "Existing KHS records: " . $existingCount . "\n";

if ($existingCount > 0) {
    echo "Cleaning up old data...\n";
    $user->studentKhs()->delete();
}

// Course templates for variation
$courseTemplates = [
    [
        'code' => 'TIF-X01',
        'name' => 'Algoritma dan Struktur Data',
        'credits' => 3,
        'baseGp' => 3.8,
    ],
    [
        'code' => 'TIF-X02',
        'name' => 'Pemrograman Dasar C',
        'credits' => 3,
        'baseGp' => 3.5,
    ],
    [
        'code' => 'TIF-X03',
        'name' => 'Matematika Diskrit',
        'credits' => 4,
        'baseGp' => 3.6,
    ],
    [
        'code' => 'TIF-X04',
        'name' => 'Logika Informatika',
        'credits' => 3,
        'baseGp' => 3.2,
    ],
    [
        'code' => 'TIF-X05',
        'name' => 'Kalkulus I',
        'credits' => 3,
        'baseGp' => 3.6,
    ],
];

// Create data for semesters 1-5
for ($semester = 1; $semester <= 5; $semester++) {
    echo "📚 Creating Semester $semester data...\n";
    
    foreach ($courseTemplates as $course) {
        // Adjust grade point per semester
        $adjustment = ($semester - 1) * 0.1;
        $gp = max(1.0, min(4.0, $course['baseGp'] - $adjustment));
        
        // Determine grade based on GP
        if ($gp >= 3.7) $grade = 'A';
        elseif ($gp >= 3.3) $grade = 'A-';
        elseif ($gp >= 3.0) $grade = 'B+';
        elseif ($gp >= 2.7) $grade = 'B';
        elseif ($gp >= 2.3) $grade = 'B-';
        elseif ($gp >= 2.0) $grade = 'C+';
        elseif ($gp >= 1.7) $grade = 'C';
        elseif ($gp >= 1.3) $grade = 'D';
        else $grade = 'E';
        
        $code = str_replace('X', $semester, $course['code']);
        
        StudentKhs::create([
            'student_id' => $user->id,
            'semester' => $semester,
            'course_code' => $code,
            'course_name' => $course['name'],
            'credit' => $course['credits'],
            'grade_point' => round($gp, 2),
            'grade' => $grade,
        ]);
        
        echo "  ✓ $code - {$course['name']} ($grade)\n";
    }
}

echo "\n✅ KHS data created successfully!\n";

// Verify
$totalRecords = $user->studentKhs()->count();
echo "\nVerification:\n";
echo "Total KHS records: " . $totalRecords . "\n";

$semesters = $user->studentKhs()
    ->distinct('semester')
    ->pluck('semester')
    ->sort()
    ->reverse();

echo "Available semesters: " . implode(', ', $semesters->toArray()) . "\n";

foreach ($semesters as $sem) {
    $count = $user->studentKhs()->where('semester', $sem)->count();
    $avgGp = round($user->studentKhs()
        ->where('semester', $sem)
        ->avg('grade_point'), 2);
    echo "  • Semester $sem: $count courses (Avg GP: $avgGp)\n";
}
