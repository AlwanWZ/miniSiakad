<?php
/**
 * DIRECT DATABASE TEST - Verify task_submissions table works
 * Access: http://127.0.0.1:8000/test-db-direct.php
 */

// Database connection
$host = 'localhost';
$db = 'minisiakad';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>✅ DATABASE CONNECTION: SUCCESS</h1>";
    
    // Test 1: Check table structure
    echo "<h2>📋 Table Structure Check</h2>";
    $result = $pdo->query("DESCRIBE task_submissions");
    $columns = $result->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach($columns as $col) {
        echo "<tr>";
        echo "<td><code>{$col['Field']}</code></td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test 2: Check existing records
    echo "<h2>📊 Existing Records</h2>";
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM task_submissions");
    $count = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Total submissions:</strong> <span style='color: #10b981; font-size: 20px;'>" . $count['total'] . "</span></p>";
    
    // Test 3: List existing records
    if($count['total'] > 0) {
        echo "<h3>Last 5 Records:</h3>";
        $stmt = $pdo->query("SELECT * FROM task_submissions ORDER BY created_at DESC LIMIT 5");
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' cellpadding='10' cellspacing='0' style='margin-top: 10px;'>";
        echo "<tr>";
        foreach(array_keys($records[0]) as $key) {
            echo "<th>$key</th>";
        }
        echo "</tr>";
        
        foreach($records as $record) {
            echo "<tr>";
            foreach($record as $value) {
                $val = is_null($value) ? '<em>NULL</em>' : substr($value, 0, 50);
                echo "<td><code>$val</code></td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Test 4: Check foreign keys
    echo "<h2>🔗 Foreign Keys Check</h2>";
    $stmt = $pdo->query("SELECT * FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_NAME = 'task_submissions' AND COLUMN_NAME IN ('dosen_task_id', 'student_id')");
    $fks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($fks) > 0) {
        echo "<p><strong>✅ Foreign keys are set up:</strong></p>";
        echo "<ul>";
        foreach($fks as $fk) {
            echo "<li>{$fk['COLUMN_NAME']} → {$fk['REFERENCED_TABLE_NAME']}.{$fk['REFERENCED_COLUMN_NAME']}</li>";
        }
        echo "</ul>";
    } else {
        echo "<p><strong>❌ No foreign keys found</strong></p>";
    }
    
    // Test 5: Check available dosen tasks
    echo "<h2>📚 Available Dosen Tasks</h2>";
    $stmt = $pdo->query("SELECT id, title, deadline FROM dosen_tasks ORDER BY id DESC LIMIT 5");
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($tasks) > 0) {
        echo "<table border='1' cellpadding='10' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Title</th><th>Deadline</th></tr>";
        foreach($tasks as $task) {
            echo "<tr><td>{$task['id']}</td><td>{$task['title']}</td><td>{$task['deadline']}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ No dosen tasks found - create one first!</p>";
    }
    
} catch(PDOException $e) {
    echo "<h1 style='color: red;'>❌ DATABASE CONNECTION FAILED</h1>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p>Check your database credentials in .env file</p>";
    die();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 20px auto; padding: 20px; background: #f5f5f5; }
        h1, h2, h3 { color: #333; }
        h1 { border-bottom: 3px solid #10b981; padding-bottom: 10px; }
        h2 { border-bottom: 2px solid #3b82f6; padding-bottom: 8px; margin-top: 30px; }
        table { background: white; border-collapse: collapse; margin-top: 15px; }
        th { background: #f0f0f0; font-weight: bold; text-align: left; }
        td, th { padding: 12px; border: 1px solid #ddd; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
        p { line-height: 1.6; color: #555; }
        .info { background: #ecfdf5; padding: 15px; border-radius: 6px; border-left: 4px solid #10b981; margin: 15px 0; }
    </style>
</head>
<body>

<div class="info">
    <strong>ℹ️ Info:</strong> This page tests your database configuration directly using PDO.
    If table structure looks good but data isn't saving from the application, the issue is in the API controller or frontend.
</div>

</body>
</html>
