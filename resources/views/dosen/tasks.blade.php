<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tugas - Mini Siakad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    <script>
        // Immediate theme initialization
        (function() {
            const savedTheme = localStorage.getItem('app_theme') || 'light';
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f8fafc; 
            color: #1e293b; 
            min-height: 100vh; 
            transition: background-color 0.3s ease, color 0.3s ease; 
        }

        html.dark-mode body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 30px 24px; }
        
        .page-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
        }

        .page-title { 
            font-size: 32px; 
            font-weight: 700; 
            color: #1e293b; 
            transition: color 0.3s ease; 
        }

        html.dark-mode .page-title { 
            color: #f1f5f9; 
        }

        .btn-primary { 
            padding: 12px 24px; 
            background: #3b82f6; 
            color: white; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: 600; 
            transition: all 0.3s ease; 
            display: flex; 
            align-items: center; 
            gap: 8px; 
        }

        .btn-primary:hover { 
            background: #2563eb; 
            transform: translateY(-2px); 
        }

        .tabs { 
            display: flex; 
            gap: 16px; 
            margin-bottom: 24px; 
            border-bottom: 2px solid #e2e8f0;
            overflow-x: auto;
        }

        .tab-btn { 
            padding: 12px 16px; 
            background: none; 
            border: none; 
            border-bottom: 3px solid transparent;
            color: #64748b; 
            cursor: pointer; 
            font-weight: 600; 
            font-size: 14px;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .tab-btn.active {
            color: #3b82f6;
            border-bottom-color: #3b82f6;
        }

        .tab-btn:hover {
            color: #1e293b;
        }

        .tasks-list {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        .task-item {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .task-item:hover {
            background: #f8fafc;
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .task-info {
            flex: 1;
        }

        .task-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .task-meta {
            font-size: 13px;
            color: #64748b;
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .task-stats {
            display: flex;
            gap: 24px;
            align-items: center;
            font-size: 13px;
        }

        .stat-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #eff6ff;
            color: #1e40af;
            border-radius: 6px;
            font-weight: 600;
        }

        .stat-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .stat-badge.graded {
            background: #d1fae5;
            color: #065f46;
        }

        .stat-badge.average {
            background: #f3e8ff;
            color: #5b21b6;
        }

        .btn-small {
            padding: 8px 16px;
            background: #dbeafe;
            color: #1e40af;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-small:hover {
            background: #bfdbfe;
        }

        .submissions-table {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead th {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .table tbody td {
            padding: 16px;
            font-size: 13px;
            color: #475569;
        }

        .student-name {
            font-weight: 600;
            color: #1e293b;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-submitted {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-late {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-graded {
            background: #d1fae5;
            color: #065f46;
        }

        .score-input {
            width: 60px;
            padding: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            text-align: center;
            font-weight: 600;
        }

        .feedback-input {
            width: 200px;
            max-width: 100%;
            padding: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
        }

        .empty-state i {
            font-size: 64px;
            color: #cbd5e1;
            margin-bottom: 16px;
        }

        .empty-state p {
            font-size: 16px;
            color: #64748b;
        }

        /* Dark Mode */
        html.dark-mode .tasks-list,
        html.dark-mode .submissions-table,
        html.dark-mode .empty-state {
            background: #1e293b !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important;
        }

        html.dark-mode .task-item {
            border-bottom-color: #334155 !important;
        }

        html.dark-mode .task-item:hover {
            background: #334155 !important;
        }

        html.dark-mode .task-title {
            color: #f1f5f9 !important;
        }

        html.dark-mode .task-meta,
        html.dark-mode .empty-state p {
            color: #94a3b8 !important;
        }

        html.dark-mode .stat-badge {
            background: #1e40af !important;
            color: #93c5fd !important;
        }

        html.dark-mode .table tbody tr {
            border-bottom-color: #334155 !important;
        }

        html.dark-mode .table tbody tr:hover {
            background: #334155 !important;
        }

        html.dark-mode .table tbody td,
        html.dark-mode .student-name {
            color: #cbd5e1 !important;
        }

        html.dark-mode .student-name {
            color: #f1f5f9 !important;
        }

        html.dark-mode .score-input,
        html.dark-mode .feedback-input {
            background: #0f172a !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        html.dark-mode .tabs {
            border-bottom-color: #334155 !important;
        }

        html.dark-mode .tab-btn {
            color: #94a3b8 !important;
        }

        html.dark-mode .tab-btn.active {
            color: #60a5fa !important;
            border-bottom-color: #60a5fa !important;
        }

        html.dark-mode .btn-small {
            background: #1e40af !important;
            color: #93c5fd !important;
        }

        html.dark-mode .btn-small:hover {
            background: #1e3a8a !important;
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }

            .task-item {
                flex-direction: column;
                gap: 12px;
            }

            .task-stats {
                flex-wrap: wrap;
            }

            .table {
                font-size: 12px;
            }

            .table tbody td {
                padding: 12px 8px;
            }

            .score-input,
            .feedback-input {
                width: 100% !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    @include('components.navbar')

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-tasks"></i> Manajemen Tugas
            </h1>
            <button class="btn-primary" onclick="alert('Fitur buat tugas akan segera datang!')">
                <i class="fas fa-plus"></i> Tugas Baru
            </button>
        </div>

        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('tasks')">
                <i class="fas fa-list"></i> Daftar Tugas
            </button>
            <button class="tab-btn" onclick="switchTab('submissions')">
                <i class="fas fa-file-upload"></i> Hasil Pengumpulan
            </button>
        </div>

        <!-- Tasks Tab -->
        <div id="tasksTab" class="tab-content">
            <div class="tasks-list">
                @forelse(auth()->user()->dosenTasks as $task)
                    <div class="task-item" onclick="selectTask({{ $task->id }})">
                        <div class="task-info">
                            <div class="task-title">{{ $task->title }}</div>
                            <div class="task-meta">
                                <span><i class="fas fa-calendar"></i> {{ $task->deadline->format('d M Y H:i') }}</span>
                                <span><i class="fas fa-book"></i> {{ $task->course->name }}</span>
                                <span><i class="fas fa-users"></i> {{ $task->submissions->count() }} pengumpul</span>
                            </div>
                        </div>
                        <div class="task-stats">
                            <span class="stat-badge">
                                <i class="fas fa-check-circle"></i>
                                {{ $task->getGradedCount() }}/{{ $task->getTotalSubmissions() }}
                            </span>
                            @if($task->getAverageScore())
                                <span class="stat-badge average">
                                    <i class="fas fa-star"></i>
                                    Rata-rata: {{ $task->getAverageScore() }}
                                </span>
                            @endif
                            <button class="btn-small" onclick="viewSubmissions({{ $task->id }}, event)">
                                <i class="fas fa-eye"></i> Lihat
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada tugas yang dibuat</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Submissions Tab -->
        <div id="submissionsTab" class="tab-content" style="display: none;">
            <div id="submissionsContainer" style="display: none;">
                <div style="margin-bottom: 20px;">
                    <h3 id="submissionTaskTitle" style="margin-bottom: 10px;"></h3>
                    <div id="submissionStats" style="display: flex; gap: 16px;"></div>
                </div>

                <div class="submissions-table">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Mahasiswa</th>
                                <th>NIM</th>
                                <th>File</th>
                                <th>Tanggal Kirim</th>
                                <th>Status</th>
                                <th>Nilai</th>
                                <th>Feedback</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="submissionsTableBody">
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="submissionsEmpty" class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Pilih tugas untuk melihat hasil pengumpulan</p>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
            
            event.target.closest('.tab-btn').classList.add('active');
            document.getElementById(tab + 'Tab').style.display = 'block';
        }

        async function viewSubmissions(taskId, e) {
            if (e) e.stopPropagation();
            
            switchTab('submissions');
            
            try {
                const response = await fetch(`/api/dosen/tasks/${taskId}/submissions`);
                const data = await response.json();

                if (!response.ok) {
                    alert('Error: ' + (data.error || 'Gagal load submissions'));
                    return;
                }

                document.getElementById('submissionTaskTitle').textContent = data.task.title;
                
                const statsHtml = `
                    <span class="stat-badge">Total: ${data.stats.total}</span>
                    <span class="stat-badge graded">Dinilai: ${data.stats.graded}</span>
                    <span class="stat-badge pending">Pending: ${data.stats.pending}</span>
                    ${data.stats.average_score ? `<span class="stat-badge average">Rata-rata: ${data.stats.average_score}</span>` : ''}
                `;
                document.getElementById('submissionStats').innerHTML = statsHtml;

                const tableBody = document.getElementById('submissionsTableBody');
                tableBody.innerHTML = '';

                data.submissions.forEach(sub => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="student-name">${sub.student_name}</td>
                        <td>${sub.nim}</td>
                        <td>
                            ${sub.has_file ? `
                                <a href="/api/submissions/${sub.id}/download" class="btn-small" style="text-decoration: none;">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            ` : '<span style="color: #cbd5e1;">-</span>'}
                        </td>
                        <td>${sub.submitted_at}</td>
                        <td>
                            <span class="status-badge status-${sub.status}">
                                ${sub.is_late && sub.status === 'submitted' ? '⚠ Terlambat' : sub.status}
                            </span>
                        </td>
                        <td>
                            <input type="number" class="score-input" min="0" max="100" value="${sub.score || ''}" 
                                   onchange="saveGrade(${sub.id}, this.value, document.getElementById('feedback-${sub.id}').value)"
                                   placeholder="Nilai">
                        </td>
                        <td>
                            <textarea class="feedback-input" id="feedback-${sub.id}" 
                                      placeholder="Feedback..." 
                                      onchange="saveGrade(${sub.id}, document.querySelector('input[min]').value, this.value)">${sub.feedback || ''}</textarea>
                        </td>
                        <td>
                            <button class="btn-small" onclick="deleteSubmission(${sub.id})" style="background: #fee2e2; color: #991b1b;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });

                document.getElementById('submissionsContainer').style.display = 'block';
                document.getElementById('submissionsEmpty').style.display = 'none';
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan. Cek browser console.');
            }
        }

        async function saveGrade(submissionId, score, feedback) {
            if (!score) {
                alert('Mohon masukkan nilai');
                return;
            }

            try {
                const response = await fetch(`/api/submissions/${submissionId}/grade`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        score: parseFloat(score),
                        feedback: feedback || null
                    })
                });

                const data = await response.json();
                if (response.ok) {
                    alert('Nilai berhasil disimpan');
                } else {
                    alert('Error: ' + (data.error || 'Gagal simpan'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            }
        }

        async function deleteSubmission(submissionId) {
            if (!confirm('Hapus submission ini?')) return;

            try {
                const response = await fetch(`/api/submissions/${submissionId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                });

                const data = await response.json();
                if (response.ok) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + (data.error || 'Gagal hapus'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            }
        }
    </script>
</body>
</html>
