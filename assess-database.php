<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=miniSiakad", "root", "");

echo "=== DATABASE ASSESSMENT ===\n\n";

// Check user table columns
echo "📊 USER TABLE COLUMNS:\n";
$stmt = $pdo->query("DESCRIBE users");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($columns as $col) {
    echo "- {$col['Field']}: {$col['Type']} (Null: {$col['Null']}, Key: {$col['Key']})\n";
}

// Check for class_type (R/NR)
echo "\n❓ Check R/NR attribute:\n";
$found = false;
foreach ($columns as $col) {
    if (stripos($col['Field'], 'class') !== false || stripos($col['Field'], 'type') !== false) {
        echo "✓ Found: {$col['Field']}\n";
        $found = true;
    }
}
if (!$found) {
    echo "❌ R/NR class_type column NOT FOUND\n";
}

// Check tables
echo "\n📋 AVAILABLE TABLES:\n";
$stmt = $pdo->query("SHOW TABLES");
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $table) {
    $count = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
    echo "- $table ($count records)\n";
}

// Check notification-related tables
echo "\n📬 NOTIFICATION TABLES:\n";
$notifTables = ['notifications', 'notification_settings', 'scheduled_notifications'];
foreach ($notifTables as $table) {
    if (in_array($table, $tables)) {
        $count = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
        echo "✓ $table exists ($count records)\n";
        
        // Show structure
        $stmt = $pdo->query("DESCRIBE $table");
        $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "  Columns: " . implode(", ", $cols) . "\n";
    } else {
        echo "❌ $table NOT FOUND\n";
    }
}

// Check profile fields
echo "\n👤 PROFILE FIELDS (in users table):\n";
$profileFields = ['photo', 'avatar', 'avatar_url', 'bio', 'alamat', 'address', 'phone', 'phone_number'];
$found = [];
foreach ($columns as $col) {
    foreach ($profileFields as $field) {
        if (stripos($col['Field'], $field) !== false) {
            $found[] = $col['Field'];
        }
    }
}
if (!empty($found)) {
    echo "✓ Found: " . implode(", ", $found) . "\n";
} else {
    echo "❌ Profile fields: foto/address not found\n";
}

// Check KHS table
echo "\n📚 KHS TABLE:\n";
if (in_array('student_khs', $tables)) {
    echo "✓ student_khs exists\n";
    $stmt = $pdo->query("DESCRIBE student_khs");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $col) {
        echo "  - {$col['Field']}: {$col['Type']}\n";
    }
} else {
    echo "❌ student_khs NOT FOUND\n";
}

// Check schedule table
echo "\n📅 SCHEDULE TABLE:\n";
if (in_array('schedules', $tables)) {
    echo "✓ schedules exists\n";
    $count = $pdo->query("SELECT COUNT(*) FROM schedules")->fetchColumn();
    echo "  Records: $count\n";
} else {
    echo "❌ schedules NOT FOUND\n";
}
?>
