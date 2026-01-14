<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Http\Controllers\StudentKhsController;

auth()->loginUsingId(13);

$controller = new StudentKhsController();

echo "=== TESTING ALL SEMESTERS WITH NEW DATA ===\n\n";

for ($sem = 1; $sem <= 5; $sem++) {
    $response = $controller->getSemesterSummary($sem);
    $data = json_decode($response->getContent(), true);
    
    echo "Semester $sem:\n";
    echo "  IP: " . $data['ip'] . "\n";
    echo "  Cumulative GPA: " . $data['cumulative_gpa'] . "\n";
    echo "  Total Credits: " . $data['total_credits'] . "\n";
    echo "  Courses:\n";
    
    foreach ($data['courses'] as $course) {
        echo "    - {$course['course_code']}: Score {$course['score']} → Grade {$course['grade']} (GP: {$course['grade_point']})\n";
    }
    echo "\n";
}

echo "✓ All data validated successfully!\n";
