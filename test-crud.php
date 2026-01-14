<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Task;

echo "\n=== DATABASE TASK CHECK ===\n";
echo "Total tasks in database: " . Task::count() . "\n\n";

$tasks = Task::orderByDesc('updated_at')->limit(3)->get();

foreach ($tasks as $task) {
    echo "ID: {$task->id}\n";
    echo "Title: {$task->title}\n";
    echo "Status: {$task->status}\n";
    echo "Progress: {$task->progress}%\n";
    echo "Level: {$task->level}\n";
    echo "Updated: {$task->updated_at}\n";
    echo "---\n";
}

echo "\n✅ Database connection working!\n";
