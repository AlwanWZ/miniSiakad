<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Services\FirestoreRestService;

// Initialize Firestore service
$firestoreService = new FirestoreRestService();

// Get mahasiswa users
$mahasiswaUsers = User::where('role', 'mahasiswa')->get();

echo "📚 Syncing KHS data to Firestore...\n";
echo "Total users to sync: " . $mahasiswaUsers->count() . "\n\n";

$successCount = 0;
$errorCount = 0;

foreach ($mahasiswaUsers as $user) {
    echo "Processing: {$user->name} (NIM: {$user->nim})...\n";
    
    try {
        // Get all KHS records for this user
        $khsRecords = $user->studentKhs()
            ->orderBy('semester')
            ->orderBy('course_code')
            ->get();
        
        if ($khsRecords->isEmpty()) {
            echo "  ⚠️ No KHS records found\n";
            continue;
        }
        
        // Group by semester
        $semesters = [];
        foreach ($khsRecords as $record) {
            if (!isset($semesters[$record->semester])) {
                $semesters[$record->semester] = [];
            }
            
            $semesters[$record->semester][] = [
                'code' => $record->course_code,
                'name' => $record->course_name,
                'credits' => (int)$record->credit,
                'grade_point' => (float)$record->grade_point,
                'grade' => $record->grade,
            ];
        }
        
        // Calculate statistics
        $totalCredits = 0;
        $totalGradePoints = 0;
        $semesterData = [];
        
        foreach ($semesters as $semNum => $courses) {
            $semesterGradePoints = 0;
            $semesterCredits = 0;
            
            foreach ($courses as $course) {
                $semesterGradePoints += ($course['grade_point'] * $course['credits']);
                $semesterCredits += $course['credits'];
                $totalGradePoints += ($course['grade_point'] * $course['credits']);
                $totalCredits += $course['credits'];
            }
            
            $ip = $semesterCredits > 0 ? round($semesterGradePoints / $semesterCredits, 2) : 0;
            
            $semesterData[] = [
                'semester' => (int)$semNum,
                'courses' => $courses,
                'ip' => $ip,
                'credits' => $semesterCredits,
            ];
        }
        
        // Calculate cumulative GPA
        $cumulativeGpa = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0;
        
        // Prepare data structure for Firestore
        $khsData = [
            'nim' => $user->nim,
            'name' => $user->name,
            'cumulative_gpa' => $cumulativeGpa,
            'total_credits' => $totalCredits,
            'semesters' => $semesterData,
            'last_updated' => now()->toIso8601String(),
        ];
        
        // Save to Firestore
        $result = $firestoreService->saveKhs($user->nim, $khsData);
        
        if ($result) {
            echo "  ✅ Synced successfully\n";
            echo "     IP: $cumulativeGpa | Credits: $totalCredits\n";
            $successCount++;
        } else {
            echo "  ❌ Failed to sync\n";
            $errorCount++;
        }
        
    } catch (Exception $e) {
        echo "  ❌ Error: " . $e->getMessage() . "\n";
        $errorCount++;
    }
}

echo "\n=== SYNC SUMMARY ===\n";
echo "✅ Success: $successCount\n";
echo "❌ Failed: $errorCount\n";
echo "Total: " . ($successCount + $errorCount) . "\n";
