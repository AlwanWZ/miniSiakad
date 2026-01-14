@extends('layouts.app')

@section('title', 'Comprehensive Task Submission Test')

@section('content')
<div style="max-width: 1000px; margin: 30px auto; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <h1 style="color: #1e293b; border-bottom: 3px solid #3b82f6; padding-bottom: 10px;">
        🔬 COMPREHENSIVE SUBMISSION TEST
    </h1>

    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h3 style="margin-top: 0;">📊 Current Status</h3>
        <p><strong>User:</strong> {{ auth()->user()->name }} (ID: {{ auth()->user()->id }})</p>
        <p><strong>Role:</strong> <span style="background: rgba(255,255,255,0.2); padding: 4px 8px; border-radius: 4px;">{{ auth()->user()->role }}</span></p>
        <p><strong>Time:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
        <!-- Left Panel: Input -->
        <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.07);">
            <h3 style="color: #1e293b; margin-top: 0;">Step 1: Select Task</h3>
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Task ID:</label>
            <input type="number" id="taskId" placeholder="e.g., 1" value="1" 
                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 16px;">

            <h3 style="color: #1e293b;">Step 2: Select File</h3>
            <input type="file" id="submitFile" 
                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 8px;">
            <p id="fileInfo" style="color: #64748b; font-size: 13px; margin: 0;">No file selected</p>

            <div style="margin-top: 16px;">
                <h3 style="color: #1e293b;">Step 3: Notes (Optional)</h3>
                <textarea id="submitNotes" placeholder="Your notes here..." rows="4"
                          style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-family: inherit;"></textarea>
            </div>

            <button onclick="submitTask()" 
                    style="width: 100%; padding: 12px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 16px; margin-top: 16px; transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 16px rgba(59, 130, 246, 0.3)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                📤 SUBMIT TASK
            </button>
        </div>

        <!-- Right Panel: Quick Info -->
        <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
            <h3 style="color: #1e293b; margin-top: 0;">📋 Available Tasks</h3>
            <div id="taskList" style="max-height: 300px; overflow-y: auto;">
                <p style="color: #64748b; font-size: 13px;">Loading...</p>
            </div>

            <div style="background: white; padding: 12px; border-radius: 6px; margin-top: 16px; border-left: 4px solid #f59e0b;">
                <h4 style="margin-top: 0; color: #92400e;">⚠️ Tips:</h4>
                <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #64748b;">
                    <li>Max file size: 10MB</li>
                    <li>Supported: PDF, DOC, DOCX, PPT, ZIP, RAR</li>
                    <li>Check database after submit</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Response Log Panel -->
    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
        <h3 style="color: #1e293b; margin-top: 0;">📡 Response Log</h3>
        <div id="responseLog" 
             style="background: #0f172a; color: #10b981; padding: 15px; border-radius: 6px; min-height: 250px; max-height: 400px; overflow-y: auto; font-family: 'Courier New', monospace; font-size: 12px; white-space: pre-wrap; word-wrap: break-word; line-height: 1.5;">
            [READY] Waiting for submission...
        </div>
    </div>

    <!-- Post-Submit Checklist -->
    <div style="background: #ecfdf5; padding: 20px; border-radius: 8px; border: 1px solid #a7f3d0;">
        <h3 style="color: #065f46; margin-top: 0;">✅ After Submit, Verify:</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div>
                <h4 style="color: #047857;">1. Database Check</h4>
                <ol style="font-size: 13px; color: #1f2937; margin: 0; padding-left: 20px;">
                    <li>Go to PhpMyAdmin</li>
                    <li>Select <code>minisiakad</code> database</li>
                    <li>Click <code>task_submissions</code> table</li>
                    <li>Should see new row with your submission</li>
                </ol>
            </div>
            <div>
                <h4 style="color: #047857;">2. File Check</h4>
                <ol style="font-size: 13px; color: #1f2937; margin: 0; padding-left: 20px;">
                    <li>Go to Windows Explorer</li>
                    <li>Navigate to <code>storage/app/private/task-submissions/</code></li>
                    <li>Should see folder for your task ID</li>
                    <li>Your file should be inside</li>
                </ol>
            </div>
            <div>
                <h4 style="color: #047857;">3. Log Check</h4>
                <ol style="font-size: 13px; color: #1f2937; margin: 0; padding-left: 20px;">
                    <li>Open <code>storage/logs/laravel.log</code></li>
                    <li>Scroll to bottom</li>
                    <li>Look for entries with "Task submission success"</li>
                    <li>Should show DB verified = true</li>
                </ol>
            </div>
            <div>
                <h4 style="color: #047857;">4. Dosen View</h4>
                <ol style="font-size: 13px; color: #1f2937; margin: 0; padding-left: 20px;">
                    <li>Login as Dosen</li>
                    <li>Go to Task Management</li>
                    <li>Click on task you submitted</li>
                    <li>Should see your submission in list</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script>
    // Load available tasks
    window.addEventListener('DOMContentLoaded', function() {
        loadTasks();
    });

    async function loadTasks() {
        try {
            const response = await fetch('/api/dosen-tasks');
            const data = await response.json();
            
            let html = '';
            if (data.data && data.data.length > 0) {
                data.data.forEach(task => {
                    html += `<div style="padding: 10px; background: white; border-radius: 6px; margin-bottom: 8px; border-left: 3px solid #3b82f6; cursor: pointer;" onclick="document.getElementById('taskId').value=${task.id}">
                        <strong style="color: #1e293b;">${task.title}</strong><br>
                        <small style="color: #64748b;">ID: ${task.id} | Deadline: ${new Date(task.deadline).toLocaleDateString()}</small>
                    </div>`;
                });
            } else {
                html = '<p style="color: #64748b; font-size: 13px;">No tasks available</p>';
            }
            document.getElementById('taskList').innerHTML = html || '<p style="color: #64748b;">Could not load tasks</p>';
        } catch (e) {
            document.getElementById('taskList').innerHTML = '<p style="color: #ef4444; font-size: 13px;">Error loading tasks</p>';
        }
    }

    function log(msg, type = 'info', data = null) {
        const logDiv = document.getElementById('responseLog');
        const time = new Date().toLocaleTimeString('en-US', { hour12: false });
        
        let prefix, color;
        if (type === 'error') {
            prefix = '[ERROR]';
            color = '#ff6b6b';
        } else if (type === 'success') {
            prefix = '[✅]';
            color = '#10b981';
        } else if (type === 'warn') {
            prefix = '[⚠️]';
            color = '#f59e0b';
        } else {
            prefix = '[ℹ️]';
            color = '#3b82f6';
        }
        
        let logEntry = `<span style="color: #64748b;">${time}</span> <span style="color: ${color}; font-weight: bold;">${prefix}</span> ${msg}`;
        
        if (data) {
            logEntry += `\n<span style="color: #a78bfa;">${JSON.stringify(data, null, 2)}</span>`;
        }
        
        logDiv.innerHTML += '\n' + logEntry;
        logDiv.scrollTop = logDiv.scrollHeight;
    }

    document.getElementById('submitFile').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const sizeMB = (file.size / 1024 / 1024).toFixed(2);
            const sizeKB = (file.size / 1024).toFixed(2);
            document.getElementById('fileInfo').innerHTML = `<span style="color: #10b981;">✅ ${file.name}</span> (${sizeKB} KB)`;
        }
    });

    async function submitTask() {
        // Clear previous log
        document.getElementById('responseLog').innerHTML = '';
        
        const taskId = document.getElementById('taskId').value;
        const fileInput = document.getElementById('submitFile');
        const notes = document.getElementById('submitNotes').value;

        log(`Starting submission process...`, 'info');
        log(`Task ID: ${taskId}`, 'info');

        // === VALIDATION ===
        if (!taskId || taskId === '') {
            log('Task ID cannot be empty!', 'error');
            return;
        }

        if (!fileInput.files || fileInput.files.length === 0) {
            log('Please select a file!', 'error');
            return;
        }

        const file = fileInput.files[0];
        log(`File selected: ${file.name} (${(file.size / 1024).toFixed(2)} KB)`, 'info');
        log(`Notes: ${notes || '(none)'}`, 'info');

        // Check file size
        const maxSize = 10 * 1024 * 1024;
        if (file.size > maxSize) {
            log(`File size exceeds 10MB limit!`, 'error');
            return;
        }

        // === BUILD REQUEST ===
        const formData = new FormData();
        formData.append('file', file);
        formData.append('notes', notes);

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        log(`CSRF Token ready`, 'info');

        const endpoint = `/api/tasks/${taskId}/submit`;
        log(`Endpoint: ${endpoint}`, 'info');

        // === SUBMIT ===
        try {
            log(`Sending POST request...`, 'info');
            
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            });

            log(`HTTP Status: ${response.status} ${response.statusText}`, 'info');

            const data = await response.json();
            log(`Response received`, 'info', data);

            // === CHECK RESPONSE ===
            if (data.success === true) {
                log(`✅ SUBMISSION SUCCESSFUL!`, 'success');
                log(`Submission ID: ${data.data.id}`, 'success');
                log(`File: ${data.data.file_name}`, 'success');
                log(`Status: ${data.data.status} ${data.data.is_late ? '(LATE)' : '(ON TIME)'}`, 'success');
                log(`Now verify in database (PhpMyAdmin)!`, 'warn');
            } else {
                log(`Submission FAILED!`, 'error');
                log(`Message: ${data.message}`, 'error');
                if (data.errors) {
                    log(`Validation errors: ${JSON.stringify(data.errors)}`, 'error');
                }
            }
        } catch (error) {
            log(`EXCEPTION CAUGHT!`, 'error');
            log(`${error.name}: ${error.message}`, 'error');
            console.error(error);
        }
    }
</script>
@endsection
