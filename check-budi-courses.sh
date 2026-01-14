#!/bin/bash
cd /d/CODING/Laravel/miniSiakad

# Use php artisan with echo to pipe commands to tinker
php << 'PHPEOF'
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

use Illuminate\Database\Capsule\Manager as DB;
use App\Models\User;
use App\Models\Course;
use App\Models\Schedule;

// Get student
$student = User::where('nim', '232505013')->first();
if ($student) {
    echo "✓ Student found: {$student->name} (ID: {$student->id})\n\n";
} else {
    echo "✗ Student not found\n";
    exit;
}

// Find courses from Dr. Budi Santoso
echo "Searching courses...\n";
$courses = Course::all();
echo "Total courses in DB: " . $courses->count() . "\n";
foreach ($courses as $c) {
    echo "- ID: {$c->id}, Name: {$c->name}, Code: {$c->code}, Lecturer: {$c->lecturer_name}\n";
}

echo "\nFiltering for Dr. Budi Santoso...\n";
$budiCourses = $courses->filter(function($c) {
    return stripos($c->lecturer_name, 'budi') !== false;
});

echo "Found: " . $budiCourses->count() . " courses\n";
foreach ($budiCourses as $c) {
    echo "- {$c->name} ({$c->code}) - {$c->lecturer_name}\n";
}

if (!$budiCourses->isEmpty()) {
    echo "\nCreating schedule...\n";
    $course = $budiCourses->first();
    
    $schedule = Schedule::updateOrCreate(
        [
            'user_id' => $student->id,
            'course_code' => $course->code,
        ],
        [
            'course_name' => $course->name,
            'course_code' => $course->code,
            'lecturer' => $course->lecturer_name ?? 'Lecturer',
            'day' => 'Senin',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'room' => 'Ruang ' . $course->code,
            'credits' => 3,
        ]
    );
    
    echo "✓ Schedule created!\n";
    echo "  Student: {$student->name}\n";
    echo "  Course: {$course->name}\n";
    echo "  Lecturer: {$course->lecturer_name}\n";
}
PHPEOF
