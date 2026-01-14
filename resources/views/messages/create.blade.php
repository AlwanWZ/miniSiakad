@extends('layouts.app')

@section('content')
<div style="padding: 24px; background: white; min-height: 100vh;">
    <style>
        html.dark-mode {
            background: #0f172a;
        }

        html.dark-mode .message-container {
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

        .message-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .page-header {
            background: linear-gradient(135deg, #10b981, #059669);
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
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .form-group-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 768px) {
            .form-group-row {
                grid-template-columns: 1fr;
            }
        }

        .textarea {
            resize: vertical;
            min-height: 150px;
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

        .checkbox-item input[type="radio"],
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
            background: #10b981;
            color: white;
        }

        .btn-primary:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .btn-primary:disabled {
            background: #6ee7b7;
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

        .type-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
        }

        .type-dosen {
            background: #dbeafe;
            color: #1e40af;
        }

        .type-akademik {
            background: #fce7f3;
            color: #be125d;
        }

        .type-class {
            background: #d1fae5;
            color: #065f46;
        }

        .push-notif-options {
            background: #f0fdf4;
            padding: 16px;
            border-radius: 8px;
            margin-top: 16px;
            border: 1px solid #86efac;
        }

        html.dark-mode .push-notif-options {
            background: rgba(16, 185, 129, 0.1);
            border-color: #334155;
        }

        .preview-section {
            background: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            margin-top: 24px;
            border-left: 4px solid #10b981;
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

        .message-preview-box {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            margin-top: 12px;
        }

        html.dark-mode .message-preview-box {
            background: #1e293b;
            border-color: #334155;
        }

        .message-preview-title {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        html.dark-mode .message-preview-title {
            color: #f1f5f9;
        }

        .message-preview-content {
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        html.dark-mode .message-preview-content {
            color: #cbd5e1;
        }

        .word-count {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 8px;
        }

        html.dark-mode .word-count {
            color: #64748b;
        }
    </style>

    <div class="message-container">
        <!-- Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-envelope"></i> Send Message to Students
            </h1>
            <p>Communicate with students via message and push notification</p>
        </div>

        <!-- Messages -->
        <div id="messageContainer"></div>

        <!-- Form -->
        <form id="messageForm" onsubmit="handleSubmit(event)">
            @csrf

            <!-- Basic Info -->
            <div class="card">
                <h3 style="margin-top: 0; margin-bottom: 20px; color: #10b981;">
                    <i class="fas fa-info-circle"></i> Message Information
                </h3>

                <!-- Message Type -->
                <div class="form-group">
                    <label for="messageType">Message Type *</label>
                    <select id="messageType" class="form-control" required onchange="updatePreview()">
                        <option value="">-- Select message type --</option>
                        <option value="dosen">From Lecturer (Dosen)</option>
                        <option value="akademik">From Academic Office (Akademik)</option>
                        <option value="class">Class Announcement</option>
                    </select>
                </div>

                <!-- Recipient Selection -->
                <div class="form-group">
                    <label>Send to which students? *</label>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="radio" id="recipAllStudents" name="recipients" value="all-students" checked onchange="updatePreview()">
                            <label for="recipAllStudents">All Students</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="radio" id="recipCourse" name="recipients" value="course-specific" onchange="toggleCourseSelect()">
                            <label for="recipCourse">Specific Course</label>
                        </div>
                    </div>
                </div>

                <!-- Course Selection (conditional) -->
                <div id="courseSelectGroup" style="display: none;">
                    <div class="form-group">
                        <label for="courseSelect">Select Course *</label>
                        <select id="courseSelect" class="form-control" onchange="updatePreview()">
                            <option value="">-- Select a course --</option>
                            <option value="PAM101">PAM101 - Dasar Pemrograman</option>
                            <option value="PAM102">PAM102 - Struktur Data</option>
                            <option value="WEB101">WEB101 - Web Development</option>
                            <option value="DB101">DB101 - Database Design</option>
                            <option value="ALG101">ALG101 - Algorithms</option>
                        </select>
                    </div>
                </div>

                <!-- Subject -->
                <div class="form-group">
                    <label for="subject">Subject / Title *</label>
                    <input type="text" id="subject" class="form-control" placeholder="e.g., Important: Exam Schedule Changed" required onchange="updatePreview()" oninput="updatePreview()">
                </div>

                <!-- Message Content -->
                <div class="form-group">
                    <label for="content">Message Content *</label>
                    <textarea id="content" class="form-control textarea" placeholder="Write your message here..." required oninput="updateWordCount()"></textarea>
                    <div class="word-count">
                        <span id="wordCount">0</span> characters
                    </div>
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
                        <label for="sendPushNotif">Send push notification along with message</label>
                    </div>
                </div>

                <div id="pushOptions" style="margin-top: 16px;">
                    <!-- Notification Title -->
                    <div class="form-group">
                        <label for="notifTitle">Notification Title *</label>
                        <input type="text" id="notifTitle" class="form-control" placeholder="e.g., New Message from Lecturer" required>
                    </div>

                    <!-- Notification Message -->
                    <div class="form-group">
                        <label for="notifMessage">Notification Message (Short) *</label>
                        <textarea id="notifMessage" class="form-control" style="min-height: 80px;" placeholder="Brief message for notification (max 150 chars)..." required oninput="updateNotifWordCount()"></textarea>
                        <div class="word-count">
                            <span id="notifWordCount">0</span> / 150 characters
                        </div>
                    </div>

                    <!-- Send Immediately or Scheduled -->
                    <div class="form-group">
                        <label for="notifTiming">When to send notification? *</label>
                        <select id="notifTiming" class="form-control" onchange="toggleScheduleTime()" required>
                            <option value="immediately">Send immediately</option>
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
                </div>
            </div>

            <!-- Preview Section -->
            <div class="preview-section">
                <h4 style="margin-top: 0; margin-bottom: 16px;">
                    <i class="fas fa-eye"></i> Preview
                </h4>
                <div class="preview-item">
                    <span class="preview-label">Message Type:</span>
                    <span class="preview-value">
                        <span class="type-badge" id="previewTypeDisplay" style="display: none;"></span>
                        <span id="previewType">-</span>
                    </span>
                </div>
                <div class="preview-item">
                    <span class="preview-label">Recipients:</span>
                    <span class="preview-value" id="previewRecipients">-</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label">Subject:</span>
                    <span class="preview-value" id="previewSubject">-</span>
                </div>

                <div style="margin-top: 16px;">
                    <div class="preview-label" style="margin-bottom: 8px;">Message Preview:</div>
                    <div class="message-preview-box">
                        <div class="message-preview-title" id="previewMessageTitle">-</div>
                        <div class="message-preview-content" id="previewMessageContent">-</div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-paper-plane"></i>
                    Send Message & Notification
                </button>
                <button type="reset" class="btn btn-secondary" onclick="resetForm()">
                    <i class="fas fa-redo"></i>
                    Reset Form
                </button>
                <a href="{{ route('messages.index') }}" class="btn btn-secondary" style="text-decoration: none; display: inline-flex;">
                    <i class="fas fa-arrow-left"></i>
                    Back to Messages
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Set minimum dates
    document.getElementById('notifDate').min = new Date().toISOString().split('T')[0];

    // Real-time preview updates
    document.getElementById('messageType').addEventListener('change', updatePreview);
    document.getElementById('subject').addEventListener('input', updatePreview);
    document.getElementById('content').addEventListener('input', updatePreview);

    function toggleCourseSelect() {
        const courseGroup = document.getElementById('courseSelectGroup');
        const isCourseSpecific = document.getElementById('recipCourse').checked;
        courseGroup.style.display = isCourseSpecific ? 'block' : 'none';
        document.getElementById('courseSelect').required = isCourseSpecific;
        updatePreview();
    }

    function updatePreview() {
        // Message Type
        const messageType = document.getElementById('messageType').value;
        const typeDisplay = document.getElementById('previewTypeDisplay');
        const typeText = {
            'dosen': 'From Lecturer',
            'akademik': 'From Academic',
            'class': 'Class Announcement'
        };

        if (messageType) {
            typeDisplay.textContent = typeText[messageType];
            typeDisplay.className = `type-badge type-${messageType}`;
            typeDisplay.style.display = 'inline-block';
            document.getElementById('previewType').textContent = '';
        } else {
            typeDisplay.style.display = 'none';
            document.getElementById('previewType').textContent = '-';
        }

        // Recipients
        const isCourseSpecific = document.getElementById('recipCourse').checked;
        if (isCourseSpecific) {
            const course = document.getElementById('courseSelect').value;
            document.getElementById('previewRecipients').textContent = course ? `Students in ${course}` : '-';
        } else {
            document.getElementById('previewRecipients').textContent = 'All Students';
        }

        // Subject
        const subject = document.getElementById('subject').value;
        document.getElementById('previewSubject').textContent = subject || '-';

        // Message Preview
        const messageTitle = subject || 'Untitled Message';
        const messageContent = document.getElementById('content').value || '(No content)';
        document.getElementById('previewMessageTitle').textContent = messageTitle;
        document.getElementById('previewMessageContent').textContent = messageContent;
    }

    function togglePushOptions() {
        const pushOptions = document.getElementById('pushOptions');
        const sendNotif = document.getElementById('sendPushNotif').checked;
        pushOptions.style.display = sendNotif ? 'block' : 'none';
        
        // Update required
        document.getElementById('notifTitle').required = sendNotif;
        document.getElementById('notifMessage').required = sendNotif;
        document.getElementById('notifTiming').required = sendNotif;
    }

    function toggleScheduleTime() {
        const timing = document.getElementById('notifTiming').value;
        const scheduleGroup = document.getElementById('scheduleTimeGroup');
        scheduleGroup.style.display = timing === 'scheduled' ? 'block' : 'none';
        
        // Update required
        document.getElementById('notifDate').required = timing === 'scheduled';
        document.getElementById('notifTime').required = timing === 'scheduled';
    }

    function updateWordCount() {
        const content = document.getElementById('content').value;
        document.getElementById('wordCount').textContent = content.length;
    }

    function updateNotifWordCount() {
        const content = document.getElementById('notifMessage').value;
        document.getElementById('notifWordCount').textContent = content.length;
    }

    function resetForm() {
        document.getElementById('messageForm').reset();
        document.getElementById('pushOptions').style.display = 'block';
        document.getElementById('scheduleTimeGroup').style.display = 'none';
        document.getElementById('courseSelectGroup').style.display = 'none';
        updateWordCount();
        updateNotifWordCount();
        updatePreview();
    }

    async function handleSubmit(event) {
        event.preventDefault();

        const btn = document.getElementById('submitBtn');
        btn.disabled = true;

        try {
            const formData = {
                messageType: document.getElementById('messageType').value,
                subject: document.getElementById('subject').value,
                content: document.getElementById('content').value,
                recipients: document.querySelector('input[name="recipients"]:checked').value,
                courseId: document.getElementById('recipCourse').checked ? document.getElementById('courseSelect').value : null,
                sendPushNotif: document.getElementById('sendPushNotif').checked,
                notification: {
                    title: document.getElementById('notifTitle').value,
                    message: document.getElementById('notifMessage').value,
                    timing: document.getElementById('notifTiming').value,
                    scheduledDate: document.getElementById('notifDate').value,
                    scheduledTime: document.getElementById('notifTime').value
                }
            };

            // Submit to backend
            const response = await fetch('/api/messages/send', {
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
            
            showMessage('success', '✅ Message sent successfully! Push notification will be delivered to students.');
            
            setTimeout(() => {
                window.location.href = '{{ route("messages.index") }}';
            }, 2000);

        } catch (error) {
            console.error('Error:', error);
            showMessage('error', '❌ Failed to send message: ' + error.message);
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
