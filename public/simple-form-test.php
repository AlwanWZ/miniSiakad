<?php
/**
 * SIMPLE FORM TEST - Test form submission langsung
 * Bisa diakses tanpa login
 */

// Get task ID from query string
$taskId = $_GET['task_id'] ?? 1;
$method = $_SERVER['REQUEST_METHOD'];

if($method === 'POST') {
    // Process form submission
    header('Content-Type: application/json');
    
    $host = 'localhost';
    $db = 'minisiakad';
    $user = 'root';
    $pass = '';
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // For this test, we'll use a hardcoded student ID (usually ID 2-5 are students)
        $studentId = 2; // ADJUST if needed
        $submittedAt = date('Y-m-d H:i:s');
        $filePath = 'task-submissions/' . $taskId . '/test_' . time() . '.pdf';
        $fileName = $_FILES['file']['name'] ?? 'test_file.pdf';
        
        // Insert into database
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
            ':file_path' => $filePath,
            ':file_name' => $fileName,
            ':submission_text' => $_POST['notes'] ?? '',
            ':status' => 'submitted',
            ':submitted_at' => $submittedAt
        ]);
        
        $insertedId = $pdo->lastInsertId();
        
        echo json_encode([
            'success' => true,
            'message' => 'Tugas berhasil dikumpulkan!',
            'data' => [
                'id' => $insertedId,
                'task_id' => $taskId,
                'student_id' => $studentId,
                'file_name' => $fileName,
                'submitted_at' => $submittedAt,
                'status' => 'submitted'
            ]
        ]);
        exit;
        
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
        exit;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Form Test</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #1e293b; margin-bottom: 20px; border-bottom: 3px solid #3b82f6; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; }
        input[type="number"], input[type="file"], textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; }
        textarea { resize: vertical; min-height: 100px; }
        button { width: 100%; padding: 12px; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 16px; }
        button:hover { background: #2563eb; }
        #message { padding: 15px; border-radius: 4px; margin-top: 15px; display: none; }
        #message.success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        #message.error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        #response { background: #f0f0f0; padding: 15px; border-radius: 4px; margin-top: 15px; max-height: 300px; overflow-y: auto; display: none; font-family: monospace; font-size: 12px; }
    </style>
</head>
<body>

<div class="container">
    <h1>🧪 Simple Form Test - Direct Database Insert</h1>
    
    <form id="testForm">
        <div class="form-group">
            <label>Task ID:</label>
            <input type="number" name="task_id" value="<?php echo htmlspecialchars($taskId); ?>" required min="1">
            <small style="color: #666;">Enter the Dosen Task ID you want to submit to</small>
        </div>

        <div class="form-group">
            <label>Select File:</label>
            <input type="file" name="file" required>
            <small style="color: #666;">Any file will work for this test</small>
        </div>

        <div class="form-group">
            <label>Notes (Optional):</label>
            <textarea name="notes" placeholder="Add notes..."></textarea>
        </div>

        <button type="submit">📤 Submit Task</button>
    </form>

    <div id="message"></div>
    <div id="response"></div>
</div>

<script>
    document.getElementById('testForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = this;
        const taskId = form.elements['task_id'].value;
        const file = form.elements['file'].files[0];
        const notes = form.elements['notes'].value;

        if(!file) {
            showMessage('Please select a file', 'error');
            return;
        }

        // Create FormData
        const formData = new FormData();
        formData.append('task_id', taskId);
        formData.append('file', file);
        formData.append('notes', notes);

        showMessage('Sending...', 'info');

        try {
            const response = await fetch(`?task_id=${taskId}`, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if(data.success) {
                showMessage('✅ ' + data.message, 'success');
                showResponse(data);
                form.reset();
            } else {
                showMessage('❌ ' + data.message, 'error');
                showResponse(data);
            }
        } catch(error) {
            showMessage('❌ Error: ' + error.message, 'error');
            console.error(error);
        }
    });

    function showMessage(msg, type) {
        const el = document.getElementById('message');
        el.textContent = msg;
        el.className = type;
        el.style.display = 'block';
    }

    function showResponse(data) {
        const el = document.getElementById('response');
        el.textContent = JSON.stringify(data, null, 2);
        el.style.display = 'block';
    }
</script>

</body>
</html>
