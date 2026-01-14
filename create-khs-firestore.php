<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Kreait\Firebase\Factory;
use Google\Cloud\Firestore\FirestoreClient;

// Initialize Firestore
try {
    $credentialsPath = storage_path('app/firebase/firebase-credentials.json');
    
    if (!file_exists($credentialsPath)) {
        echo "❌ Firebase credentials not found at: $credentialsPath\n";
        echo "Creating mock Firestore data structure instead...\n";
        $useFirestore = false;
    } else {
        $firestore = new FirestoreClient([
            'keyFilePath' => $credentialsPath,
        ]);
        $useFirestore = true;
        echo "✓ Connected to Firestore\n";
    }
} catch (Exception $e) {
    echo "⚠️ Firestore connection failed: " . $e->getMessage() . "\n";
    $useFirestore = false;
}

// Get mahasiswa user
$user = User::where('role', 'mahasiswa')->first();
echo "\n👤 User: " . $user->name . " (NIM: " . $user->nim . ")\n";
echo "---\n\n";

// KHS structure
$khsData = [
    'nim' => $user->nim,
    'name' => $user->name,
    'cumulative_gpa' => 0,
    'total_credits' => 0,
    'semesters' => [],
];

$totalGradePoints = 0;
$totalAllCredits = 0;

// Create data for semesters 1-5
$courses = [
    [
        'code' => 'TIF-101',
        'name' => 'Algoritma dan Struktur Data',
        'credits' => 3,
        'grade_point' => 3.8,
        'grade' => 'A-',
    ],
    [
        'code' => 'TIF-102',
        'name' => 'Pemrograman Dasar C',
        'credits' => 3,
        'grade_point' => 3.5,
        'grade' => 'B+',
    ],
    [
        'code' => 'TIF-103',
        'name' => 'Matematika Diskrit',
        'credits' => 4,
        'grade_point' => 3.6,
        'grade' => 'B+',
    ],
    [
        'code' => 'TIF-104',
        'name' => 'Logika Informatika',
        'credits' => 3,
        'grade_point' => 3.2,
        'grade' => 'B',
    ],
    [
        'code' => 'TIF-105',
        'name' => 'Kalkulus I',
        'credits' => 3,
        'grade_point' => 3.6,
        'grade' => 'B+',
    ],
];

for ($semester = 1; $semester <= 5; $semester++) {
    echo "📚 Processing Semester $semester...\n";
    
    $semesterData = [
        'semester' => $semester,
        'courses' => [],
        'ip' => 0,
        'credits' => 0,
    ];
    
    $semesterGradePoints = 0;
    $semesterCredits = 0;
    
    foreach ($courses as $i => $course) {
        // Adjust grade slightly per semester for variation
        $adjustment = ($semester - 1) * 0.08;
        $gp = max(1.0, min(4.0, $course['grade_point'] - $adjustment));
        
        // Determine grade based on gp
        $gradeMap = [
            ['gp' => 4.0, 'grade' => 'A', 'sym' => 'A'],
            ['gp' => 3.7, 'grade' => 'A-', 'sym' => 'A'],
            ['gp' => 3.3, 'grade' => 'B+', 'sym' => 'B'],
            ['gp' => 3.0, 'grade' => 'B', 'sym' => 'B'],
            ['gp' => 2.7, 'grade' => 'B-', 'sym' => 'B'],
            ['gp' => 2.3, 'grade' => 'C+', 'sym' => 'C'],
            ['gp' => 2.0, 'grade' => 'C', 'sym' => 'C'],
            ['gp' => 1.3, 'grade' => 'D', 'sym' => 'D'],
            ['gp' => 1.0, 'grade' => 'E', 'sym' => 'E'],
        ];
        
        $grade = 'E';
        foreach ($gradeMap as $map) {
            if ($gp >= $map['gp']) {
                $grade = $map['grade'];
                break;
            }
        }
        
        $courseData = [
            'code' => $course['code'],
            'name' => $course['name'],
            'credits' => $course['credits'],
            'grade_point' => round($gp, 2),
            'grade' => $grade,
        ];
        
        $semesterData['courses'][] = $courseData;
        
        $semesterGradePoints += ($gp * $course['credits']);
        $semesterCredits += $course['credits'];
        $totalGradePoints += ($gp * $course['credits']);
        $totalAllCredits += $course['credits'];
        
        echo "  ✓ " . $course['code'] . " - " . $grade . " (GP: " . round($gp, 2) . ")\n";
    }
    
    // Calculate IP for semester
    if ($semesterCredits > 0) {
        $semesterData['ip'] = round($semesterGradePoints / $semesterCredits, 2);
        $semesterData['credits'] = $semesterCredits;
    }
    
    $khsData['semesters'][] = $semesterData;
    echo "  📊 Semester IP: " . $semesterData['ip'] . " | Credits: " . $semesterCredits . "\n\n";
}

// Calculate cumulative GPA
if ($totalAllCredits > 0) {
    $khsData['cumulative_gpa'] = round($totalGradePoints / $totalAllCredits, 2);
    $khsData['total_credits'] = $totalAllCredits;
}

echo "=== SUMMARY ===\n";
echo "Cumulative GPA: " . $khsData['cumulative_gpa'] . "\n";
echo "Total Credits: " . $khsData['total_credits'] . "\n";
echo "---\n\n";

// Save to Firestore if available
if ($useFirestore) {
    try {
        $ref = $firestore->collection('students')->document($user->nim)->collection('khs')->document('data');
        $ref->set($khsData);
        echo "✅ Saved to Firestore: students/{$user->nim}/khs/data\n";
    } catch (Exception $e) {
        echo "❌ Failed to save to Firestore: " . $e->getMessage() . "\n";
    }
} else {
    echo "⚠️ Firestore not available - data structure created but not saved\n";
    echo "📋 Sample JSON structure:\n";
    echo json_encode($khsData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
}
