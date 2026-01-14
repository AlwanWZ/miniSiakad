<?php
// Setup Laravel application
define('LARAVEL_START', microtime(true));

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Now we can use models
use App\Models\User;
use App\Models\Course;
use App\Models\Schedule;

// Cari mahasiswa berdasarkan NIM
$student = User::where('nim', '232505013')->first();
if (!$student) {
    echo "❌ Mahasiswa dengan NIM 232505013 tidak ditemukan\n";
    exit;
}

echo "👤 Student: {$student->name} (ID: {$student->id})\n\n";

// Cari course dari Dr. Budi Santoso
echo "📚 Searching courses taught by Dr. Budi Santoso...\n";
$courses = Course::whereRaw('LOWER(lecturer_name) LIKE ?', ['%budi santoso%'])->get();

if ($courses->isEmpty()) {
    echo "❌ Tidak ada course dari Dr. Budi Santoso\n";
    exit;
}

echo "Found " . $courses->count() . " courses:\n";
foreach ($courses as $c) {
    echo "- ID: {$c->id}, Name: {$c->name} (Code: {$c->code})\n";
}

// Create schedule for student pada course pertama
echo "\n📝 Creating schedule...\n";
$course = $courses->first();

$schedule = Schedule::updateOrCreate([
    'user_id' => $student->id,
    'course_code' => $course->code,
], [
    'course_name' => $course->name,
    'course_code' => $course->code,
    'lecturer' => $course->lecturer_name ?? 'Dr. Budi Santoso',
    'day' => 'Senin',
    'start_time' => '10:00',
    'end_time' => '12:00',
    'room' => 'Ruang ' . $course->code,
    'credits' => 3,
]);

echo "✓ Schedule created successfully!\n";
echo "  - Student: {$student->name}\n";
echo "  - Course: {$course->name} ({$course->code})\n";
echo "  - Lecturer: {$course->lecturer_name}\n";

// Verify dosen tasks now show
echo "\n📋 Assigned Dosen Tasks:\n";
$tasks = $student->assignedDosenTasks();
echo "Total: " . $tasks->count() . "\n";
foreach ($tasks as $task) {
    echo "- {$task->title}\n";
}

echo "\n✅ Done! Mahasiswa sekarang bisa melihat tugas dari Dr. Budi Santoso\n";
