<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $task->title }} - Detail Tugas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    <script>
        (function() {
            const savedTheme = localStorage.getItem('app_theme') || 'light';
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; min-height: 100vh; transition: background-color 0.3s ease, color 0.3s ease; }

        html.dark-mode body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }

        .container { max-width: 900px; margin: 0 auto; padding: 30px 24px; }
        
        .breadcrumb { display: flex; gap: 8px; align-items: center; margin-bottom: 24px; font-size: 13px; color: #64748b; }
        .breadcrumb a { color: #3b82f6; text-decoration: none; cursor: pointer; }
        .breadcrumb a:hover { text-decoration: underline; }

        .header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 30px; }
        .header-title { flex: 1; }
        .page-title { font-size: 32px; font-weight: 700; color: #1e293b; margin-bottom: 12px; }
        html.dark-mode .page-title { color: #f1f5f9; }

        .status-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .status-open { background: #d1fae5; color: #065f46; }
        .status-closed { background: #fee2e2; color: #991b1b; }

        .content-card { background: white; border-radius: 12px; padding: 28px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07); margin-bottom: 24px; }
        html.dark-mode .content-card { background: #1e293b !important; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important; }

        .task-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 28px; padding-bottom: 24px; border-bottom: 1px solid #e2e8f0; }
        html.dark-mode .task-meta { border-bottom-color: #334155 !important; }

        .meta-item { display: flex; gap: 12px; }
        .meta-icon { font-size: 20px; color: #3b82f6; }
        .meta-content { flex: 1; }
        .meta-label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
        html.dark-mode .meta-label { color: #94a3b8 !important; }
        .meta-value { font-size: 15px; font-weight: 600; color: #1e293b; margin-top: 4px; }
        html.dark-mode .meta-value { color: #f1f5f9 !important; }

        .description-section h3 { font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        html.dark-mode .description-section h3 { color: #f1f5f9; }
        .description-section h3 i { color: #f59e0b; }

        .description-text { font-size: 14px; line-height: 1.8; color: #475569; white-space: pre-wrap; word-wrap: break-word; }
        html.dark-mode .description-text { color: #cbd5e1 !important; }

        .action-buttons { display: flex; gap: 12px; }
        .btn { padding: 12px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .btn-primary { background: #3b82f6; color: white; }
        .btn-primary:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4); }
        .btn-secondary { background: white; color: #64748b; border: 2px solid #e2e8f0; }
        .btn-secondary:hover { background: #f8fafc; border-color: #cbd5e1; }
        html.dark-mode .btn-secondary { background: #1e293b !important; color: #cbd5e1 !important; border-color: #334155 !important; }
        html.dark-mode .btn-secondary:hover { background: #334155 !important; }

        .info-box { background: #f0f9ff; border-left: 4px solid #3b82f6; padding: 16px; border-radius: 6px; margin-top: 24px; font-size: 13px; color: #1e40af; }
        html.dark-mode .info-box { background: rgba(59, 130, 246, 0.1) !important; color: #93c5fd !important; border-left-color: #60a5fa !important; }

        @media (max-width: 768px) {
            .header { flex-direction: column; }
            .page-title { font-size: 24px; }
            .action-buttons { flex-direction: column; }
            .btn { width: 100%; justify-content: center; }
            .task-meta { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    @include('components.navbar')

    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a>
            <span>/</span>
            <a href="{{ route('tasks.index') }}">Tugas Akademik</a>
            <span>/</span>
            <span>{{ Str::limit($task->title, 40) }}</span>
        </div>

        <!-- Header -->
        <div class="header">
            <div class="header-title">
                <h1 class="page-title">{{ $task->title }}</h1>
                <span class="status-badge status-{{ $task->status }}">
                    {{ $task->status === 'open' ? '✓ Dibuka' : '✗ Ditutup' }}
                </span>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content-card">
            <!-- Meta Information -->
            <div class="task-meta">
                <div class="meta-item">
                    <div class="meta-icon"><i class="fas fa-book"></i></div>
                    <div class="meta-content">
                        <div class="meta-label">Mata Kuliah</div>
                        <div class="meta-value">{{ $task->course->name }} ({{ $task->course->code }})</div>
                    </div>
                </div>

                <div class="meta-item">
                    <div class="meta-icon"><i class="fas fa-user-tie"></i></div>
                    <div class="meta-content">
                        <div class="meta-label">Pengajar</div>
                        <div class="meta-value">{{ $task->course->getLecturerName() }}</div>
                    </div>
                </div>

                <div class="meta-item">
                    <div class="meta-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="meta-content">
                        <div class="meta-label">Deadline</div>
                        <div class="meta-value">{{ $task->deadline->format('d M Y, H:i') }}</div>
                    </div>
                </div>

                <div class="meta-item">
                    <div class="meta-icon"><i class="fas fa-clock"></i></div>
                    <div class="meta-content">
                        <div class="meta-label">Sisa Waktu</div>
                        <div class="meta-value">
                            @php
                                $now = now();
                                $deadline = $task->deadline;
                                $diff = $deadline->diffInDays($now);
                                if ($diff < 0) {
                                    echo 'Sudah terlewat ' . abs($diff) . ' hari';
                                } elseif ($diff === 0) {
                                    echo 'Hari ini';
                                } else {
                                    echo $diff . ' hari lagi';
                                }
                            @endphp
                        </div>
                    </div>
                </div>

                <div class="meta-item">
                    <div class="meta-icon"><i class="fas fa-calendar"></i></div>
                    <div class="meta-content">
                        <div class="meta-label">Dibuat</div>
                        <div class="meta-value">{{ $task->created_at->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="meta-item">
                    <div class="meta-icon"><i class="fas fa-edit"></i></div>
                    <div class="meta-content">
                        <div class="meta-label">Diperbarui</div>
                        <div class="meta-value">{{ $task->updated_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="description-section">
                <h3><i class="fas fa-align-left"></i> Deskripsi Tugas</h3>
                <div class="description-text">{{ $task->description }}</div>
            </div>

            <!-- Info Box -->
            @if($task->status === 'open')
                <div class="info-box">
                    <i class="fas fa-info-circle"></i> <strong>Status Terbuka:</strong> Anda dapat mengerjakan tugas ini. Pastikan untuk mengumpulkan sebelum deadline.
                </div>
            @else
                <div class="info-box" style="background: #fee2e2; border-left-color: #ef4444; color: #991b1b;">
                    <i class="fas fa-lock"></i> <strong>Status Ditutup:</strong> Tugas ini sudah ditutup. Anda tidak dapat lagi mengerjakan tugas ini.
                </div>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak
            </button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Tugas
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Theme toggle dari navbar (jika ada)
            const setupThemeButtons = function() {
                const buttons = document.querySelectorAll('[data-toggle-theme]');
                buttons.forEach(btn => {
                    if (!btn.hasListener) {
                        btn.addEventListener('click', function(e) {
                            e.preventDefault();
                            const html = document.documentElement;
                            const isDark = html.classList.contains('dark-mode');
                            const newTheme = isDark ? 'light' : 'dark';
                            
                            if (isDark) {
                                html.classList.remove('dark-mode');
                            } else {
                                html.classList.add('dark-mode');
                            }
                            localStorage.setItem('app_theme', newTheme);
                        });
                        btn.hasListener = true;
                    }
                });
            };
            
            setupThemeButtons();
            const observer = new MutationObserver(setupThemeButtons);
            observer.observe(document.body, { childList: true, subtree: true });
        });
    </script>
</body>
</html>
