<?php
/**
 * FINAL TEST - Direct test tanpa lewat Laravel routing
 * Ini untuk verify database connection 100% working
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database credentials
$dbConfig = [
    'host' => 'localhost',
    'port' => 3306,
    'user' => 'root',
    'password' => '',
    'database' => 'minisiakad'
];

// Create connection
$conn = new mysqli(
    $dbConfig['host'],
    $dbConfig['user'],
    $dbConfig['password'],
    $dbConfig['database']
);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

header('Content-Type: application/json; charset=utf-8');

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskId = $_POST['task_id'] ?? null;
    $studentId = $_POST['student_id'] ?? 2; // Default to ID 2 if available
    $fileName = $_FILES['file']['name'] ?? 'test_' . time() . '.pdf';
    $notes = $_POST['notes'] ?? '';
    
    if (!$taskId) {
        http_response_code(400);
        die(json_encode(['status' => 'error', 'message' => 'task_id required']));
    }
    
    try {
        // Prepare data
        $filePath = "task-submissions/{$taskId}/student_{$studentId}_" . time() . ".pdf";
        $status = 'submitted';
        $submittedAt = date('Y-m-d H:i:s');
        $now = date('Y-m-d H:i:s');
        
        // SQL query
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
            '$taskId',
            '$studentId',
            '$filePath',
            '" . $conn->real_escape_string($fileName) . "',
            '" . $conn->real_escape_string($notes) . "',
            '$status',
            '$submittedAt',
            '$now',
            '$now'
        )";
        
        // Execute query
        if ($conn->query($sql) === TRUE) {
            $newId = $conn->insert_id;
            http_response_code(201);
            echo json_encode([
                'status' => 'success',
                'message' => 'Tugas berhasil dikumpulkan!',
                'data' => [
                    'id' => $newId,
                    'dosen_task_id' => $taskId,
                    'student_id' => $studentId,
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'status' => $status,
                    'submitted_at' => $submittedAt
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Query failed: ' . $conn->error
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Exception: ' . $e->getMessage()
        ]);
    }
    exit;
}

// Handle GET request (show form)
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Final Test - Direct Database</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
        }
        h1 {
            color: #1e293b;
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 15px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }
        input[type="number"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
        }
        input[type="number"]:focus,
        input[type="file"]:focus,
        textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
        }
        button:active {
            transform: translateY(0);
        }
        .message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 6px;
            display: none;
        }
        .message.success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
        .message.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .response {
            background: #0f172a;
            color: #10b981;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            max-height: 300px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            display: none;
            line-height: 1.6;
            white-space: pre-wrap;
            word-break: break-all;
        }
        .info {
            background: #ecfdf5;
            color: #065f46;
            padding: 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 20px;
            border-left: 4px solid #10b981;
        }
        #loading {
            display: none;
            text-align: center;
            color: #3b82f6;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🧪 Final Test - Direct Insert</h1>

    <div class="info">
        ℹ️ This form directly inserts data into the database (bypassing Laravel routing for testing)
    </div>

    <form id="testForm">
        <div class="form-group">
            <label for="taskId">Task ID *</label>
            <input type="number" id="taskId" name="task_id" value="1" required min="1">
            <small style="color: #666; display: block; margin-top: 4px;">Enter the Dosen Task ID</small>
        </div>

        <div class="form-group">
            <label for="studentId">Student ID (optional)</label>
            <input type="number" id="studentId" name="student_id" value="2" min="1">
            <small style="color: #666; display: block; margin-top: 4px;">Leave as 2 if unsure</small>
        </div>

        <div class="form-group">
            <label for="file">Select File *</label>
            <input type="file" id="file" name="file" required>
        </div>

        <div class="form-group">
            <label for="notes">Notes (Optional)</label>
            <textarea id="notes" name="notes" placeholder="Add your notes here..."></textarea>
        </div>

        <button type="submit">📤 SUBMIT TO DATABASE</button>
        <div id="loading">Loading...</div>
    </form>

    <div id="message" class="message"></div>
    <div id="response" class="response"></div>
</div>

<script>
    document.getElementById('testForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = this;
        const button = form.querySelector('button[type="submit"]');
        const loading = document.getElementById('loading');
        const messageDiv = document.getElementById('message');
        const responseDiv = document.getElementById('response');

        // Reset previous messages
        messageDiv.style.display = 'none';
        responseDiv.style.display = 'none';

        // Validate file
        const fileInput = document.getElementById('file');
        if (!fileInput.files[0]) {
            showMessage('Please select a file', 'error');
            return;
        }

        // Show loading
        button.disabled = true;
        loading.style.display = 'block';

        const formData = new FormData(form);

        try {
            const response = await fetch(window.location.href, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            loading.style.display = 'none';
            button.disabled = false;

            if (data.status === 'success') {
                showMessage('✅ ' + data.message, 'success');
                showResponse(data);
                form.reset();
                document.getElementById('studentId').value = '2';
                document.getElementById('taskId').value = '1';
            } else {
                showMessage('❌ ' + data.message, 'error');
                showResponse(data);
            }
        } catch (error) {
            loading.style.display = 'none';
            button.disabled = false;
            showMessage('❌ Error: ' + error.message, 'error');
            console.error(error);
        }
    });

    function showMessage(msg, type) {
        const el = document.getElementById('message');
        el.textContent = msg;
        el.className = 'message ' + type;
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
