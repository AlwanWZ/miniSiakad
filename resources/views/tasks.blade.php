@extends('layouts.app')

@section('title', 'Tugas Akademik - Mini Siakad')

@section('styles')
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; min-height: 100vh; transition: background-color 0.3s ease, color 0.3s ease; }

        html.dark-mode body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 30px 24px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-title { font-size: 32px; font-weight: 700; color: #1e293b; transition: color 0.3s ease; }
        html.dark-mode .page-title { color: #f1f5f9; }
        .btn-primary { padding: 12px 24px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; }
        .btn-primary:hover { background: #2563eb; transform: translateY(-2px); }
        .filters { display: flex; gap: 12px; margin-bottom: 24px; background: white; padding: 16px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07); }
        .filter-btn { padding: 8px 16px; background: #e2e8f0; color: #1e293b; border: 2px solid transparent; border-radius: 6px; cursor: pointer; font-weight: 500; transition: all 0.3s ease; }
        .filter-btn.active { background: #3b82f6; color: white; border-color: #1e40af; }
        .filter-btn:hover { background: #cbd5e1; }
        .task-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07); transition: all 0.3s ease; border-left: 4px solid #3b82f6; }
        .card:hover { box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1); transform: translateY(-4px); }
        .card.pending { border-left-color: #f59e0b; }
        .card.completed { border-left-color: #10b981; }
        .card-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px; }
        .card-title { font-size: 18px; font-weight: 700; color: #1e293b; }
        .card-badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-completed { background: #d1fae5; color: #065f46; }
        .badge-dosen { background: #ede9fe; color: #6d28d9; font-weight: 600; }
        .card-lecturer { font-size: 12px; color: #7c3aed; margin-left: 12px; display: inline-flex; align-items: center; gap: 4px; }
        .card-course { font-size: 13px; color: #64748b; margin-bottom: 12px; }
        .card-description { font-size: 14px; color: #475569; margin-bottom: 16px; line-height: 1.5; }
        .progress-section { margin-bottom: 16px; }
        .progress-label { display: flex; justify-content: space-between; font-size: 12px; color: #64748b; margin-bottom: 6px; }
        .progress-bar { width: 100%; height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden; }
        .progress-fill { height: 100%; background: linear-gradient(to right, #3b82f6, #60a5fa); transition: width 0.3s ease; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 16px; border-top: 1px solid #e2e8f0; }
        .deadline { font-size: 12px; color: #64748b; display: flex; align-items: center; gap: 4px; }
        .deadline i { color: #3b82f6; }
        .card-actions { display: flex; gap: 8px; }
        .btn-small { padding: 6px 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 500; transition: all 0.3s ease; }
        .btn-edit { background: #dbeafe; color: #1e40af; }
        .btn-edit:hover { background: #bfdbfe; }
        .btn-delete { background: #fee2e2; color: #991b1b; }
        .btn-delete:hover { background: #fecaca; }
        .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: 12px; }
        .empty-state i { font-size: 64px; color: #cbd5e1; margin-bottom: 16px; }
        .empty-state p { font-size: 16px; color: #64748b; }
        @media (max-width: 768px) { .page-header { flex-direction: column; gap: 16px; align-items: flex-start; } .task-grid { grid-template-columns: 1fr; } }
        /* Dark Mode Selectors for All Components */
        html.dark-mode .filters {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important;
        }

        html.dark-mode .filter-btn {
            background: #334155 !important;
            color: #cbd5e1 !important;
        }

        html.dark-mode .filter-btn.active {
            background: #3b82f6 !important;
            color: white !important;
        }

        html.dark-mode .filter-btn:hover {
            background: #475569 !important;
        }

        html.dark-mode .card {
            background: #1e293b !important;
            border-color: #334155 !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important;
        }

        html.dark-mode .card:hover {
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.4) !important;
        }

        html.dark-mode .card-title {
            color: #f1f5f9 !important;
        }

        html.dark-mode .card-course {
            color: #94a3b8 !important;
        }

        html.dark-mode .card-description {
            color: #cbd5e1 !important;
        }

        html.dark-mode .card-footer {
            border-top-color: #334155 !important;
        }

        /* Notification styles */
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        html.dark-mode .progress-label {
            color: #94a3b8 !important;
        }

        html.dark-mode .progress-bar {
            background: #334155 !important;
        }

        html.dark-mode .deadline {
            color: #94a3b8 !important;
        }

        html.dark-mode .btn-small {
            background: #334155 !important;
            color: #cbd5e1 !important;
        }

        html.dark-mode .btn-edit {
            background: #1e40af !important;
            color: #93c5fd !important;
        }

        html.dark-mode .btn-delete {
            background: #7f1d1d !important;
            color: #fca5a5 !important;
        }

        html.dark-mode .empty-state {
            background: #1e293b !important;
            color: #cbd5e1 !important;
        }

        html.dark-mode .empty-state i {
            color: #475569 !important;
        }

        html.dark-mode .empty-state p {
            color: #94a3b8 !important;
        }

        html.dark-mode .schedule-table {
            background: #1e293b !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important;
        }

        html.dark-mode .table-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%) !important;
        }

        html.dark-mode .table-row {
            border-bottom-color: #334155 !important;
        }

        html.dark-mode .table-cell {
            color: #cbd5e1 !important;
        }

        html.dark-mode .table-row:hover {
            background: #334155 !important;
        }

        html.dark-mode .notification-item {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important;
        }

        html.dark-mode .notification-item:hover {
            background: #334155 !important;
        }

        html.dark-mode .notification-title {
            color: #f1f5f9 !important;
        }

        html.dark-mode .notification-message {
            color: #cbd5e1 !important;
        }

        html.dark-mode .notification-time {
            color: #94a3b8 !important;
        }

        html.dark-mode .announcement-grid {
            gap: 24px;
        }

        html.dark-mode .badge {
            background: #334155 !important;
            color: #f1f5f9 !important;
        }

        html.dark-mode .form-control,
        html.dark-mode .form-select {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus {
            border-color: #60a5fa !important;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1) !important;
        }

        html.dark-mode .table {
            color: #cbd5e1 !important;
        }

        html.dark-mode .table thead th {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        html.dark-mode .table tbody tr {
            border-color: #334155 !important;
        }

        html.dark-mode .table tbody tr:hover {
            background: #1e293b !important;
        }

        html.dark-mode .table tbody td {
            color: #cbd5e1 !important;
        }

        html.dark-mode .badge-dosen {
            background: #3730a3 !important;
            color: #c4b5fd !important;
        }

        html.dark-mode .card-lecturer {
            color: #a78bfa !important;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-tasks"></i> Tugas Akademik
            </h1>
            <button class="btn-primary" onclick="openCreateTaskModal()">
                <i class="fas fa-plus"></i> Tugas Baru
            </button>
        </div>

        <div class="filters">
            <button class="filter-btn active" onclick="filterTasks('all')">Semua</button>
            <button class="filter-btn" onclick="filterTasks('pending')">Pending</button>
            <button class="filter-btn" onclick="filterTasks('completed')">Selesai</button>
        </div>

        <div class="task-grid">
            @php
                // Get both task types
                $personalTasks = auth()->user()->tasks()->latest()->get() ?? collect();
                $dosenTasks = auth()->user()->assignedDosenTasks() ?? collect();
            @endphp

            {{-- Display Personal Tasks --}}
            @forelse($personalTasks->sortByDesc('created_at') as $task)
                <div class="card {{ $task->status }}" data-status="{{ $task->status }}">
                    <div class="card-header">
                        <div class="card-title">{{ $task->title }}</div>
                        <div style="display: flex; gap: 6px;">
                            <span class="card-badge badge-{{ $task->status }}">{{ ucfirst($task->status) }}</span>
                            <span class="card-badge" style="background: {{ $task->level === 'easy' ? '#d1fae5' : ($task->level === 'medium' ? '#fef3c7' : '#fee2e2') }}; color: {{ $task->level === 'easy' ? '#065f46' : ($task->level === 'medium' ? '#92400e' : '#991b1b') }};">
                                @if($task->level === 'easy')
                                    <i class="fas fa-star"></i> Easy
                                @elseif($task->level === 'medium')
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i> Medium
                                @else
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i> Hard
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="card-course">
                        <i class="fas fa-book"></i> {{ $task->course }}
                    </div>
                    <div class="card-description">
                        {{ Str::limit($task->description, 100) }}
                    </div>
                    <div class="progress-section">
                        <div class="progress-label">
                            <span>Progress</span>
                            <span>{{ $task->progress }}%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $task->progress }}%"></div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="deadline">
                            <i class="fas fa-calendar-times"></i>
                            {{ $task->due_date->format('d M Y') }}
                        </div>
                        <div class="card-actions">
                            <button class="btn-small btn-edit" onclick="openEditTaskModal({{ $task->id }}, '{{ addslashes($task->title) }}', '{{ addslashes($task->description) }}', '{{ addslashes($task->course) }}', '{{ $task->due_date->format('Y-m-d') }}', {{ $task->progress }}, '{{ $task->status }}', '{{ $task->level }}')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn-small btn-delete" onclick="deleteTask({{ $task->id }})">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            @empty
            @endforelse

            {{-- Display Dosen Tasks --}}
            @forelse($dosenTasks->sortByDesc('created_at') as $task)
                @php
                    // Check if student has submitted this task
                    $submission = \App\Models\TaskSubmission::where('dosen_task_id', $task->id)
                        ->where('student_id', auth()->id())
                        ->first();
                    $hasSubmitted = $submission !== null;
                @endphp
                <div class="card pending" data-status="pending">
                    <div class="card-header">
                        <div class="card-title">{{ $task->title }}</div>
                        <div style="display: flex; gap: 6px;">
                            <span class="card-badge badge-dosen">📝 Dosen</span>
                            @if($hasSubmitted)
                                <span class="card-badge" style="background: #d1fae5; color: #065f46;">
                                    <i class="fas fa-check-circle"></i> Sudah Submit
                                </span>
                            @else
                                <span class="card-badge" style="background: #fef3c7; color: #92400e;">
                                    <i class="fas fa-clock"></i> Belum Submit
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-course">
                        <i class="fas fa-book"></i> {{ $task->course->name ?? 'Course' }}
                        <span class="card-lecturer">
                            <i class="fas fa-user"></i> {{ $task->course->getLecturerName() ?? 'Lecturer' }}
                        </span>
                    </div>
                    <div class="card-description">
                        {{ Str::limit($task->description, 100) }}
                    </div>
                    @if($hasSubmitted && $submission->submitted_at)
                        <div style="padding: 12px; background: #f0fdf4; border-radius: 6px; margin-bottom: 16px; font-size: 12px; color: #15803d;">
                            <i class="fas fa-info-circle"></i> Dikumpulkan: {{ $submission->submitted_at->format('d M Y H:i') }}
                            @if($submission->file_name)
                                <br><strong>File:</strong> {{ $submission->file_name }}
                            @endif
                        </div>
                    @endif
                    <div class="card-footer">
                        <div class="deadline">
                            <i class="fas fa-calendar-times"></i>
                            {{ $task->deadline->format('d M Y') ?? now()->format('d M Y') }}
                        </div>
                        <div class="card-actions">
                            @if(!$hasSubmitted)
                                <button 
                                    class="btn-small" 
                                    style="background: #dbeafe; color: #1e40af;"
                                    onclick="openSubmitTaskModal({{ $task->id }}, '{{ addslashes($task->title) }}')">
                                    <i class="fas fa-upload"></i> Submit
                                </button>
                            @else
                                <button 
                                    class="btn-small" 
                                    style="background: #d1fae5; color: #065f46;"
                                    onclick="viewSubmissionDetails({{ $submission->id }}, '{{ addslashes($task->title) }}')">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
            @endforelse

            {{-- Empty State --}}
            @if($personalTasks->isEmpty() && $dosenTasks->isEmpty())
                <div class="empty-state" style="grid-column: 1/-1;">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada tugas</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        function filterTasks(status) {
            const cards = document.querySelectorAll('.card');
            const buttons = document.querySelectorAll('.filter-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            cards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function openCreateTaskModal() {
            const modal = document.getElementById('createTaskModal');
            if (modal) modal.style.display = 'flex';
        }

        function closeCreateTaskModal() {
            const modal = document.getElementById('createTaskModal');
            if (modal) modal.style.display = 'none';
        }

        async function createTask(e) {
            e.preventDefault();
            
            const title = document.getElementById('taskTitle').value;
            const description = document.getElementById('taskDescription').value;
            const course = document.getElementById('taskCourse').value;
            const level = document.getElementById('taskLevel').value;
            const dueDate = document.getElementById('taskDueDate').value;
            const progress = document.getElementById('taskProgress').value;

            if (!title || !description || !course || !level || !dueDate) {
                alert('Semua field harus diisi!');
                return;
            }

            try {
                const response = await fetch('/tasks', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        title,
                        description,
                        course,
                        level,
                        due_date: dueDate,
                        progress: parseInt(progress),
                        status: 'pending',
                        task_type: 'user_created'
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    alert('✓ Tugas berhasil dibuat!');
                    closeCreateTaskModal();
                    // Reload page untuk menampilkan tugas baru
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    alert('Error: ' + (data.message || 'Gagal membuat tugas'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            }
        }

        function openEditTaskModal(taskId, title, description, course, dueDate, progress, status, level) {
            const modal = document.getElementById('editTaskModal');
            if (!modal) return;

            document.getElementById('editTaskId').value = taskId;
            document.getElementById('editTaskTitle').value = title;
            document.getElementById('editTaskDescription').value = description;
            document.getElementById('editTaskCourse').value = course;
            document.getElementById('editTaskLevel').value = level || 'medium';
            document.getElementById('editTaskDueDate').value = dueDate;
            document.getElementById('editTaskProgress').value = progress;
            document.getElementById('editTaskStatus').value = status;
            
            modal.style.display = 'flex';
        }

        function closeEditTaskModal() {
            const modal = document.getElementById('editTaskModal');
            if (modal) modal.style.display = 'none';
        }

        async function updateTask(e) {
            e.preventDefault();
            
            const taskId = document.getElementById('editTaskId').value;
            const title = document.getElementById('editTaskTitle').value;
            const description = document.getElementById('editTaskDescription').value;
            const course = document.getElementById('editTaskCourse').value;
            const level = document.getElementById('editTaskLevel').value;
            const dueDate = document.getElementById('editTaskDueDate').value;
            const progress = document.getElementById('editTaskProgress').value;
            const status = document.getElementById('editTaskStatus').value;

            try {
                const response = await fetch(`/tasks/${taskId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        title,
                        description,
                        course,
                        level,
                        due_date: dueDate,
                        progress: parseInt(progress),
                        status
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    alert('✓ Tugas berhasil diupdate!');
                    closeEditTaskModal();
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    alert('Error: ' + (data.message || 'Gagal update tugas'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            }
        }

        async function deleteTask(taskId) {
            if (!confirm('Yakin ingin menghapus tugas ini?')) return;

            try {
                const response = await fetch(`/tasks/${taskId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    alert('✓ Tugas berhasil dihapus!');
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    alert('Error: ' + (data.message || 'Gagal menghapus tugas'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            }
        }

        function openSubmitTaskModal(taskId, title) {
            const modal = document.getElementById('submitTaskModal');
            if (!modal) return;

            document.getElementById('submitTaskId').value = taskId;
            document.getElementById('submitTaskTitle').textContent = title;
            // Reset file input
            document.getElementById('submitTaskFile').value = '';
            document.getElementById('submitTaskNotes').value = '';
            document.getElementById('fileName').textContent = '';
            modal.style.display = 'flex';
        }

        function closeSubmitTaskModal() {
            const modal = document.getElementById('submitTaskModal');
            if (modal) {
                modal.style.display = 'none';
                document.getElementById('submitTaskFile').value = '';
                document.getElementById('submitTaskNotes').value = '';
            }
        }

        function viewSubmissionDetails(submissionId, title) {
            // Navigate ke detail submission page
            window.location.href = `/submissions/${submissionId}`;
        }

        async function submitTaskFile(e) {
            e.preventDefault();
            
            // Remove event if it was an event object
            if (e && typeof e.preventDefault === 'function') {
                // Already prevented above
            }

            const taskId = document.getElementById('submitTaskId').value;
            const fileInput = document.getElementById('submitTaskFile');
            const notes = document.getElementById('submitTaskNotes').value;
            const taskTitle = document.getElementById('submitTaskTitle').textContent;

            console.log('%c=== SUBMIT TASK MULAI ===', 'color: blue; font-size: 14px; font-weight: bold;');
            console.log('%cTask ID: ' + taskId, 'color: green;');
            console.log('%cTask Title: ' + taskTitle, 'color: green;');

            // ========== VALIDASI #1: File dipilih?
            if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                console.error('ERROR: File tidak dipilih');
                showNotification('❌ GAGAL: Pilih file terlebih dahulu!', 'error');
                return;
            }

            const file = fileInput.files[0];
            console.log('File dipilih:', file.name, '(' + (file.size / 1024).toFixed(2) + ' KB)');

            // ========== VALIDASI #2: Ukuran file <= 10MB?
            const maxSize = 10 * 1024 * 1024;
            if (file.size > maxSize) {
                console.error('ERROR: File terlalu besar:', file.size, '>', maxSize);
                showNotification('❌ GAGAL: File melebihi 10MB! (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)', 'error');
                return;
            }

            // ========== VALIDASI #3: Task ID valid?
            if (!taskId || taskId === '' || isNaN(taskId)) {
                console.error('ERROR: Task ID tidak valid:', taskId);
                showNotification('❌ GAGAL: Task ID tidak valid!', 'error');
                return;
            }

            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sedang mengirim...';
            submitBtn.disabled = true;

            // Build FormData
            const formData = new FormData();
            formData.append('file', file);
            formData.append('notes', notes || '');

            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('ERROR: CSRF token tidak ditemukan');
                showNotification('❌ GAGAL: Token keamanan tidak ditemukan!', 'error');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                return;
            }

            const endpoint = `/api/tasks/${taskId}/submit`;
            console.log('Endpoint:', endpoint);

            try {
                console.log('\n--- MENGIRIM REQUEST KE SERVER ---');
                const response = await fetch(endpoint, {
                    method: 'POST',
                    credentials: 'include',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken.content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                console.log('HTTP Status:', response.status, response.statusText);
                console.log('Response OK:', response.ok);

                let data;
                try {
                    data = await response.json();
                    console.log('Response Data:', data);
                } catch (parseError) {
                    console.error('ERROR: Tidak bisa parse JSON response');
                    showNotification('❌ GAGAL: Server error - response tidak valid', 'error');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    return;
                }

                // ========== CHECK RESPONSE
                if (!data) {
                    console.error('ERROR: Response data kosong');
                    showNotification('❌ GAGAL: Server tidak mengirim data!', 'error');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    return;
                }

                console.log('\n--- PROSES RESPONSE ---');
                console.log('success:', data.success);
                console.log('message:', data.message);
                console.log('data:', data.data);

                if (data.success === true) {
                    console.log('✅ BERHASIL!');
                    
                    const statusMsg = data.data?.is_late 
                        ? '⚠️ TERLAMBAT' 
                        : '✅ TEPAT WAKTU';
                    
                    const successMsg = `✅ TUGAS BERHASIL DIKUMPULKAN!

� Judul: ${taskTitle}
�📄 File: ${file.name}
📊 Ukuran: ${(file.size / 1024).toFixed(2)} KB
⏰ Status: ${statusMsg}

✔️ Data sudah tersimpan di database
✔️ Dosen akan memeriksa tugas Anda`;
                    
                    console.log('Menampilkan notifikasi sukses');
                    showNotification(successMsg, 'success');
                    
                    closeSubmitTaskModal();
                    
                    console.log('Reload page dalam 3 detik...');
                    setTimeout(() => {
                        window.location.reload();
                    }, 3000);
                } else {
                    console.error('❌ Server returned success=false');
                    const errorMsg = data.message || 'Gagal submit tugas (no message)';
                    console.error('Error message:', errorMsg);
                    
                    let fullErrorMsg = '❌ GAGAL SUBMIT TUGAS!\n\n' + errorMsg;
                    
                    if (data.errors) {
                        console.error('Validation errors:', data.errors);
                        fullErrorMsg += '\n\nDetail Error:\n';
                        for (let field in data.errors) {
                            fullErrorMsg += '• ' + field + ': ' + data.errors[field].join(', ') + '\n';
                        }
                    }
                    
                    showNotification(fullErrorMsg, 'error');
                }
            } catch (error) {
                console.error('❌ EXCEPTION CAUGHT:', error);
                console.error('Error message:', error.message);
                
                let errorMsg = 'GAGAL terhubung ke server';
                if (error.message && error.message.includes('fetch')) {
                    errorMsg = 'GAGAL: Network error - cek koneksi internet Anda!';
                } else if (error.message) {
                    errorMsg = error.message;
                }
                
                showNotification('❌ TERJADI KESALAHAN!\n\n' + errorMsg, 'error');
            } finally {
                console.log('\n=== SUBMIT TASK SELESAI ===\n');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        }

        // Helper function untuk menampilkan notifikasi dengan JELAS
        function showNotification(message, type = 'info') {
            const notifDiv = document.createElement('div');
            
            // Color mapping
            const colors = {
                success: { bg: '#10b981', border: '#059669', icon: '✅' },
                error: { bg: '#ef4444', border: '#dc2626', icon: '❌' },
                info: { bg: '#3b82f6', border: '#1d4ed8', icon: 'ℹ️' }
            };
            
            const config = colors[type] || colors.info;
            
            notifDiv.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${config.bg};
                color: white;
                padding: 20px 24px;
                border-radius: 12px;
                border-left: 5px solid ${config.border};
                z-index: 9999;
                box-shadow: 0 10px 25px rgba(0,0,0,0.3);
                max-width: 450px;
                animation: slideIn 0.3s ease-out;
                line-height: 1.6;
                font-size: 15px;
                word-wrap: break-word;
                font-weight: 500;
            `;
            
            // Split message by newline
            const lines = message.split('\n').map(line => line.trim()).filter(line => line);
            
            let html = '';
            lines.forEach((line, idx) => {
                if (idx === 0) {
                    // First line is bold
                    html += `<div style="font-size: 16px; font-weight: 700; margin-bottom: 8px;">${line}</div>`;
                } else {
                    // Other lines are normal
                    html += `<div style="margin: 6px 0; font-size: 14px; opacity: 0.95;">${line}</div>`;
                }
            });
            
            notifDiv.innerHTML = html;
            document.body.appendChild(notifDiv);
            
            console.log(`[${type.toUpperCase()}] ${message.split('\n')[0]}`);
            
            setTimeout(() => {
                notifDiv.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => notifDiv.remove(), 300);
            }, type === 'success' ? 5000 : 7000);
        }

        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            const createModal = document.getElementById('createTaskModal');
            const editModal = document.getElementById('editTaskModal');
            if (e.target === createModal) closeCreateTaskModal();
            if (e.target === editModal) closeEditTaskModal();
        });
    </script>

    <!-- Create Task Modal -->
    <div id="createTaskModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0; color: #1e293b; font-size: 24px;">
                    <i class="fas fa-plus-circle" style="margin-right: 8px; color: #3b82f6;"></i>
                    Buat Tugas Baru
                </h2>
                <button onclick="closeCreateTaskModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #94a3b8;">×</button>
            </div>
            
            <form onsubmit="createTask(event)">
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Judul Tugas *</label>
                    <input type="text" id="taskTitle" placeholder="Masukkan judul tugas" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;" />
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Deskripsi *</label>
                    <textarea id="taskDescription" placeholder="Masukkan deskripsi tugas" required rows="4" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit; resize: vertical;"></textarea>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Mata Kuliah *</label>
                    <input type="text" id="taskCourse" placeholder="Contoh: Pemrograman Web" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;" />
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Level Kesulitan *</label>
                    <select id="taskLevel" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;">
                        <option value="">Pilih Level</option>
                        <option value="easy">Easy - Mudah</option>
                        <option value="medium" selected>Medium - Sedang</option>
                        <option value="hard">Hard - Sulit</option>
                    </select>
                </div>div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Deadline *</label>
                        <input type="date" id="taskDueDate" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;" />
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Progress (%)</label>
                        <input type="number" id="taskProgress" min="0" max="100" value="0" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;" />
                    </div>
                </div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" onclick="closeCreateTaskModal()" style="padding: 10px 20px; background: #e2e8f0; color: #1e293b; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Batal</button>
                    <button type="submit" style="padding: 10px 24px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                        <i class="fas fa-save" style="margin-right: 6px;"></i> Buat Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Task Modal -->
    <div id="editTaskModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0; color: #1e293b; font-size: 24px;">
                    <i class="fas fa-edit" style="margin-right: 8px; color: #3b82f6;"></i>
                    Edit Tugas
                </h2>
                <button onclick="closeEditTaskModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #94a3b8;">×</button>
            </div>
            
            <form onsubmit="updateTask(event)">
                <input type="hidden" id="editTaskId" />

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Judul Tugas *</label>
                    <input type="text" id="editTaskTitle" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;" />
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Deskripsi *</label>
                    <textarea id="editTaskDescription" required rows="4" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit; resize: vertical;"></textarea>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Mata Kuliah *</label>
                    <input type="text" id="editTaskCourse" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;" />
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Level Kesulitan *</label>
                    <select id="editTaskLevel" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;">
                        <option value="easy">Easy - Mudah</option>
                        <option value="medium">Medium - Sedang</option>
                        <option value="hard">Hard - Sulit</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Deadline *</label>
                        <input type="date" id="editTaskDueDate" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;" />
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Progress (%)</label>
                        <input type="number" id="editTaskProgress" min="0" max="100" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;" />
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Status</label>
                    <select id="editTaskStatus" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit;">
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" onclick="closeEditTaskModal()" style="padding: 10px 20px; background: #e2e8f0; color: #1e293b; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Batal</button>
                    <button type="submit" style="padding: 10px 24px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                        <i class="fas fa-save" style="margin-right: 6px;"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Task Submission Modal - Include dari Component -->
    @include('components.task-submission-modal')

    <script>
        // DEBUG TEST - Check if form submit works
        console.log('%c🔍 DEBUG: Page Loaded', 'color: cyan; font-size: 12px;');
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('%c✅ DOM Loaded', 'color: green; font-size: 12px;');
            
            // Check modal exists
            const modal = document.getElementById('submitTaskModal');
            console.log('%cModal exists:', modal ? '✅ YES' : '❌ NO', 'color: ' + (modal ? 'green' : 'red'));
            
            // Check form exists
            const form = document.getElementById('submitTaskForm');
            console.log('%cForm exists:', form ? '✅ YES' : '❌ NO', 'color: ' + (form ? 'green' : 'red'));
            
            // Check submitTaskFile function exists
            console.log('%csubmitTaskFile function:', typeof window.submitTaskFile === 'function' ? '✅ DEFINED' : '❌ NOT DEFINED', 'color: ' + (typeof window.submitTaskFile === 'function' ? 'green' : 'red'));
            
            // Add debug listener to form
            if (form) {
                form.addEventListener('submit', function(e) {
                    console.log('%c🔴 Form submit event fired!', 'color: red; font-size: 14px; font-weight: bold;');
                });
            }
            
            // Add test function for manual submit trigger
            window.testSubmit = function() {
                console.log('%c🟡 Manual test submit called', 'color: orange; font-size: 14px;');
                
                // Check form elements
                const form = document.getElementById('submitTaskForm');
                const fileInput = document.getElementById('submitTaskFile');
                const taskId = document.getElementById('submitTaskId');
                
                console.log('Form:', form ? '✅' : '❌');
                console.log('FileInput:', fileInput ? '✅' : '❌');
                console.log('TaskID input:', taskId ? '✅' : '❌');
                console.log('TaskID value:', taskId?.value || 'EMPTY');
                console.log('File selected:', fileInput?.files?.length > 0 ? '✅' : '❌');
                
                if (fileInput?.files?.length > 0) {
                    console.log('%c→ Trying to submit manually...', 'color: blue;');
                    submitTaskFile();
                } else {
                    console.log('%c→ Cannot submit: file missing!', 'color: red;');
                }
            };
            
            // Test auth endpoint to verify session works
            window.testAuth = function() {
                console.log('%c🔍 Testing auth endpoint...', 'color: purple; font-size: 14px;');
                fetch('/api/auth/test-auth', {
                    method: 'POST',
                    credentials: 'include',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                })
                .then(r => {
                    console.log('📍 Response status:', r.status, r.statusText);
                    return r.json();
                })
                .then(data => {
                    if (data.success) {
                        console.log('%c✅ Auth SUCCESSFUL!', 'color: green; font-weight: bold; font-size: 14px;', data);
                    } else {
                        console.log('%c❌ Auth FAILED!', 'color: red; font-weight: bold; font-size: 14px;', data);
                    }
                })
                .catch(err => console.error('%c❌ Auth error:', 'color: red; font-weight: bold;', err));
            };
            
            // Test public endpoint to see if session cookie is sent
            window.testPublic = function() {
                console.log('%c🟡 Testing public endpoint...', 'color: orange; font-size: 14px;');
                fetch('/api/test-public', {
                    method: 'POST',
                    credentials: 'include',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    }
                })
                .then(r => r.json())
                .then(data => {
                    console.log('%c📊 Public endpoint response:', 'color: orange; font-weight: bold;');
                    console.log('  Session ID:', data.session_id);
                    console.log('  Session keys:', data.session_data_keys);
                    console.log('  Has auth?:', data.session_has_auth);
                    console.log('  Cookies received:', data.cookies_received);
                    console.log('  Session cookie value:', data.laravel_session_cookie ? '✅ YES' : '❌ NO');
                    if (!data.laravel_session_cookie) {
                        console.log('%c⚠️  WARNING: Session cookie NOT being sent!', 'color: red; font-weight: bold;');
                    }
                })
                .catch(err => console.error('%c❌ Public test error:', 'color: red; font-weight: bold;', err));
            };
            
            // Auto-run auth test on page load
            console.log('%c⏳ Running diagnostic tests automatically...', 'color: orange; font-size: 12px;');
            setTimeout(function() {
                window.testPublic();
            }, 500);
            
            console.log('%cℹ️  Available test functions:', 'color: cyan; font-size: 12px;');
            console.log('%c  - testSubmit() = test form submission', 'color: cyan;');
            console.log('%c  - testAuth() = test auth endpoint', 'color: cyan;');
        });
    </script>
@endsection
