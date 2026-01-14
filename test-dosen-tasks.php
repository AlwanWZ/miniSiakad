<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Task;
use App\Models\DosenTask;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Course;

echo "\n=== DEBUGGING DOSEN TASKS ===\n";

// Check if there are any DosenTask records
echo "\n1. DosenTask Count: " . DosenTask::count() . "\n";
if (DosenTask::count() > 0) {
    $dosenTasks = DosenTask::take(3)->get();
    foreach ($dosenTasks as $task) {
        echo "   - ID: {$task->id}, Title: {$task->title}, Course ID: {$task->course_id}\n";
    }
}

// Check student's schedules
$student = User::where('role', 'mahasiswa')->first();
if ($student) {
    echo "\n2. Student: {$student->name} (ID: {$student->id})\n";
    $schedules = $student->schedules()->get();
    echo "   Schedule Count: " . $schedules->count() . "\n";
    foreach ($schedules->take(3) as $sched) {
        echo "   - Course Code: {$sched->course_code}, Course Name: {$sched->course}\n";
    }
    
    // Test the assignedDosenTasks method
    echo "\n3. Assigned Dosen Tasks: " . $student->assignedDosenTasks()->count() . "\n";
}

// Check Course table
echo "\n4. Course Count: " . Course::count() . "\n";
if (Course::count() > 0) {
    $courses = Course::take(3)->get();
    foreach ($courses as $course) {
        echo "   - ID: {$course->id}, Name: {$course->name}, Code: {$course->code}\n";
    }
}

echo "\n";
