@extends('layouts.app')

@section('content')
<div style="padding: 24px; background: white; min-height: 100vh;">
    <style>
        html.dark-mode {
            background: #0f172a;
        }

        html.dark-mode .task-container {
            background: #1e293b;
            color: #f1f5f9;
        }

        html.dark-mode .form-group label {
            color: #cbd5e1;
        }

        html.dark-mode .form-control {
            background: #0f172a;
            color: #f1f5f9;
            border-color: #334155;
        }

        html.dark-mode .form-control:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1);
        }

        html.dark-mode .form-control::placeholder {
            color: #64748b;
        }

        html.dark-mode .btn-primary {
            background: #3b82f6;
        }

        html.dark-mode .btn-primary:hover {
            background: #1d4ed8;
        }

        html.dark-mode .card {
            background: #0f172a;
            border-color: #334155;
            color: #f1f5f9;
        }

        html.dark-mode .success-message {
            background: rgba(16, 185, 129, 0.15);
            color: #86efac;
            border-color: #10b981;
        }

        html.dark-mode .error-message {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border-color: #ef4444;
        }

        .task-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 32px;
            border-radius: 12px;
            margin-bottom: 32px;
        }

        .page-header h1 {
            margin: 0 0 8px 0;
            font-size: 28px;
            font-weight: 700;
        }

        .page-header p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1e293b;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-group-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 768px) {
            .form-group-row,
            .form-group-row-3 {
                grid-template-columns: 1fr;
            }
        }

        .textarea {
            resize: vertical;
            min-height: 120px;
        }

        .checkbox-group {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .checkbox-item label {
            margin: 0;
            cursor: pointer;
            font-weight: 500;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 32px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-primary:disabled {
            background: #93c5fd;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #1e293b;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .card {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-top: 24px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            border-left: 4px solid;
            margin-bottom: 16px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .success-message {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
        }

        .error-message {
            background: #fee2e2;
            border-color: #ef4444;
            color: #7f1d1d;
        }

        .info-message {
            background: #dbeafe;
            border-color: #3b82f6;
            color: #1e40af;
        }

        .loading-spinner {
            width: 16px;
            height: 16px;
            border: 2px solid #e2e8f0;
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .select-wrapper {
            position: relative;
        }

        .form-control[type="date"],
        .form-control[type="time"] {
            cursor: pointer;
        }

        .course-info {
            background: #f8fafc;
            padding: 12px;
            border-radius: 6px;
            font-size: 13px;
            color: #64748b;
            margin-top: 8px;
        }

        html.dark-mode .course-info {
            background: #0f172a;
            color: #cbd5e1;
            border: 1px solid #334155;
        }

        .push-notif-options {
            background: #f0f9ff;
            padding: 16px;
            border-radius: 8px;
            margin-top: 16px;
            border: 1px solid #bfdbfe;
        }

        html.dark-mode .push-notif-options {
            background: rgba(59, 130, 246, 0.1);
            border-color: #334155;
        }

        .preview-section {
            background: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            margin-top: 24px;
            border-left: 4px solid #3b82f6;
        }

        html.dark-mode .preview-section {
            background: #0f172a;
            border-color: #475569;
            color: #cbd5e1;
        }

        .preview-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        html.dark-mode .preview-item {
            border-bottom-color: #334155;
        }

        .preview-item:last-child {
            border-bottom: none;
        }

        .preview-label {
            color: #64748b;
            font-weight: 500;
        }

        html.dark-mode .preview-label {
            color: #94a3b8;
        }

        .preview-value {
            color: #1e293b;
            font-weight: 600;
        }

        html.dark-mode .preview-value {
            color: #f1f5f9;
        }
    </style>

    <div class="task-container">
        <!-- Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-plus-circle"></i> Create New Task
            </h1>
            <p>Add a new assignment for students</p>
        </div>

        <!-- Messages -->
        <div id="messageContainer"></div>

        <!-- Form -->
        <form id="taskForm" onsubmit="handleSubmit(event)">
            @csrf

            <!-- Basic Info -->
            <div class="card">
                <h3 style="margin-top: 0; margin-bottom: 20px; color: #3b82f6;">
                    <i class="fas fa-info-circle"></i> Task Information
                </h3>

                <!-- Course Selection -->
                <div class="form-group">
                    <label for="course">Course / Mata Kuliah *</label>
                    <select id="course" class="form-control" required onchange="updateCourseInfo()">
                        <option value="">-- Select a course --</option>
                        <option value="PAM101">PAM101 - Dasar Pemrograman</option>
                        <option value="PAM102">PAM102 - Struktur Data</option>
                        <option value="WEB101">WEB101 - Web Development</option>
                        <option value="DB101">DB101 - Database Design</option>
                        <option value="ALG101">ALG101 - Algorithms</option>
                    </select>
                    <div class="course-info" id="courseInfo" style="display: none;"></div>
                </div>

                <!-- Title -->
                <div class="form-group">
                    <label for="title">Task Title *</label>
                    <input type="text" id="title" class="form-control" placeholder="e.g., Assignment 1 - Build a Calculator" required>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" class="form-control textarea" placeholder="Task details, requirements, and instructions..."></textarea>
                </div>

                <!-- Deadline -->
                <div class="form-group-row">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="deadlineDate">Deadline Date *</label>
                        <input type="date" id="deadlineDate" class="form-control" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="deadlineTime">Deadline Time *</label>
                        <input type="time" id="deadlineTime" class="form-control" value="23:59" required>
                    </div>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label for="status">Task Status *</label>
                    <select id="status" class="form-control" required>
                        <option value="open">Open (Students can submit)</option>
                        <option value="closed">Closed (No submissions)</option>
                    </select>
                </div>
            </div>

            <!-- Push Notification Settings -->
            <div class="card">
                <h3 style="margin-top: 0; margin-bottom: 20px; color: #ef4444;">
                    <i class="fas fa-bell"></i> Push Notification Settings
                </h3>

                <div class="push-notif-options">
                    <div class="checkbox-item">
                        <input type="checkbox" id="sendPushNotif" checked onchange="togglePushOptions()">
                        <label for="sendPushNotif">Send push notification to students</label>
                    </div>
                </div>

                <div id="pushOptions" style="margin-top: 16px;">
                    <!-- Notification Title -->
                    <div class="form-group">
                        <label for="notifTitle">Notification Title *</label>
                        <input type="text" id="notifTitle" class="form-control" placeholder="e.g., New Assignment Available" required>
                    </div>

                    <!-- Notification Message -->
                    <div class="form-group">
                        <label for="notifMessage">Notification Message *</label>
                        <textarea id="notifMessage" class="form-control textarea" placeholder="Message that will be sent to students..." required></textarea>
                    </div>

                    <!-- Send Immediately or Scheduled -->
                    <div class="form-group">
                        <label for="notifTiming">When to send notification? *</label>
                        <select id="notifTiming" class="form-control" onchange="toggleScheduleTime()" required>
                            <option value="immediately">Send immediately after creation</option>
                            <option value="scheduled">Send at scheduled time</option>
                        </select>
                    </div>

                    <!-- Scheduled Time -->
                    <div id="scheduleTimeGroup" style="display: none;">
                        <div class="form-group-row">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="notifDate">Date to send *</label>
                                <input type="date" id="notifDate" class="form-control">
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="notifTime">Time to send *</label>
                                <input type="time" id="notifTime" class="form-control" value="06:00">
                            </div>
                        </div>
                    </div>

                    <!-- Notification Recipients -->
                    <div class="form-group">
                        <label>Send to which students? *</label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="radio" id="recipAllCourse" name="recipients" value="all-course" checked>
                                <label for="recipAllCourse">All students in this course</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="radio" id="recipAllStudents" name="recipients" value="all-students">
                                <label for="recipAllStudents">All students</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preview Section -->
            <div class="preview-section">
                <h4 style="margin-top: 0; margin-bottom: 16px;">
                    <i class="fas fa-eye"></i> Preview
                </h4>
                <div class="preview-item">
                    <span class="preview-label">Course:</span>
                    <span class="preview-value" id="previewCourse">-</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label">Title:</span>
                    <span class="preview-value" id="previewTitle">-</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label">Deadline:</span>
                    <span class="preview-value" id="previewDeadline">-</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label">Status:</span>
                    <span class="preview-value" id="previewStatus">-</span>
                </div>
                <div class="preview-item" id="previewNotifItem" style="display: none;">
                    <span class="preview-label">Will send notification:</span>
                    <span class="preview-value" id="previewNotifStatus">Yes</span>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-paper-plane"></i>
                    Create Task & Send Notification
                </button>
                <button type="reset" class="btn btn-secondary" onclick="resetForm()">
                    <i class="fas fa-redo"></i>
                    Reset Form
                </button>
                <a href="{{ route('tasks') }}" class="btn btn-secondary" style="text-decoration: none; display: inline-flex;">
                    <i class="fas fa-arrow-left"></i>
                    Back to Tasks
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Set minimum deadline date to today
    document.getElementById('deadlineDate').min = new Date().toISOString().split('T')[0];
    document.getElementById('notifDate').min = new Date().toISOString().split('T')[0];

    // Real-time preview updates
    document.getElementById('course').addEventListener('change', updatePreview);
    document.getElementById('title').addEventListener('input', updatePreview);
    document.getElementById('deadlineDate').addEventListener('change', updatePreview);
    document.getElementById('deadlineTime').addEventListener('change', updatePreview);
    document.getElementById('status').addEventListener('change', updatePreview);
    document.getElementById('sendPushNotif').addEventListener('change', updatePreview);

    function updatePreview() {
        // Course
        const course = document.getElementById('course').value;
        document.getElementById('previewCourse').textContent = course || '-';

        // Title
        const title = document.getElementById('title').value;
        document.getElementById('previewTitle').textContent = title || '-';

        // Deadline
        const date = document.getElementById('deadlineDate').value;
        const time = document.getElementById('deadlineTime').value;
        if (date && time) {
            const dateObj = new Date(date + 'T' + time);
            document.getElementById('previewDeadline').textContent = dateObj.toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        } else {
            document.getElementById('previewDeadline').textContent = '-';
        }

        // Status
        const status = document.getElementById('status').value;
        document.getElementById('previewStatus').textContent = status === 'open' ? 'Open' : 'Closed';

        // Notification status
        const sendNotif = document.getElementById('sendPushNotif').checked;
        document.getElementById('previewNotifItem').style.display = sendNotif ? 'flex' : 'none';
    }

    function togglePushOptions() {
        const pushOptions = document.getElementById('pushOptions');
        const sendNotif = document.getElementById('sendPushNotif').checked;
        pushOptions.style.display = sendNotif ? 'block' : 'none';
        
        // Update required attribute
        document.getElementById('notifTitle').required = sendNotif;
        document.getElementById('notifMessage').required = sendNotif;
        document.getElementById('notifTiming').required = sendNotif;
        
        updatePreview();
    }

    function toggleScheduleTime() {
        const timing = document.getElementById('notifTiming').value;
        const scheduleGroup = document.getElementById('scheduleTimeGroup');
        scheduleGroup.style.display = timing === 'scheduled' ? 'block' : 'none';
        
        // Update required
        document.getElementById('notifDate').required = timing === 'scheduled';
        document.getElementById('notifTime').required = timing === 'scheduled';
    }

    function updateCourseInfo() {
        const course = document.getElementById('course').value;
        const courseInfo = document.getElementById('courseInfo');
        const courseDetails = {
            'PAM101': 'Dasar Pemrograman - 3 SKS - Dr. Budi Santoso',
            'PAM102': 'Struktur Data - 3 SKS - Dr. Ahmad Wijaya',
            'WEB101': 'Web Development - 3 SKS - Ir. Siti Nurhaliza',
            'DB101': 'Database Design - 3 SKS - Dr. Rini Setiawati',
            'ALG101': 'Algorithms - 3 SKS - Prof. Hendra Kusuma'
        };

        if (course && courseDetails[course]) {
            courseInfo.textContent = courseDetails[course];
            courseInfo.style.display = 'block';
        } else {
            courseInfo.style.display = 'none';
        }
    }

    function resetForm() {
        document.getElementById('taskForm').reset();
        document.getElementById('pushOptions').style.display = 'block';
        document.getElementById('scheduleTimeGroup').style.display = 'none';
        document.getElementById('courseInfo').style.display = 'none';
        updatePreview();
    }

    async function handleSubmit(event) {
        event.preventDefault();

        const btn = document.getElementById('submitBtn');
        btn.disabled = true;

        try {
            const formData = {
                course: document.getElementById('course').value,
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                deadline: document.getElementById('deadlineDate').value + ' ' + document.getElementById('deadlineTime').value,
                status: document.getElementById('status').value,
                sendPushNotif: document.getElementById('sendPushNotif').checked,
                notification: {
                    title: document.getElementById('notifTitle').value,
                    message: document.getElementById('notifMessage').value,
                    timing: document.getElementById('notifTiming').value,
                    scheduledDate: document.getElementById('notifDate').value,
                    scheduledTime: document.getElementById('notifTime').value,
                    recipients: document.querySelector('input[name="recipients"]:checked').value
                }
            };

            // Submit to backend
            const response = await fetch('/api/tasks/create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value,
                    'Authorization': `Bearer ${localStorage.getItem('auth_token') || ''}`
                },
                body: JSON.stringify(formData)
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const data = await response.json();
            
            showMessage('success', '✅ Task created successfully! Notification sent to students.');
            
            setTimeout(() => {
                window.location.href = '{{ route("tasks") }}';
            }, 2000);

        } catch (error) {
            console.error('Error:', error);
            showMessage('error', '❌ Failed to create task: ' + error.message);
        } finally {
            btn.disabled = false;
        }
    }

    function showMessage(type, message) {
        const container = document.getElementById('messageContainer');
        const alert = document.createElement('div');
        alert.className = `alert ${type}-message`;
        alert.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}" style="flex-shrink: 0;"></i>
            <span>${message}</span>
        `;
        container.innerHTML = '';
        container.appendChild(alert);
        
        if (type === 'success') {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }, 3000);
        }
    }

    // Initialize
    updatePreview();
</script>
@endsection
