<!DOCTYPE html>
<html>
<head>
    <title>DEBUG - Test Task Submission</title>
    <style>
        body { font-family: monospace; background: #1e1e1e; color: #d4d4d4; padding: 20px; }
        .log { background: #252526; padding: 10px; margin: 10px 0; border-left: 3px solid #0e639c; overflow-x: auto; }
        .error { border-left-color: #f48771; color: #f48771; }
        .success { border-left-color: #6a9955; color: #6a9955; }
        .info { border-left-color: #4ec9b0; color: #4ec9b0; }
        button { background: #007acc; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        button:hover { background: #005a9e; }
        input { padding: 8px; margin: 5px 0; width: 100%; }
        h1 { color: #4ec9b0; }
        h2 { color: #9cdcfe; }
    </style>
</head>
<body>
    <h1>🐛 DEBUG - Test Task Submission</h1>
    
    <h2>Step 1: Check API Endpoint</h2>
    <div>
        <label>Task ID (from URL parameter):</label>
        <input type="number" id="taskId" placeholder="1" value="1">
        <button onclick="testEndpoint()">Test POST /api/tasks/{taskId}/submit</button>
    </div>

    <h2>Step 2: Create Test File</h2>
    <div>
        <label>File:</label>
        <input type="file" id="testFile">
        <button onclick="testSubmit()">Submit Test File</button>
    </div>

    <h2>Console Output</h2>
    <div id="logs"></div>

    <script>
        function log(message, type = 'info') {
            const logsDiv = document.getElementById('logs');
            const logDiv = document.createElement('div');
            logDiv.className = 'log ' + type;
            logDiv.textContent = '[' + new Date().toLocaleTimeString() + '] ' + message;
            logsDiv.appendChild(logDiv);
            logsDiv.scrollTop = logsDiv.scrollHeight;
            console.log('[' + type.toUpperCase() + '] ' + message);
        }

        async function testEndpoint() {
            const taskId = document.getElementById('taskId').value;
            log('Testing endpoint GET /api/dosen/tasks/' + taskId + '/submissions', 'info');
            
            try {
                const response = await fetch('/api/dosen/tasks/' + taskId + '/submissions');
                log('Response status: ' + response.status, response.ok ? 'success' : 'error');
                
                const data = await response.json();
                log('Response data: ' + JSON.stringify(data), 'info');
                
                if (data.submissions) {
                    log('Found ' + data.submissions.length + ' submissions', 'success');
                } else {
                    log('No submissions found', 'info');
                }
            } catch (error) {
                log('Error: ' + error.message, 'error');
            }
        }

        async function testSubmit() {
            const taskId = document.getElementById('taskId').value;
            const fileInput = document.getElementById('testFile');
            
            if (!fileInput.files.length) {
                log('Please select a file', 'error');
                return;
            }

            const file = fileInput.files[0];
            log('Submitting file: ' + file.name + ' (' + file.size + ' bytes)', 'info');

            const formData = new FormData();
            formData.append('file', file);
            formData.append('notes', 'Test submission');

            try {
                log('POST /api/tasks/' + taskId + '/submit', 'info');
                
                const response = await fetch('/api/tasks/' + taskId + '/submit', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 'NO_TOKEN',
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                log('HTTP Status: ' + response.status, response.ok ? 'success' : 'error');
                
                const data = await response.json();
                log('Response: ' + JSON.stringify(data), data.success ? 'success' : 'error');

                if (data.success) {
                    log('✅ Submission successful!', 'success');
                    log('Submission ID: ' + data.data.id, 'success');
                    
                    // Now try to fetch submissions again
                    setTimeout(() => {
                        log('Fetching submissions again...', 'info');
                        testEndpoint();
                    }, 1000);
                } else {
                    log('❌ Submission failed: ' + data.message, 'error');
                }
            } catch (error) {
                log('Exception: ' + error.message, 'error');
            }
        }

        // Check CSRF token
        window.addEventListener('load', () => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                log('CSRF Token found: ' + csrfToken.content.substring(0, 20) + '...', 'success');
            } else {
                log('⚠️ CSRF Token NOT found!', 'error');
            }
        });
    </script>
</body>
</html>
