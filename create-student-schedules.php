<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Schedule;
use App\Models\User;
use App\Models\Course;

echo "\n=== CREATING SCHEDULES FOR STUDENT ===\n";

$student = User::where('role', 'mahasiswa')->first();
if (!$student) {
    echo "No student found\n";
    exit;
}

$courses = Course::limit(3)->get();

if ($courses->isEmpty()) {
    echo "No courses found\n";
    exit;
}

// Create schedules for the student
foreach ($courses as $course) {
    Schedule::updateOrCreate([
        'user_id' => $student->id,
        'course_code' => $course->code,
    ], [
        'course_name' => $course->name,
        'course_code' => $course->code,
        'lecturer' => $course->lecturer_name ?? 'Lecturer',
        'day' => 'Senin',
        'start_time' => '08:00',
        'end_time' => '10:00',
        'room' => 'Room ' . $course->code,
        'credits' => 3,
    ]);
    echo "✓ Created schedule: {$course->name} ({$course->code})\n";
}

// Now check if dosen tasks appear
echo "\n=== VERIFICATION ===\n";
$dosenTasks = $student->assignedDosenTasks();
echo "Assigned Dosen Tasks: " . $dosenTasks->count() . "\n";
foreach ($dosenTasks as $task) {
    echo "- {$task->title}\n";
}

echo "\n✅ Done!\n";
