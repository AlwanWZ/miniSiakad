<?php
// Create test submission
$pdo = new PDO("mysql:host=127.0.0.1;dbname=miniSiakad", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== MEMBUAT TEST SUBMISSION ===\n\n";

// Data yang akan di-insert
$dosenTaskId = 1;  // Tugas 1: Variabel dan Tipe Data
$studentId = 13;   // Alwan Wildan
$fileName = "assignment_variabel.pdf";
$filePath = "task-submissions/13_task_1_1705228543.pdf";
$notes = "Saya sudah menyelesaikan tugas ini. Ada beberapa tantangan dengan konsep immutable dalam Python.";
$submittedAt = date('Y-m-d H:i:s');

// Insert ke database
try {
    $stmt = $pdo->prepare("
        INSERT INTO task_submissions 
        (dosen_task_id, student_id, file_path, file_name, submission_text, status, submitted_at, created_at, updated_at)
        VALUES 
        (:dosen_task_id, :student_id, :file_path, :file_name, :submission_text, :status, :submitted_at, :created_at, :updated_at)
    ");
    
    $stmt->execute([
        ':dosen_task_id' => $dosenTaskId,
        ':student_id' => $studentId,
        ':file_path' => $filePath,
        ':file_name' => $fileName,
        ':submission_text' => $notes,
        ':status' => 'submitted',
        ':submitted_at' => $submittedAt,
        ':created_at' => $submittedAt,
        ':updated_at' => $submittedAt,
    ]);
    
    echo "✅ Test submission berhasil dibuat!\n\n";
    echo "Data yang disimpan:\n";
    echo "- Task ID: $dosenTaskId\n";
    echo "- Student ID: $studentId\n";
    echo "- File: $fileName\n";
    echo "- Status: submitted\n";
    echo "- Waktu: $submittedAt\n\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit;
}

// Verify submission
echo "=== VERIFIKASI SUBMISSION ===\n\n";
$stmt = $pdo->prepare("
    SELECT ts.id, ts.dosen_task_id, ts.student_id, ts.file_name, ts.status, ts.submitted_at, 
           u.name as student_name, dt.title as task_title
    FROM task_submissions ts
    JOIN users u ON ts.student_id = u.id
    JOIN dosen_tasks dt ON ts.dosen_task_id = dt.id
    WHERE ts.student_id = ?
");
$stmt->execute([$studentId]);
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!empty($submissions)) {
    foreach ($submissions as $sub) {
        echo "📋 Submission ID: {$sub['id']}\n";
        echo "   Student: {$sub['student_name']}\n";
        echo "   Task: {$sub['task_title']}\n";
        echo "   File: {$sub['file_name']}\n";
        echo "   Status: {$sub['status']}\n";
        echo "   Submitted: {$sub['submitted_at']}\n\n";
    }
}

echo "=== SELESAI ===\n\n";
echo "📍 UNTUK LIHAT SUBMISSION:\n";
echo "1. Halaman Mahasiswa (/tasks):\n";
echo "   - Card tugas akan menampilkan badge 'Sudah Submit'\n";
echo "   - Tampil informasi tanggal dan nama file\n\n";
echo "2. Halaman Dosen (/dosen/tasks):\n";
echo "   - Tab 'Hasil Pengumpulan'\n";
echo "   - Lihat tabel dengan semua submissions\n";
echo "   - Bisa download file, beri nilai, feedback\n";
?>
