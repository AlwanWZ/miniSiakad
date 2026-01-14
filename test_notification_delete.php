<?php

/**
 * Test Notification Delete Operations
 * Run via PHP CLI: php test_notification_delete.php
 */

// Load Laravel app
require_once __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

// Test the notification deletion
use App\Models\Notification;
use App\Models\User;

echo "\n=== NOTIFICATION DELETE TEST ===\n\n";

// Get first user
$user = User::first();
if (!$user) {
    echo "❌ No users found in database\n";
    exit(1);
}

echo "📌 Testing with user: {$user->id} ({$user->name})\n";

// Get or create test notification
$notification = $user->notifications()->first();
if (!$notification) {
    echo "⚠️  No notifications found for this user. Creating one...\n";
    $notification = $user->notifications()->create([
        'type' => 'test',
        'title' => 'Test Notification',
        'message' => 'This is a test notification for deletion',
        'from' => 'System',
        'read' => false
    ]);
    echo "✓ Created notification ID: {$notification->id}\n";
} else {
    echo "📋 Found notification ID: {$notification->id} - {$notification->title}\n";
}

// Test deletion
echo "\n🗑️  Attempting to delete notification...\n";
$id = $notification->id;

try {
    \Illuminate\Support\Facades\Auth::login($user);
    
    // Try to get the notification first
    $notif = Notification::find($id);
    if (!$notif) {
        echo "❌ Notification with ID {$id} not found\n";
        exit(1);
    }
    
    echo "✓ Notification found in DB\n";
    
    // Check authorization
    if ($notif->user_id !== auth()->id()) {
        echo "❌ Authorization check failed: Notification owner ({$notif->user_id}) != Current user ({$auth()->id()})\n";
        exit(1);
    }
    
    echo "✓ Authorization check passed\n";
    
    // Delete it
    $deleted = $notif->delete();
    
    if ($deleted) {
        echo "✓ Notification deleted successfully\n";
    } else {
        echo "❌ Delete operation returned false\n";
    }
    
    // Verify it's gone
    $check = Notification::find($id);
    if (!$check) {
        echo "✓ Verification: Notification is gone from DB\n";
    } else {
        echo "❌ Verification: Notification still exists in DB!\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Exception: {$e->getMessage()}\n";
    echo "File: {$e->getFile()}\n";
    echo "Line: {$e->getLine()}\n";
}

echo "\n=== TEST COMPLETE ===\n";
