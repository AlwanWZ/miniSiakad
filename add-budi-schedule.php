<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=miniSiakad", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Find student
$stmt = $pdo->prepare("SELECT id, name FROM users WHERE nim = '232505013'");
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "❌ Student 232505013 not found\n";
    exit;
}

echo "👤 Student: {$student['name']} (ID: {$student['id']})\n\n";

// Find Dr. Budi Santoso's user ID
echo "🔍 Searching for Dr. Budi Santoso...\n";
$stmt = $pdo->prepare("SELECT id, name FROM users WHERE LOWER(name) LIKE '%budi%' AND role = 'dosen'");
$stmt->execute();
$dosen = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dosen) {
    echo "❌ Dr. Budi Santoso not found in users\n";
    // Show all dosen
    echo "\nAvailable Dosen:\n";
    $stmt = $pdo->prepare("SELECT id, name FROM users WHERE role = 'dosen'");
    $stmt->execute();
    $allDosen = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($allDosen as $d) {
        echo "- ID: {$d['id']}, Name: {$d['name']}\n";
    }
    exit;
}

echo "✓ Found: {$dosen['name']} (ID: {$dosen['id']})\n\n";

// Find courses taught by this dosen
echo "📚 Courses taught by Dr. Budi Santoso:\n";
$stmt = $pdo->prepare("SELECT * FROM courses WHERE user_id = ?");
$stmt->execute([$dosen['id']]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($courses)) {
    echo "❌ No courses found for this dosen\n";
    exit;
}

echo "Found " . count($courses) . " courses:\n";
foreach ($courses as $c) {
    echo "- ID: {$c['id']}, Name: {$c['name']} (Code: {$c['code']})\n";
}

// Create schedule for first course
$course = $courses[0];
echo "\n📝 Creating schedule...\n";

$stmt = $pdo->prepare("
    INSERT INTO schedules (user_id, course_code, course_name, lecturer, day, start_time, end_time, room, credits, created_at, updated_at)
    VALUES (:user_id, :course_code, :course_name, :lecturer, :day, :start_time, :end_time, :room, :credits, NOW(), NOW())
    ON DUPLICATE KEY UPDATE updated_at = NOW()
");

$stmt->execute([
    ':user_id' => $student['id'],
    ':course_code' => $course['code'],
    ':course_name' => $course['name'],
    ':lecturer' => $dosen['name'],
    ':day' => 'Senin',
    ':start_time' => '10:00',
    ':end_time' => '12:00',
    ':room' => 'Ruang ' . $course['code'],
    ':credits' => $course['credits'] ?? 3,
]);

echo "✓ Schedule created!\n";
echo "  - Student: {$student['name']}\n";
echo "  - Course: {$course['name']}\n";
echo "  - Lecturer: {$dosen['name']}\n";

// Verify schedules
echo "\n📋 Student's schedules:\n";
$stmt = $pdo->prepare("SELECT course_name, course_code, lecturer FROM schedules WHERE user_id = ?");
$stmt->execute([$student['id']]);
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Total: " . count($schedules) . "\n";
foreach ($schedules as $s) {
    echo "- {$s['course_name']} ({$s['course_code']}) by {$s['lecturer']}\n";
}

// Count dosen tasks for matching courses
echo "\n📋 Available Dosen Tasks:\n";
$stmt = $pdo->prepare("
    SELECT dt.id, dt.title, c.name 
    FROM dosen_tasks dt
    JOIN courses c ON dt.course_id = c.id
    WHERE c.code IN (SELECT DISTINCT course_code FROM schedules WHERE user_id = ?)
");
$stmt->execute([$student['id']]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Total visible: " . count($tasks) . "\n";
foreach ($tasks as $t) {
    echo "- {$t['title']} ({$t['name']})\n";
}

echo "\n✅ Done! Mahasiswa 232505013 sekarang bisa melihat tugas dari Dr. Budi Santoso!\n";
?>
