<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Storage;

// Create a Firestore-like JSON structure to simulate Firestore data
// This will be stored as reference data

$mahasiswaUsers = User::where('role', 'mahasiswa')->get();

echo "📚 Preparing KHS data for Firestore storage...\n";
echo "Total users: " . $mahasiswaUsers->count() . "\n\n";

$allKhsData = [];

foreach ($mahasiswaUsers as $user) {
    echo "Processing: {$user->name} (NIM: {$user->nim})...\n";
    
    try {
        // Get all KHS records
        $khsRecords = $user->studentKhs()
            ->orderBy('semester')
            ->orderBy('course_code')
            ->get()
            ->groupBy('semester');
        
        if ($khsRecords->isEmpty()) {
            echo "  ⚠️ No KHS records found\n";
            continue;
        }
        
        // Build semester data
        $totalCredits = 0;
        $totalGradePoints = 0;
        $semesterData = [];
        
        foreach ($khsRecords as $semNum => $courses) {
            $courseList = [];
            $semesterGradePoints = 0;
            $semesterCredits = 0;
            
            foreach ($courses as $course) {
                $courseList[] = [
                    'code' => $course->course_code,
                    'name' => $course->course_name,
                    'credits' => (int)$course->credit,
                    'grade_point' => (float)$course->grade_point,
                    'grade' => $course->grade,
                ];
                
                $semesterGradePoints += ($course->grade_point * $course->credit);
                $semesterCredits += $course->credit;
                $totalGradePoints += ($course->grade_point * $course->credit);
                $totalCredits += $course->credit;
            }
            
            $ip = $semesterCredits > 0 ? round($semesterGradePoints / $semesterCredits, 2) : 0;
            
            $semesterData[] = [
                'semester' => (int)$semNum,
                'courses' => $courseList,
                'ip' => $ip,
                'credits' => $semesterCredits,
            ];
        }
        
        $cumulativeGpa = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0;
        
        $khsData = [
            'nim' => $user->nim,
            'name' => $user->name,
            'cumulative_gpa' => $cumulativeGpa,
            'total_credits' => $totalCredits,
            'semesters' => $semesterData,
            'last_updated' => now()->toIso8601String(),
        ];
        
        $allKhsData[$user->nim] = $khsData;
        
        echo "  ✅ Data prepared\n";
        echo "     IP: $cumulativeGpa | Credits: $totalCredits\n";
        
    } catch (Exception $e) {
        echo "  ❌ Error: " . $e->getMessage() . "\n";
    }
}

// Save as JSON file (simulating Firestore structure)
try {
    Storage::disk('local')->put('firestore-backup/khs-data.json', json_encode($allKhsData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    echo "\n✅ KHS data saved to storage/firestore-backup/khs-data.json\n";
} catch (Exception $e) {
    echo "\n⚠️ Could not save backup: " . $e->getMessage() . "\n";
}

echo "\nTotal users processed: " . count($allKhsData) . "\n\n";

// Try to sync to Firestore if credentials available
try {
    $credentialsPath = storage_path('app/firebase/firebase-credentials.json');
    if (file_exists($credentialsPath)) {
        echo "🔥 Firebase credentials found! Attempting to sync to Firestore...\n\n";
        
        $firestoreService = new \App\Services\FirestoreRestService();
        $syncCount = 0;
        
        foreach ($allKhsData as $nim => $khsData) {
            try {
                $result = $firestoreService->saveKhs($nim, $khsData);
                if ($result) {
                    echo "✅ Synced: $nim\n";
                    $syncCount++;
                } else {
                    echo "❌ Failed: $nim\n";
                }
            } catch (Exception $e) {
                echo "❌ Error syncing $nim: " . $e->getMessage() . "\n";
            }
        }
        
        echo "\n✅ Sync complete: $syncCount users synced to Firestore\n";
    } else {
        echo "⚠️ Firebase credentials not found\n";
        echo "To sync to Firestore, place credentials at: storage/app/firebase/firebase-credentials.json\n";
        echo "Then run this script again.\n\n";
        echo "For now, data is available in storage/firestore-backup/khs-data.json\n";
    }
} catch (Exception $e) {
    echo "⚠️ Firestore sync skipped: " . $e->getMessage() . "\n";
}
