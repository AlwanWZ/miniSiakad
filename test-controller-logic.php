<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$user = User::find(13);
if (!$user) {
    die("User 13 not found\n");
}

echo "=== Testing Controller Logic ===\n\n";

$currentSemester = $user->getCurrentSemester();
echo "Current Semester: $currentSemester\n\n";

// Get all KHS records grouped by semester for navigation
$allKhs = $user->studentKhs()
    ->with(['lecturer'])
    ->orderBy('semester')
    ->orderBy('course_code')
    ->get()
    ->groupBy('semester');

echo "All KHS grouped:\n";
var_dump($allKhs);

echo "\n\nAvailable Semesters (keys):\n";
$availableSemesters = array_values($allKhs->keys()->sort()->reverse()->toArray());
var_dump($availableSemesters);

echo "\n\nJSON encoded availableSemesters:\n";
echo json_encode($availableSemesters) . "\n";

echo "\n\nSelected Semester Data:\n";
$khsList = $user->getKhsBySemester($currentSemester);
echo "Count: " . $khsList->count() . "\n";
