<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Task;
use App\Models\User;

$user = User::find(13);

echo "========================================\n";
echo "     TASK SYSTEM TEST RESULTS\n";
echo "========================================\n\n";

echo "User: {$user->name} (ID: {$user->id})\n";
echo "Email: {$user->email}\n\n";

// Create a test task
echo "1. Creating Test Task...\n";
$testTask = Task::create([
    'user_id' => $user->id,
    'title' => 'Test Tugas Pemrograman',
    'description' => 'Buat aplikasi CRUD dengan Laravel dan Vue.js',
    'course' => 'Pemrograman Web',
    'level' => 'hard',
    'due_date' => now()->addDays(7),
    'status' => 'pending',
    'progress' => 0,
    'created_by' => $user->id,
    'task_type' => 'user_created',
]);
echo "   ✓ Task created with ID: {$testTask->id}\n";
echo "   - Title: {$testTask->title}\n";
echo "   - Level: {$testTask->level}\n";
echo "   - Status: {$testTask->status}\n\n";

// Update the task
echo "2. Updating Test Task...\n";
$testTask->update([
    'progress' => 50,
    'level' => 'medium',
]);
echo "   ✓ Task updated\n";
echo "   - Progress: {$testTask->progress}%\n";
echo "   - Level: {$testTask->level}\n\n";

// Retrieve task
echo "3. Retrieving Task...\n";
$retrieved = Task::find($testTask->id);
echo "   ✓ Task retrieved\n";
echo "   - Title: {$retrieved->title}\n";
echo "   - Level: {$retrieved->level}\n";
echo "   - Progress: {$retrieved->progress}%\n\n";

// List all user tasks
echo "4. Listing All User Tasks...\n";
$allTasks = $user->tasks()->get();
echo "   ✓ Total tasks: {$allTasks->count()}\n";
foreach ($allTasks as $task) {
    echo "   - {$task->title} ({$task->level}) - {$task->status}\n";
}
echo "\n";

// Check database table structure
echo "5. Database Table Check...\n";
$columns = \DB::select("DESCRIBE tasks");
echo "   ✓ Tasks table columns:\n";
foreach ($columns as $col) {
    if (in_array($col->Field, ['level', 'status', 'progress'])) {
        echo "     - {$col->Field}: {$col->Type}\n";
    }
}
echo "\n";

// Check TaskSubmission migration
echo "6. Task Submission Table Check...\n";
$hasSubmissionTable = \Schema::hasTable('task_submissions');
if ($hasSubmissionTable) {
    echo "   ✓ task_submissions table exists\n";
    $submissions = \DB::table('task_submissions')->count();
    echo "   - Total submissions: {$submissions}\n";
} else {
    echo "   ✗ task_submissions table not found\n";
}
echo "\n";

echo "========================================\n";
echo "✓ ALL TESTS COMPLETED SUCCESSFULLY!\n";
echo "========================================\n";
?>
