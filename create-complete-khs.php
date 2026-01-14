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

// Grading logic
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

echo "Creating comprehensive KHS data with realistic scores...\n";
echo "========================================================\n\n";

$courses = [
    'TIF-501' => 'Algoritma dan Struktur Data',
    'TIF-502' => 'Pemrograman Dasar C',
    'TIF-503' => 'Matematika Diskrit',
    'TIF-504' => 'Logika Informatika',
    'TIF-505' => 'Kalkulus I',
];

// Semester scores (varied per semester with progressive decline)
$semesterScores = [
    1 => [88, 86, 87, 85, 89],  // Semester 1: High scores (85+ mostly)
    2 => [82, 80, 84, 78, 83],  // Semester 2: 78-84
    3 => [78, 76, 80, 74, 77],  // Semester 3: 74-80
    4 => [76, 72, 75, 70, 74],  // Semester 4: 70-76
    5 => [74, 71, 73, 68, 72],  // Semester 5: 68-74
];

// First delete all existing
StudentKhs::where('student_id', $user->id)->delete();
echo "Cleared existing KHS data\n\n";

$createdCount = 0;
foreach ($semesterScores as $semester => $scores) {
    $courseIndex = 0;
    foreach ($courses as $courseCode => $courseName) {
        $score = $scores[$courseIndex];
        $grade = scoreToGrade($score);
        $gradePoint = scoreToGradePoint($score);
        
        StudentKhs::create([
            'student_id' => $user->id,
            'semester' => $semester,
            'course_code' => $courseCode,
            'course_name' => $courseName,
            'credit' => 3 + ($courseIndex === 2 ? 1 : 0), // TIF-503 has 4 credits
            'score' => $score,
            'grade' => $grade,
            'grade_point' => $gradePoint,
            'status' => 'active',
        ]);
        
        echo "✓ Created: Sem $semester - $courseCode: Score $score → Grade $grade (GP: " . number_format($gradePoint, 2) . ")\n";
        $createdCount++;
        $courseIndex++;
    }
}

echo "\n✓ Created $createdCount KHS records!\n";

// Display detailed summary
echo "\n\nDetailed Semester Summary:\n";
echo "==========================\n";
for ($sem = 1; $sem <= 5; $sem++) {
    $khs = $user->studentKhs()->where('semester', $sem)->get();
    $totalScore = $khs->sum('score');
    $avgScore = $khs->avg('score');
    $totalCredits = $khs->sum('credit');
    $totalGradePoints = $khs->sum(function($item) {
        return $item->grade_point * $item->credit;
    });
    $ip = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0;
    
    echo "\nSemester $sem:\n";
    echo "  - Avg Score: " . number_format($avgScore, 2) . "\n";
    echo "  - Total SKS: $totalCredits\n";
    echo "  - IP: $ip\n";
    echo "  - Courses:\n";
    foreach ($khs as $course) {
        echo "    • " . $course->course_code . " ({$course->grade}): Score {$course->score}, GP {$course->grade_point}, Credit {$course->credit}\n";
    }
}

// Calculate cumulative
echo "\n\nCumulative Summary:\n";
echo "===================\n";
$allKhs = $user->studentKhs()->get();
$totalAllCredits = $allKhs->sum('credit');
$totalAllGradePoints = $allKhs->sum(function($item) {
    return $item->grade_point * $item->credit;
});
$cumulativeGPA = $totalAllCredits > 0 ? round($totalAllGradePoints / $totalAllCredits, 2) : 0;

echo "Total SKS Completed: $totalAllCredits\n";
echo "Cumulative GPA: " . number_format($cumulativeGPA, 2) . "\n";
