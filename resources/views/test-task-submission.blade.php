@extends('layouts.app')

@section('title', 'Test Task Submission')

@section('content')
<div style="max-width: 800px; margin: 50px auto; padding: 20px;">
    <h1>🧪 Test Task Submission Direct</h1>
    
    <div style="background: #f0f9ff; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h3>Info:</h3>
        <p><strong>Current User:</strong> {{ auth()->user()->name }} (ID: {{ auth()->user()->id }})</p>
        <p><strong>Role:</strong> {{ auth()->user()->role }}</p>
        <p><strong>CSRF Token:</strong> <code>{{ csrf_token() }}</code></p>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <h3>Step 1: Select a Dosen Task</h3>
        <label>Task ID:</label>
        <input type="number" id="taskId" placeholder="Enter task ID" value="1" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 10px;">
        
        <h3>Step 2: Select File</h3>
        <input type="file" id="submitFile" style="width: 100%; padding: 10px; margin-bottom: 10px;">
        <p id="fileInfo" style="color: #64748b; font-size: 14px;"></p>

        <h3>Step 3: Notes (Optional)</h3>
        <textarea id="submitNotes" placeholder="Add notes..." rows="3" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 10px;"></textarea>

        <button onclick="submitTask()" style="background: #3b82f6; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
            📤 SUBMIT TASK
        </button>
    </div>

    <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-top: 20px; border: 1px solid #e2e8f0;">
        <h3>Response Log:</h3>
        <div id="responseLog" style="background: white; padding: 15px; border-radius: 6px; min-height: 200px; max-height: 400px; overflow-y: auto; font-family: monospace; font-size: 12px; white-space: pre-wrap; word-wrap: break-word;">
            [Waiting for response...]
        </div>
    </div>

    <div style="background: #fff3cd; padding: 20px; border-radius: 8px; margin-top: 20px;">
        <h3>After Submit, Check:</h3>
        <ul>
            <li>✅ <strong>Database:</strong> Go to PhpMyAdmin → minisiakad → task_submissions table</li>
            <li>✅ <strong>File Storage:</strong> Check storage/app/private/task-submissions/</li>
            <li>✅ <strong>Logs:</strong> Check storage/logs/laravel.log</li>
            <li>✅ <strong>Dosen View:</strong> Go to Dosen Task Management page</li>
        </ul>
    </div>
</div>

<script>
    function log(msg, type = 'log') {
        const logDiv = document.getElementById('responseLog');
        const time = new Date().toLocaleTimeString();
        const prefix = type === 'error' ? '❌ ERROR' : (type === 'success' ? '✅ SUCCESS' : 'ℹ️ INFO');
        logDiv.innerHTML += `\n[${time}] ${prefix}: ${msg}`;
        logDiv.scrollTop = logDiv.scrollHeight;
    }

    document.getElementById('submitFile').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const sizeMB = (file.size / 1024 / 1024).toFixed(2);
            document.getElementById('fileInfo').textContent = `📄 ${file.name} (${sizeMB} MB)`;
        }
    });

    async function submitTask() {
        log('Starting submission...', 'log');
        
        const taskId = document.getElementById('taskId').value;
        const fileInput = document.getElementById('submitFile');
        const notes = document.getElementById('submitNotes').value;

        // Validasi
        if (!taskId) {
            log('Task ID tidak boleh kosong!', 'error');
            return;
        }

        if (!fileInput.files || fileInput.files.length === 0) {
            log('Pilih file terlebih dahulu!', 'error');
            return;
        }

        const file = fileInput.files[0];
        log(`File: ${file.name} (${(file.size / 1024).toFixed(2)} KB)`, 'log');
        log(`Task ID: ${taskId}`, 'log');
        log(`Notes: ${notes || '(none)'}`, 'log');

        // Build FormData
        const formData = new FormData();
        formData.append('file', file);
        formData.append('notes', notes);

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        log(`CSRF Token: ${csrfToken.substring(0, 10)}...`, 'log');

        const endpoint = `/api/tasks/${taskId}/submit`;
        log(`Endpoint: ${endpoint}`, 'log');

        try {
            log('Fetching...', 'log');
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            });

            log(`HTTP Status: ${response.status} ${response.statusText}`, 'log');

            const data = await response.json();
            log(`Response JSON: ${JSON.stringify(data, null, 2)}`, 'log');

            if (data.success) {
                log('✅ SUBMISSION SUCCESSFUL!', 'success');
                log(`Submission ID: ${data.data.id}`, 'success');
                log(`Status: ${data.data.status}`, 'success');
                log(`File: ${data.data.file_name}`, 'success');
                log('Go to PhpMyAdmin to verify data saved!', 'success');
            } else {
                log(`Server returned success=false: ${data.message}`, 'error');
                if (data.errors) {
                    log(`Validation Errors: ${JSON.stringify(data.errors)}`, 'error');
                }
            }
        } catch (error) {
            log(`EXCEPTION: ${error.message}`, 'error');
            console.error(error);
        }
    }
</script>
@endsection
