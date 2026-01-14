<?php
require_once 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use App\Models\User;

$user = User::find(3);
echo "👤 Student: {$user->name} (ID: {$user->id})\n\n";

echo "📚 Schedules:\n";
$schedules = $user->schedules;
echo "   Total: {$schedules->count()}\n";
foreach ($schedules as $s) {
    echo "   - {$s->course_name} ({$s->course_code})\n";
}

echo "\n📋 Assigned Dosen Tasks:\n";
$tasks = $user->assignedDosenTasks();
echo "   Total: {$tasks->count()}\n";
foreach ($tasks as $task) {
    echo "   - {$task->title}\n";
}

echo "\n✅ Status: Mahasiswa sekarang BISA melihat {$tasks->count()} tugas dari dosen!\n";
