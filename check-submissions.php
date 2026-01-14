<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=miniSiakad", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== TASK SUBMISSION CHECK ===\n\n";

// Check dosen tasks
echo "📋 Dosen Tasks:\n";
$stmt = $pdo->prepare("
    SELECT dt.id, dt.title, c.name, u.name as dosen_name
    FROM dosen_tasks dt
    JOIN courses c ON dt.course_id = c.id
    JOIN users u ON dt.user_id = u.id
    LIMIT 5
");
$stmt->execute();
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($tasks as $t) {
    echo "- ID: {$t['id']}, {$t['title']} ({$t['name']}) - {$t['dosen_name']}\n";
}

echo "\n📤 Task Submissions:\n";
$stmt = $pdo->prepare("
    SELECT ts.id, ts.dosen_task_id, ts.student_id, ts.status, ts.submitted_at, u.name, dt.title
    FROM task_submissions ts
    LEFT JOIN users u ON ts.student_id = u.id
    LEFT JOIN dosen_tasks dt ON ts.dosen_task_id = dt.id
    ORDER BY ts.submitted_at DESC
    LIMIT 10
");
$stmt->execute();
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($submissions)) {
    echo "❌ Belum ada submissions\n";
} else {
    echo "Total submissions: " . count($submissions) . "\n";
    foreach ($submissions as $s) {
        echo "- ID: {$s['id']}, Task: {$s['title']}, Student: {$s['name']}, Status: {$s['status']}, Submitted: {$s['submitted_at']}\n";
    }
}

echo "\n✅ Database struktur OK!\n";
?>
