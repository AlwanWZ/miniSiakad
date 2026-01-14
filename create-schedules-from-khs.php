<?php

// Script to create dummy schedules for KHS semester 5 courses
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\StudentKhs;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;

$user = User::find(13); // Alwan Wildan

if (!$user) {
    echo "User not found\n";
    exit(1);
}

// Get semester 5 courses
$semester5Courses = StudentKhs::where('student_id', $user->id)
    ->where('semester', 5)
    ->get();

if ($semester5Courses->isEmpty()) {
    echo "No courses found in semester 5\n";
    exit(1);
}

// Delete existing schedules for this user
Schedule::where('user_id', $user->id)->delete();

// Time slots
$timeSlots = [
    ['start' => '07:00', 'end' => '08:40', 'slot' => '07:00 - 08:40'],
    ['start' => '09:00', 'end' => '10:40', 'slot' => '09:00 - 10:40'],
    ['start' => '11:00', 'end' => '12:40', 'slot' => '11:00 - 12:40'],
    ['start' => '13:00', 'end' => '14:40', 'slot' => '13:00 - 14:40'],
    ['start' => '15:00', 'end' => '16:40', 'slot' => '15:00 - 16:40']
];

// Days of week
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

// Rooms
$rooms = ['A101', 'A102', 'A201', 'B101', 'B102', 'B201', 'C101'];

// Lecturers
$lecturers = [
    'Dr. Budi Santoso',
    'Prof. Siti Nurhaliza',
    'Dr. Ahmad Wijaya',
    'Dr. Eka Prasetya',
    'Prof. Rini Hastuti'
];

echo "Creating schedules for semester 5 courses...\n";
echo "User: {$user->name} ({$user->email})\n";
echo "Courses found: " . $semester5Courses->count() . "\n\n";

$courseIndex = 0;
$dayIndex = 0;
$timeIndex = 0;

foreach ($semester5Courses as $course) {
    // Distribute courses across days and times
    $day = $days[$dayIndex % 5];
    $time = $timeSlots[$timeIndex % 5];
    $room = $rooms[$courseIndex % count($rooms)];
    $lecturer = $lecturers[$courseIndex % count($lecturers)];

    $schedule = Schedule::create([
        'user_id' => $user->id,
        'course_name' => $course->course_name,
        'course_code' => $course->course_code,
        'day' => $day,
        'start_time' => $time['start'],
        'end_time' => $time['end'],
        'room' => $room,
        'lecturer' => $lecturer,
        'credits' => 3, // Default SKS
        'semester' => 5,
    ]);

    echo "✓ {$course->course_name} ({$course->course_code}) - {$day} {$time['slot']} at {$room}\n";

    $courseIndex++;
    $dayIndex += 2; // Spread courses across different days
    $timeIndex += 1; // Different times
}

echo "\nSchedules created successfully!\n";
?>
