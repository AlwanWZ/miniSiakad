<?php
/**
 * DIRECT INSERT TEST - Langsung insert record ke database
 * Access: http://127.0.0.1:8000/test-insert.php
 */

$host = 'localhost';
$db = 'minisiakad';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>🧪 DIRECT DATABASE INSERT TEST</h1>";
    
    // Get the first available dosen task
    $stmt = $pdo->query("SELECT id, deadline FROM dosen_tasks LIMIT 1");
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$task) {
        die("<p style='color: red;'><strong>❌ ERROR:</strong> No dosen tasks found in database. Create a task first!</p>");
    }
    
    $taskId = $task['id'];
    $deadline = $task['deadline'];
    
    // Check if there are students
    $stmt = $pdo->query("SELECT id FROM users WHERE role = 'student' LIMIT 1");
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$student) {
        die("<p style='color: red;'><strong>❌ ERROR:</strong> No student users found. Create a student account first!</p>");
    }
    
    $studentId = $student['id'];
    
    echo "<p><strong>Test Data:</strong></p>";
    echo "<ul>";
    echo "<li>Task ID: <code>$taskId</code></li>";
    echo "<li>Student ID: <code>$studentId</code></li>";
    echo "<li>Deadline: <code>$deadline</code></li>";
    echo "</ul>";
    
    // Insert test record
    echo "<p><strong>Attempting INSERT...</strong></p>";
    
    $sql = "INSERT INTO task_submissions (
        dosen_task_id,
        student_id,
        file_path,
        file_name,
        submission_text,
        status,
        submitted_at,
        created_at,
        updated_at
    ) VALUES (
        :task_id,
        :student_id,
        :file_path,
        :file_name,
        :submission_text,
        :status,
        :submitted_at,
        NOW(),
        NOW()
    )";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':task_id' => $taskId,
        ':student_id' => $studentId,
        ':file_path' => 'task-submissions/' . $taskId . '/test_' . time() . '.pdf',
        ':file_name' => 'test_document_' . time() . '.pdf',
        ':submission_text' => 'Ini adalah test submission dari database insert',
        ':status' => 'submitted',
        ':submitted_at' => date('Y-m-d H:i:s')
    ]);
    
    $lastId = $pdo->lastInsertId();
    
    echo "<h2 style='color: #10b981;'>✅ SUCCESS!</h2>";
    echo "<p><strong>New record inserted with ID:</strong> <span style='color: #10b981; font-weight: bold; font-size: 18px;'>$lastId</span></p>";
    
    // Verify the record
    echo "<h3>Verification - Record from Database:</h3>";
    $stmt = $pdo->prepare("SELECT * FROM task_submissions WHERE id = ?");
    $stmt->execute([$lastId]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($record) {
        echo "<table border='1' cellpadding='10' cellspacing='0'>";
        foreach($record as $key => $value) {
            echo "<tr><td><strong>$key</strong></td><td><code>" . ($value ?: 'NULL') . "</code></td></tr>";
        }
        echo "</table>";
        
        echo "<h3>🎉 Database Insert WORKING!</h3>";
        echo "<p style='background: #d1fae5; padding: 15px; border-radius: 6px; border-left: 4px solid #10b981;'>";
        echo "<strong>Next Step:</strong> The issue must be in the API controller or modal form. ";
        echo "Check the browser console (F12) for JavaScript errors when submitting from the modal.";
        echo "</p>";
    }
    
} catch(PDOException $e) {
    echo "<h1 style='color: red;'>❌ ERROR</h1>";
    echo "<p><strong>" . $e->getMessage() . "</strong></p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Insert Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; padding: 20px; background: #f5f5f5; }
        h1, h2, h3 { color: #333; }
        h1 { border-bottom: 3px solid #3b82f6; padding-bottom: 10px; }
        table { background: white; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
        p { line-height: 1.6; color: #555; }
    </style>
</head>
<body>
</body>
</html>
