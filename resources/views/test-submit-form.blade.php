<!-- SIMPLE TEST FORM untuk test submission endpoint -->
<!DOCTYPE html>
<html>
<head>
    <title>Test Submit Tugas</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background: #3b82f6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #2563eb;
        }
        .output {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
            max-height: 400px;
            overflow-y: auto;
            font-family: monospace;
            font-size: 12px;
            white-space: pre-wrap;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <h1>🔧 Test Submit Tugas</h1>
    
    <div class="form-group">
        <label for="taskId">Task ID:</label>
        <input type="number" id="taskId" value="1" min="1">
        <small>Dari URL path, misal /tasks/1 maka ID = 1</small>
    </div>
    
    <div class="form-group">
        <label for="file">Select File:</label>
        <input type="file" id="file">
    </div>
    
    <div class="form-group">
        <label for="notes">Notes (optional):</label>
        <textarea id="notes" rows="3"></textarea>
    </div>
    
    <button onclick="submitTest()">📤 Test Submit</button>
    <button onclick="clearOutput()">🗑️ Clear Output</button>
    
    <div id="output" class="output"></div>

    <script>
        const outputEl = document.getElementById('output');
        
        function log(message, type = 'info') {
            const line = document.createElement('div');
            line.className = type;
            line.textContent = '[' + new Date().toLocaleTimeString() + '] ' + message;
            outputEl.appendChild(line);
            outputEl.scrollTop = outputEl.scrollHeight;
        }
        
        function clearOutput() {
            outputEl.innerHTML = '';
        }
        
        async function submitTest() {
            const taskId = document.getElementById('taskId').value;
            const fileInput = document.getElementById('file');
            const notes = document.getElementById('notes').value;
            
            if (!taskId) {
                log('ERROR: Task ID is required', 'error');
                return;
            }
            
            if (!fileInput.files.length) {
                log('ERROR: Please select a file', 'error');
                return;
            }
            
            const file = fileInput.files[0];
            
            log('═══════════════════════════════════════', 'info');
            log('STARTING SUBMISSION TEST', 'info');
            log('═══════════════════════════════════════', 'info');
            log('Task ID: ' + taskId, 'info');
            log('File: ' + file.name, 'info');
            log('File size: ' + (file.size / 1024).toFixed(2) + ' KB', 'info');
            log('Notes: ' + (notes || '(empty)'), 'info');
            log('', 'info');
            
            // Check CSRF token
            const csrfEl = document.querySelector('meta[name="csrf-token"]');
            if (!csrfEl) {
                log('ERROR: CSRF token not found in HTML', 'error');
                return;
            }
            const csrfToken = csrfEl.content;
            log('✓ CSRF token found: ' + csrfToken.substring(0, 20) + '...', 'success');
            
            // Prepare form data
            const formData = new FormData();
            formData.append('file', file);
            formData.append('notes', notes);
            
            log('', 'info');
            log('Sending POST request to /api/tasks/' + taskId + '/submit', 'info');
            
            try {
                const response = await fetch(`/api/tasks/${taskId}/submit`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData
                });
                
                log('', 'info');
                log('HTTP Status: ' + response.status + ' ' + response.statusText, 
                    response.ok ? 'success' : 'error');
                
                const data = await response.json();
                log('Response received: ' + JSON.stringify(data, null, 2), 'info');
                
                if (response.ok && data.success) {
                    log('', 'success');
                    log('✅ SUCCESS!', 'success');
                    log('Submission ID: ' + data.data.id, 'success');
                    log('File saved as: ' + data.data.file_name, 'success');
                    log('Status: ' + data.data.status, 'success');
                } else {
                    log('', 'error');
                    log('❌ FAILED: ' + data.message, 'error');
                    if (data.errors) {
                        log('Validation errors: ' + JSON.stringify(data.errors), 'error');
                    }
                }
                
            } catch (error) {
                log('', 'error');
                log('❌ NETWORK ERROR: ' + error.message, 'error');
                log('Check if server is running at http://127.0.0.1:8000', 'error');
            }
            
            log('', 'info');
            log('═══════════════════════════════════════', 'info');
            log('TEST COMPLETED', 'info');
            log('═══════════════════════════════════════', 'info');
        }
    </script>
</body>
</html>
