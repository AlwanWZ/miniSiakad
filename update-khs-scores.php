<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\StudentKhs;
use App\Models\User;

$user = User::find(13);
if (!$user) {
    die("User not found\n");
}

// Grading logic: score -> grade_point
function scoreToGrade($score) {
    if ($score >= 85) return 'A';
    if ($score >= 80) return 'A-';
    if ($score >= 75) return 'B+';
    if ($score >= 70) return 'B';
    if ($score >= 65) return 'B-';
    if ($score >= 60) return 'C+';
    if ($score >= 55) return 'C';
    if ($score >= 50) return 'C-';
    return 'D';
}

function scoreToGradePoint($score) {
    if ($score >= 85) return 4.00;
    if ($score >= 80) return 3.70;
    if ($score >= 75) return 3.30;
    if ($score >= 70) return 3.00;
    if ($score >= 65) return 2.70;
    if ($score >= 60) return 2.30;
    if ($score >= 55) return 2.00;
    if ($score >= 50) return 1.70;
    return 0.00;
}

echo "Updating KHS with realistic scores and grades...\n";
echo "================================================\n\n";

$courses = [
    'TIF-501' => 'Algoritma dan Struktur Data',
    'TIF-502' => 'Pemrograman Dasar C',
    'TIF-503' => 'Matematika Diskrit',
    'TIF-504' => 'Logika Informatika',
    'TIF-505' => 'Kalkulus I',
];

// Semester scores (varied per semester)
$semesterScores = [
    1 => [88, 86, 87, 85, 89],  // Semester 1: 85+ mostly (A's)
    2 => [82, 80, 84, 78, 83],  // Semester 2: 78-84 (A-, B+)
    3 => [78, 76, 80, 74, 77],  // Semester 3: 74-80 (B+, B)
    4 => [76, 72, 75, 70, 74],  // Semester 4: 70-76 (B, B-, C+)
    5 => [74, 71, 73, 68, 72],  // Semester 5: 68-74 (B-, C+)
];

foreach ($semesterScores as $semester => $scores) {
    $courseIndex = 0;
    foreach ($courses as $courseCode => $courseName) {
        $score = $scores[$courseIndex];
        $grade = scoreToGrade($score);
        $gradePoint = scoreToGradePoint($score);
        
        // Update or create KHS record
        $khs = StudentKhs::where('student_id', $user->id)
            ->where('semester', $semester)
            ->where('course_code', $courseCode)
            ->first();
        
        if ($khs) {
            $khs->update([
                'score' => $score,
                'grade' => $grade,
                'grade_point' => $gradePoint,
            ]);
            echo "✓ Updated: Sem $semester - $courseCode: Score $score → Grade $grade (GP: $gradePoint)\n";
        } else {
            echo "✗ Not found: Sem $semester - $courseCode\n";
        }
        
        $courseIndex++;
    }
}

echo "\n✓ All KHS data updated with realistic scores and grades!\n";

// Display summary
echo "\n\nSemester Summary:\n";
echo "=================\n";
for ($sem = 1; $sem <= 5; $sem++) {
    $khs = $user->studentKhs()->where('semester', $sem)->get();
    $avgScore = $khs->avg('score');
    $avgGradePoint = $khs->avg('grade_point');
    echo "Semester $sem: Avg Score: " . number_format($avgScore, 2) . " | Avg IP: " . number_format($avgGradePoint, 2) . "\n";
}
