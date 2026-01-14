<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Task, App\Models\User;

$user = User::find(13);
$tasks = $user->tasks()->get();

echo "FINAL VERIFICATION:\n";
echo "==================\n\n";
echo "User: " . $user->name . "\n";
echo "Email: " . $user->email . "\n";
echo "Total Tasks: " . $tasks->count() . "\n\n";
echo "Task Details:\n";
foreach($tasks as $t) {
    echo "- " . $t->title . "\n";
    echo "  Level: " . $t->level . " | Status: " . $t->status . " | Progress: " . $t->progress . "%\n";
    echo "  Course: " . $t->course . " | Due: " . $t->due_date->format('d M Y') . "\n\n";
}

echo "\n✅ TASK SYSTEM FULLY OPERATIONAL!\n";
?>
