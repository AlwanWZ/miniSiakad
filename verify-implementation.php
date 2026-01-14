<?php
echo "=== LEVEL 11-13 IMPLEMENTATION VERIFICATION ===\n\n";

$pdo = new PDO("mysql:host=127.0.0.1;dbname=miniSiakad", "root", "");

// 1. Check class_type field
echo "✓ DATABASE CHECKS:\n";
$stmt = $pdo->query("DESCRIBE users");
$columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "  - class_type field: " . (in_array('class_type', $columns) ? "✅ EXISTS" : "❌ MISSING") . "\n";

// 2. Check scheduled_notifications table
$stmt = $pdo->query("SHOW TABLES LIKE 'scheduled_notifications'");
$exists = $stmt->rowCount() > 0;
echo "  - scheduled_notifications table: " . ($exists ? "✅ EXISTS" : "❌ MISSING") . "\n";

if ($exists) {
    $stmt = $pdo->query("DESCRIBE scheduled_notifications");
    $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "    Fields: " . implode(", ", $cols) . "\n";
}

// 3. Check notification_settings table
$stmt = $pdo->query("SHOW TABLES LIKE 'notification_settings'");
$exists = $stmt->rowCount() > 0;
echo "  - notification_settings table: " . ($exists ? "✅ EXISTS" : "❌ MISSING") . "\n";

if ($exists) {
    $count = $pdo->query("SELECT COUNT(*) FROM notification_settings")->fetchColumn();
    echo "    Records: $count\n";
}

echo "\n✓ FILE CHECKS:\n";

$files = [
    'app/Http/Middleware/EnsurePasswordChanged.php' => 'Password Enforcement Middleware',
    'app/Http/Controllers/NotificationSettingsController.php' => 'Notification Settings Controller',
    'resources/views/notification-settings.blade.php' => 'Notification Settings View',
    'resources/views/calendar-advanced.blade.php' => 'Calendar Advanced View',
    'app/Http/Controllers/CalendarController.php' => 'Calendar Controller',
];

$basePath = __DIR__;
foreach ($files as $file => $label) {
    $path = $basePath . '/' . $file;
    $exists = file_exists($path);
    echo "  - $label: " . ($exists ? "✅ EXISTS" : "❌ MISSING") . "\n";
}

echo "\n✓ MODEL RELATIONSHIPS:\n";

// Check User model for relationships
$userModel = file_get_contents(__DIR__ . '/app/Models/User.php');
echo "  - User::notificationSettings(): " . (strpos($userModel, 'notificationSettings') ? "✅ DEFINED" : "❌ MISSING") . "\n";

echo "\n✓ ROUTES CHECK:\n";

$routesFile = file_get_contents(__DIR__ . '/routes/web.php');

$routeChecks = [
    '/notification-settings' => 'Notification Settings routes',
    '/calendar' => 'Calendar routes',
];

foreach ($routeChecks as $route => $label) {
    $exists = strpos($routesFile, $route) !== false;
    echo "  - $label: " . ($exists ? "✅ DEFINED" : "❌ MISSING") . "\n";
}

echo "\n=== VERIFICATION COMPLETE ===\n";
echo "\nReady to test:\n";
echo "  1. Navigate to /notification-settings\n";
echo "  2. Navigate to /calendar\n";
echo "  3. Check password enforcement (add middleware to routes)\n";
echo "  4. Test dark mode toggle\n";
echo "  5. Verify responsive design on mobile\n";
?>
