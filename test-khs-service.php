<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Services\KhsService;

$user = User::find(13);
echo "User: " . $user->name . " (ID: 13)\n\n";

$khsService = new KhsService();

echo "=== Testing KhsService::getKhsBySemester ===\n";
for ($sem = 1; $sem <= 5; $sem++) {
    echo "\nSemester $sem:\n";
    $data = $khsService->getKhsBySemester(13, $sem);
    
    echo "  IP: " . $data['ip'] . "\n";
    echo "  Total Credits: " . $data['total_credits'] . "\n";
    echo "  Courses: " . count($data['courses']) . "\n";
    
    if (count($data['courses']) > 0) {
        foreach ($data['courses'] as $course) {
            $code = $course->course_code ?? 'N/A';
            $grade = $course->grade ?? 'N/A';
            echo "    - $code ($grade)\n";
        }
    }
}

echo "\n\n=== Testing KhsService::getAllKhs ===\n";
$allData = $khsService->getAllKhs(13);
echo "Cumulative GPA: " . $allData['cumulative_gpa'] . "\n";
echo "Total Credits: " . $allData['total_credits'] . "\n";
echo "Semesters: " . count($allData['semesters']) . "\n";
foreach ($allData['semesters'] as $sem) {
    echo "  - Semester {$sem['semester']}: IP {$sem['ip']}, Credits {$sem['credits']}\n";
}
