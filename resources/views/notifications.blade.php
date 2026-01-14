<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifikasi - Mini Siakad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    <script>
        const savedTheme = localStorage.getItem('app_theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; min-height: 100vh; transition: background-color 0.3s ease, color 0.3s ease; }

        html.dark-mode body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }
        .container { max-width: 100%; margin: 0 auto; padding: 24px 20px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; gap: 12px; flex-wrap: wrap; }
        .page-title { font-size: 28px; font-weight: 800; color: #1e293b; transition: color 0.3s ease; }
        html.dark-mode .page-title { color: #f1f5f9; }
        .btn-primary { padding: 10px 18px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; font-size: 13px; white-space: nowrap; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        .btn-danger { padding: 10px 18px; background: linear-gradient(135deg, #ef4444, #f87171); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; font-size: 13px; white-space: nowrap; }
        .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
        html.dark-mode .btn-danger { background: linear-gradient(135deg, #b91c1c, #dc2626); }
        html.dark-mode .btn-danger:hover { background: linear-gradient(135deg, #991b1b, #b91c1c); }
        .filters { display: flex; gap: 12px; margin-bottom: 20px; background: white; padding: 14px 16px; border-radius: 10px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); flex-wrap: wrap; border: 1px solid #e2e8f0; }
        .filter-btn { padding: 8px 16px; background: #e2e8f0; color: #1e293b; border: 2px solid transparent; border-radius: 6px; cursor: pointer; font-weight: 500; transition: all 0.3s ease; }
        .filter-btn.active { background: #3b82f6; color: white; }
        .notification-list { display: flex; flex-direction: column; gap: 12px; }
        .notification-item { background: white; padding: 18px; border-radius: 10px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); border-left: 4px solid #3b82f6; display: flex; gap: 14px; transition: all 0.3s ease; border: 1px solid #e2e8f0; }
        .notification-item.unread { background: #f0f9ff; }
        .notification-item:hover { box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1); }
        .notification-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0; }
        .icon-task { background: #dbeafe; color: #1e40af; border-left: 4px solid #3b82f6; }
        .icon-message { background: #dcfce7; color: #166534; border-left: 4px solid #10b981; }
        .icon-attendance { background: #fce7f3; color: #831843; border-left: 4px solid #ec4899; }
        .icon-announcement { background: #fed7aa; color: #92400e; border-left: 4px solid #f59e0b; }
        .notification-content { flex: 1; }
        .notification-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px; }
        .notification-title { font-size: 16px; font-weight: 600; color: #1e293b; }
        .notification-time { font-size: 12px; color: #64748b; }
        .notification-from { font-size: 13px; color: #64748b; margin-bottom: 8px; }
        .notification-message { font-size: 14px; color: #475569; line-height: 1.5; }
        .notification-actions { display: flex; gap: 8px; margin-top: 12px; }
        .btn-action { padding: 6px 12px; background: #e2e8f0; color: #1e293b; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 500; transition: all 0.3s ease; }
        .btn-action:hover { background: #cbd5e1; }
        .unread-badge { width: 10px; height: 10px; background: #3b82f6; border-radius: 50%; flex-shrink: 0; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 16px; border-radius: 10px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); text-align: center; border: 1px solid #e2e8f0; transition: all 0.3s ease; }
        .stat-value { font-size: 24px; font-weight: 800; background: linear-gradient(135deg, #3b82f6, #0ea5e9); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .stat-label { font-size: 11px; color: #64748b; margin-top: 6px; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600; }
        .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: 12px; }
        .empty-state i { font-size: 64px; color: #cbd5e1; margin-bottom: 16px; }
        .empty-state p { font-size: 16px; color: #64748b; }
        /* Dark Mode Selectors for All Components */
        html.dark-mode .filters {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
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
            border: 1px solid #334155 !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
        }

        html.dark-mode .stat-card:hover {
            background: #334155 !important;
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
            background: #334155 !important;
            border: 1px solid #475569 !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
        }

        html.dark-mode .notification-item:hover {
            background: #475569 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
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
    </style>
</head>
<body>
    <!-- Navbar -->
    @include('components.navbar')

    <div class="container">
        <div style="margin-bottom: 20px;">
            <button onclick="openCalendarModal()" style="
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                padding: 12px 24px;
                border-radius: 8px;
                font-weight: 600;
                font-size: 14px;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 8px;
                transition: all 0.3s ease;
                box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
            " onmouseover="this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.4)'" onmouseout="this.style.boxShadow='0 2px 8px rgba(102, 126, 234, 0.3)'">
                <i class="fas fa-calendar"></i>
                Buka Kalender
            </button>
        </div>

        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-bell"></i> Notifikasi
            </h1>
            <div style="display: flex; gap: 10px;">
                <button class="btn-primary" onclick="markAllAsRead()">
                    <i class="fas fa-check-double"></i> Tandai Semua Dibaca
                </button>
                <button class="btn-danger" onclick="deleteAllNotifications()">
                    <i class="fas fa-trash"></i> Hapus Semua
                </button>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ auth()->user()->notifications()->count() }}</div>
                <div class="stat-label">Total Notifikasi</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ auth()->user()->notifications()->where('read', false)->count() }}</div>
                <div class="stat-label">Belum Dibaca</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ auth()->user()->notifications()->where('read', true)->count() }}</div>
                <div class="stat-label">Sudah Dibaca</div>
            </div>
        </div>

        <div class="filters">
            <button class="filter-btn active" onclick="filterNotifications('all')">Semua</button>
            <button class="filter-btn" onclick="filterNotifications('task')">Tugas</button>
            <button class="filter-btn" onclick="filterNotifications('message')">Pesan</button>
            <button class="filter-btn" onclick="filterNotifications('attendance')">Kehadiran</button>
            <button class="filter-btn" onclick="filterNotifications('unread')">Belum Dibaca</button>
        </div>

        <div class="notification-list">
            @forelse(auth()->user()->notifications()->latest()->get() as $notif)
                <div class="notification-item {{ !$notif->read ? 'unread' : '' }}" data-type="{{ $notif->type }}">
                    <div class="notification-icon icon-{{ $notif->type }}">
                        @switch($notif->type)
                            @case('task')
                                <i class="fas fa-tasks"></i>
                            @break
                            @case('message')
                                <i class="fas fa-envelope"></i>
                            @break
                            @case('attendance')
                                <i class="fas fa-check-circle"></i>
                            @break
                            @default
                                <i class="fas fa-bell"></i>
                        @endswitch
                    </div>
                    <div class="notification-content">
                        <div class="notification-header">
                            <div class="notification-title">{{ $notif->title }}</div>
                            <div class="notification-time">{{ $notif->created_at->diffForHumans() }}</div>
                        </div>
                        @if($notif->from)
                            <div class="notification-from">
                                <i class="fas fa-user"></i> {{ $notif->from }}
                            </div>
                        @endif
                        <div class="notification-message">{{ $notif->message }}</div>
                        <div class="notification-actions">
                            @if(!$notif->read)
                                <button class="btn-action" onclick="markAsRead({{ $notif->id }})">
                                    <i class="fas fa-check"></i> Tandai Dibaca
                                </button>
                            @endif
                            <button class="btn-action" onclick="deleteNotification({{ $notif->id }})">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                    @if(!$notif->read)
                        <div class="unread-badge"></div>
                    @endif
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada notifikasi</p>
                </div>
            @endforelse
        </div>

        <!-- Announcements Section -->
        <div style="margin-top: 40px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <h2 style="font-size: 20px; font-weight: 700; margin: 0; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-bullhorn" style="color: #f59e0b;"></i>
                    Semua Pengumuman
                </h2>
                <span style="font-size: 13px; background: #dbeafe; color: #1e40af; padding: 6px 12px; border-radius: 6px; font-weight: 600;">
                    {{ count($announcements) }} Pengumuman
                </span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px;">
                @forelse($announcements as $announcement)
                    <div style="background: white; border-radius: 12px; padding: 0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); border-left: 5px solid {{ $announcement->is_important ? '#ef4444' : '#f59e0b' }}; transition: all 0.3s ease; display: flex; flex-direction: column; height: 100%; overflow: hidden;">
                        <!-- Card Header -->
                        <div style="padding: 16px 16px 12px 16px; border-bottom: 1px solid #e2e8f0;">
                            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 8px;">
                                <div style="flex: 1;">
                                    <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: #1e293b; line-height: 1.4; display: flex; align-items: center; gap: 6px;">
                                        @if($announcement->is_important)
                                            <i class="fas fa-star" style="color: #ef4444; font-size: 12px;"></i>
                                        @endif
                                        {{ $announcement->title }}
                                    </h4>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
                                <span style="font-size: 11px; color: white; background: #f59e0b; padding: 3px 8px; border-radius: 4px; font-weight: 600;">
                                    {{ $announcement->category }}
                                </span>
                                <span style="background: {{ $announcement->target_role === 'all' ? '#dbeafe' : ($announcement->target_role === 'mahasiswa' ? '#dcfce7' : '#fce7f3') }}; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; color: {{ $announcement->target_role === 'all' ? '#1e40af' : ($announcement->target_role === 'mahasiswa' ? '#166534' : '#831843') }};">
                                    {{ $announcement->target_role === 'all' ? '👥 Semua' : ($announcement->target_role === 'mahasiswa' ? '👨‍🎓 Mahasiswa' : '👨‍🏫 Dosen') }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div style="padding: 14px 16px; flex: 1; display: flex; flex-direction: column;">
                            <p style="margin: 0; font-size: 13px; color: #475569; line-height: 1.6; flex: 1;">
                                {{ Str::limit($announcement->content, 140, '...') }}
                            </p>
                        </div>

                        <!-- Card Footer -->
                        <div style="padding: 12px 16px 14px 16px; border-top: 1px solid #e2e8f0; background: #f8fafc;">
                            <div style="font-size: 12px; color: #64748b; margin-bottom: 12px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                <i class="fas fa-calendar" style="color: #94a3b8;"></i>
                                <span>{{ $announcement->start_date->format('d M Y') }}</span>
                                @if($announcement->end_date)
                                    <span style="margin: 0 -2px;">-</span>
                                    <span>{{ $announcement->end_date->format('d M Y') }}</span>
                                @else
                                    <span style="color: #10b981; font-weight: 600;">(Berlaku terus)</span>
                                @endif
                            </div>
                            <a href="#" style="display: block; padding: 8px 12px; background: #3b82f6; color: white; text-align: center; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; transition: all 0.3s ease; border: none; cursor: pointer;">
                                Lihat Selengkapnya →
                            </a>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 50px 40px; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 12px; border: 2px dashed #e2e8f0;">
                        <i class="fas fa-bell-slash" style="font-size: 40px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                        <p style="margin: 0; font-size: 15px; color: #64748b; font-weight: 500;">Belum ada pengumuman untuk Anda</p>
                        <p style="margin: 6px 0 0 0; font-size: 12px; color: #94a3b8;">Kembali lagi nanti untuk update terbaru</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Dark Mode Announcement Styles -->
        <style>
            html.dark-mode [style*="border-bottom: 1px solid #e2e8f0"] {
                border-bottom-color: #334155 !important;
            }
            
            html.dark-mode [style*="border-top: 1px solid #e2e8f0"] {
                border-top-color: #334155 !important;
            }
            
            html.dark-mode div[style*="background: #f8fafc"] {
                background: #0f172a !important;
            }
            
            html.dark-mode h4[style*="color: #1e293b"] {
                color: #f1f5f9 !important;
            }
            
            html.dark-mode p[style*="color: #475569"] {
                color: #cbd5e1 !important;
            }
            
            html.dark-mode span[style*="color: #64748b"] {
                color: #94a3b8 !important;
            }

            html.dark-mode div[style*="2px dashed #e2e8f0"] {
                border-color: #334155 !important;
                background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
            }

            html.dark-mode [style*="background: white"] {
                background: #1e293b !important;
            }

            html.dark-mode h2 {
                color: #f1f5f9 !important;
            }

            @media (max-width: 768px) {
                div[style*="grid-template-columns: repeat(auto-fill"] {
                    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)) !important;
                }
            }

            @media (max-width: 480px) {
                div[style*="grid-template-columns: repeat(auto-fill"] {
                    grid-template-columns: 1fr !important;
                }
            }

            /* ========== CALENDAR MODAL STYLES ========== */
            .modal-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                animation: fadeIn 0.3s ease;
            }
            .modal-overlay.active { display: flex; align-items: center; justify-content: center; }
            @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
            @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
            .modal-content { background: white; border-radius: 16px; width: 90%; max-width: 500px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); animation: slideUp 0.3s ease; max-height: 90vh; overflow-y: auto; }
            html.dark-mode .modal-content { background: #1e293b !important; }
            .modal-close { background: none; border: none; font-size: 24px; color: #64748b; cursor: pointer; padding: 8px; transition: all 0.3s ease; }
            html.dark-mode .modal-close { color: #cbd5e1 !important; }
            .modal-close:hover { color: #1e293b; transform: rotate(90deg); }
            html.dark-mode .modal-close:hover { color: #f1f5f9 !important; }
            .calendar-navigation { display: flex; justify-content: space-between; align-items: center; padding: 16px 24px; border-bottom: 1px solid #e2e8f0; }
            html.dark-mode .calendar-navigation { background: #0f172a !important; border-bottom-color: #334155 !important; }
            .calendar-navigation h3 { font-size: 18px; font-weight: 700; color: #1e293b; margin: 0; }
            html.dark-mode .calendar-navigation h3 { color: #f1f5f9 !important; }
            .calendar-nav-btn { background: none; border: none; font-size: 18px; color: #3b82f6; cursor: pointer; padding: 8px 12px; border-radius: 6px; transition: all 0.3s ease; }
            html.dark-mode .calendar-nav-btn { color: #60a5fa !important; }
            .calendar-nav-btn:hover { background: #f1f5f9; }
            html.dark-mode .calendar-nav-btn:hover { background: #334155 !important; }
            .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; padding: 16px; }
            .calendar-day-header { text-align: center; font-weight: 700; color: #64748b; padding: 12px 8px; font-size: 12px; text-transform: uppercase; }
            .calendar-day { aspect-ratio: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.2s ease; font-size: 14px; position: relative; padding: 4px; text-align: center; overflow: hidden; }
            html.dark-mode .calendar-day:not(.marked) { background: #334155 !important; border-color: #475569 !important; color: #cbd5e1 !important; }
            .calendar-day:hover { background: #f1f5f9; border-color: #3b82f6; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(59, 130, 246, 0.15); }
            html.dark-mode .calendar-day:hover:not(.marked) { background: #475569 !important; border-color: #60a5fa !important; }
            .calendar-day.today { background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border-color: #3b82f6; }
            .calendar-day.marked { color: #1e293b; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); }
            html.dark-mode .calendar-day.marked { color: white !important; }
            .calendar-day.marked::after { content: ''; position: absolute; width: 6px; height: 6px; background: white; border-radius: 50%; bottom: 2px; left: 50%; transform: translateX(-50%); }
            .calendar-day.other-month { color: #cbd5e1; pointer-events: none; }
            html.dark-mode .calendar-day.other-month { color: #475569 !important; }
            html.dark-mode .calendar-day-header { color: #94a3b8 !important; }
            .marked-dates-section { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 16px; max-height: 200px; overflow-y: auto; }
            html.dark-mode .marked-dates-section { background: #0f172a !important; border-top-color: #334155 !important; }
            .marked-date-item { background: white; border-left: 4px solid #3b82f6; padding: 12px; margin-bottom: 8px; border-radius: 6px; transition: all 0.3s ease; }
            html.dark-mode .marked-date-item { background: #334155 !important; border-left-color: #60a5fa !important; }
            .marked-date-item-title { font-weight: 600; color: #1e293b; font-size: 13px; margin-bottom: 4px; }
            html.dark-mode .marked-date-item-title { color: #f1f5f9 !important; }
            .marked-date-item-date { font-size: 12px; color: #64748b; }
            html.dark-mode .marked-date-item-date { color: #94a3b8 !important; }
        </style>

    <script>
        function filterNotifications(type) {
            const items = document.querySelectorAll('.notification-item');
            const buttons = document.querySelectorAll('.filter-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            items.forEach(item => {
                let show = false;
                if (type === 'all') {
                    show = true;
                } else if (type === 'unread') {
                    show = item.classList.contains('unread');
                } else {
                    show = item.dataset.type === type;
                }
                item.style.display = show ? '' : 'none';
            });
        }

        function getCsrfToken() {
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (!meta) {
                console.warn('❌ CSRF token meta tag not found');
                return '';
            }
            const token = meta.getAttribute('content');
            console.log('✓ CSRF token found:', token.substring(0, 20) + '...');
            return token || '';
        }

        function markAsRead(notifId) {
            const token = getCsrfToken();
            if (!token) {
                alert('Error: CSRF token tidak ditemukan');
                return;
            }

            const url = `/api/notifications/${notifId}/mark-read`;
            console.log('🔄 Marking notification as read:', url);

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                console.log('📨 Response status:', response.status);
                if (response.status === 401) {
                    throw new Error('Unauthorized');
                }
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('✓ Mark read success:', data);
                if (data.success) {
                    location.reload();
                } else {
                    alert('Gagal menandai notifikasi: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('❌ Error marking as read:', error);
                alert('Error: ' + error.message);
            });
        }

        function markAllAsRead() {
            if (confirm('Tandai semua notifikasi sebagai dibaca?')) {
                const token = getCsrfToken();
                if (!token) {
                    alert('Error: CSRF token tidak ditemukan');
                    return;
                }
                
                const url = '/api/notifications/mark-all-read';
                console.log('🔄 Marking all as read:', url);
                
                fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('📨 Response status:', response.status);
                    if (response.status === 401) {
                        throw new Error('Unauthorized');
                    }
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('✓ Mark all success:', data);
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Gagal menandai semua notifikasi sebagai dibaca');
                    }
                })
                .catch(error => {
                    console.error('❌ Error:', error);
                    alert('Error: ' + error.message);
                });
            }
        }

        function deleteAllNotifications() {
            if (confirm('Hapus semua notifikasi? Tindakan ini tidak dapat dibatalkan!')) {
                const token = getCsrfToken();
                
                if (!token) {
                    alert('Error: CSRF token tidak ditemukan');
                    return;
                }

                const url = '/api/notifications';
                console.log('🔄 Sending DELETE-ALL request to:', url);
                console.log('📋 Token:', token.substring(0, 20) + '...');

                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('📨 Response received - Status:', response.status);
                    console.log('📨 Response headers:', {
                        'content-type': response.headers.get('content-type'),
                        'content-length': response.headers.get('content-length')
                    });
                    
                    if (response.status === 401) {
                        throw new Error('Unauthorized - Silakan login kembali');
                    }
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('✓ Success response:', data);
                    if (data.success) {
                        alert('Semua notifikasi berhasil dihapus (' + (data.deleted_count || '0') + ' notifikasi)');
                        location.reload();
                    } else {
                        alert('Gagal menghapus semua notifikasi: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('❌ Error details:', error);
                    console.error('❌ Stack:', error.stack);
                    alert('Terjadi kesalahan: ' + error.message);
                });
            }
        }

        function deleteNotification(notificationId) {
            console.log('🗑️ Delete function called for ID:', notificationId);
            console.log('🗑️ Notification ID type:', typeof notificationId, 'value:', notificationId);
            
            if (confirm('Hapus notifikasi ini?')) {
                const token = getCsrfToken();
                
                if (!token) {
                    alert('Error: CSRF token tidak ditemukan');
                    return;
                }

                const url = `/api/notifications/${notificationId}`;
                console.log('🔄 Sending DELETE request to:', url);
                console.log('🔄 Full URL:', window.location.origin + url);
                console.log('🔄 Credentials: same-origin');
                
                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('📨 Response received - Status:', response.status);
                    console.log('📨 Response statusText:', response.statusText);
                    console.log('📨 Response URL:', response.url);
                    console.log('📨 Response headers:', {
                        'content-type': response.headers.get('content-type'),
                        'content-length': response.headers.get('content-length')
                    });
                    
                    if (response.status === 401) {
                        throw new Error('Unauthorized - Silakan login kembali');
                    }
                    if (response.status === 403) {
                        throw new Error('Forbidden - Anda tidak memiliki akses');
                    }
                    if (response.status === 404) {
                        throw new Error('Notifikasi tidak ditemukan');
                    }
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    // Get response text first to see what we're dealing with
                    return response.text().then(text => {
                        console.log('📨 Raw response text:', text);
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            console.error('❌ Failed to parse JSON:', e);
                            throw new Error('Response is not valid JSON: ' + text);
                        }
                    });
                })
                .then(data => {
                    console.log('✓ Delete success response:', data);
                    if (data && data.success) {
                        console.log('✓ Success flag is true, reloading page...');
                        alert('Notifikasi berhasil dihapus');
                        // Add small delay before reload to ensure logs are flushed
                        setTimeout(() => {
                            location.reload();
                        }, 500);
                    } else {
                        console.error('❌ Success flag is false or missing');
                        alert('Gagal menghapus notifikasi: ' + (data?.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('❌ Delete error:', error);
                    console.error('❌ Error message:', error.message);
                    console.error('❌ Error stack:', error.stack);
                    alert('Error: ' + error.message);
                });
            }
        }
    </script>

    @include('components.calendar-modal')

</body>
</html>
