<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Services\KhsService;

$user = User::find(13);
if (!$user) {
    die("User 13 not found\n");
}

echo "=== TESTING API RESPONSE FORMAT ===\n\n";

$khsService = new KhsService();
$semester5Data = $khsService->getKhsBySemester($user->id, 5);

echo "Raw Data Structure:\n";
echo "-------------------\n";
echo "Semester: " . $semester5Data['semester'] . "\n";
echo "IP: " . $semester5Data['ip'] . "\n";
echo "Total Credits: " . $semester5Data['total_credits'] . "\n";
echo "Courses type: " . gettype($semester5Data['courses']) . "\n";
echo "Courses count: " . count($semester5Data['courses']) . "\n";

if (count($semester5Data['courses']) > 0) {
    echo "\n\nFirst Course Object:\n";
    echo "--------------------\n";
    $course = $semester5Data['courses'][0];
    echo "Type: " . gettype($course) . "\n";
    echo "Class: " . get_class($course) . "\n";
    
    echo "\nAttributes:\n";
    if (method_exists($course, 'toArray')) {
        $arr = $course->toArray();
        foreach ($arr as $key => $value) {
            echo "  $key => $value\n";
        }
    } else {
        foreach (get_object_vars($course) as $key => $value) {
            echo "  $key => $value\n";
        }
    }
}

echo "\n\nJSON Encoded Output (What Browser Gets):\n";
echo "=========================================\n";
echo json_encode($semester5Data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
