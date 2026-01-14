@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="container" style="padding: 24px 20px; max-width: 1000px; margin: 0 auto;">
    <!-- Header -->
    <div class="notification-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 28px 24px; border-radius: 14px; margin-bottom: 20px;">
        <h2 style="font-size: 26px; font-weight: 800; margin-bottom: 6px; color: white;">Pusat Notifikasi</h2>
        <p style="font-size: 14px; opacity: 0.9; color: white;">Kelola semua notifikasi Anda di sini</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 300px; gap: 20px;">
        <!-- Main Content -->
        <div>
            <!-- Filter & Actions -->
            <div class="notification-filter-bar" style="background: white; padding: 18px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #e2e8f0; display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <a href="{{ route('notifications.index', ['type' => 'all']) }}" style="padding: 8px 16px; background: {{ $filterType === 'all' ? '#3b82f6' : '#f1f5f9' }}; color: {{ $filterType === 'all' ? 'white' : '#1e293b' }}; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;" class="filter-btn {{ $filterType === 'all' ? 'active' : '' }}" data-filter="all">
                    <i class="fas fa-inbox"></i> Semua
                </a>
                <a href="{{ route('notifications.index', ['type' => 'task']) }}" style="padding: 8px 16px; background: {{ $filterType === 'task' ? '#3b82f6' : '#f1f5f9' }}; color: {{ $filterType === 'task' ? 'white' : '#1e293b' }}; border: 1px solid #e2e8f0; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;" class="filter-btn {{ $filterType === 'task' ? 'active' : '' }}" data-filter="task">
                    <i class="fas fa-tasks"></i> Tugas
                </a>
                <a href="{{ route('notifications.index', ['type' => 'schedule']) }}" style="padding: 8px 16px; background: {{ $filterType === 'schedule' ? '#3b82f6' : '#f1f5f9' }}; color: {{ $filterType === 'schedule' ? 'white' : '#1e293b' }}; border: 1px solid #e2e8f0; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;" class="filter-btn {{ $filterType === 'schedule' ? 'active' : '' }}" data-filter="schedule">
                    <i class="fas fa-calendar"></i> Jadwal
                </a>
                <a href="{{ route('notifications.index', ['type' => 'message']) }}" style="padding: 8px 16px; background: {{ $filterType === 'message' ? '#3b82f6' : '#f1f5f9' }}; color: {{ $filterType === 'message' ? 'white' : '#1e293b' }}; border: 1px solid #e2e8f0; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;" class="filter-btn {{ $filterType === 'message' ? 'active' : '' }}" data-filter="message">
                    <i class="fas fa-envelope"></i> Pesan
                </a>
                <a href="{{ route('notifications.index', ['type' => 'announcement']) }}" style="padding: 8px 16px; background: {{ $filterType === 'announcement' ? '#3b82f6' : '#f1f5f9' }}; color: {{ $filterType === 'announcement' ? 'white' : '#1e293b' }}; border: 1px solid #e2e8f0; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;" class="filter-btn {{ $filterType === 'announcement' ? 'active' : '' }}" data-filter="announcement">
                    <i class="fas fa-bullhorn"></i> Pengumuman
                </a>
                <div style="flex: 1;"></div>
                <button onclick="markAllAsRead()" class="btn-mark-all" style="padding: 8px 16px; background: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-check-double"></i> Tandai Semua Dibaca
                </button>
                <button onclick="deleteAllNotifications()" class="btn-delete-all" style="padding: 8px 16px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-trash"></i> Hapus Semua
                </button>
            </div>

            <!-- Notifications List -->
            <div>
                @forelse($notifications as $notification)
                    @php
                        $notificationType = $notification->type;
                        if (in_array($notificationType, ['task_new', 'schedule'])) {
                            $displayType = ($notificationType === 'task_new') ? 'task' : 'schedule';
                        } elseif (in_array($notificationType, ['message_new'])) {
                            $displayType = 'message';
                        } else {
                            $displayType = $notificationType;
                        }
                    @endphp
                    <div style="background: {{ $notification->read ? '#ffffff' : '#f0f9ff' }}; padding: 16px; border-radius: 10px; margin-bottom: 12px; border-left: 4px solid {{ $notification->read ? '#cbd5e1' : '#3b82f6' }}; transition: all 0.3s ease; display: flex; gap: 12px; align-items: flex-start;" class="notification-item" data-type="{{ $displayType }}" data-read="{{ $notification->read ? 'true' : 'false' }}">
                        <!-- Icon -->
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, 
                            @if($displayType === 'task') #3b82f6, #60a5fa
                            @elseif($displayType === 'schedule') #f59e0b, #fbbf24
                            @elseif($displayType === 'message') #8b5cf6, #a78bfa
                            @elseif($displayType === 'announcement') #ec4899, #f472b6
                            @else #3b82f6, #60a5fa
                            @endif
                        ); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0;">
                            @if($displayType === 'task')
                                <i class="fas fa-tasks"></i>
                            @elseif($displayType === 'schedule')
                                <i class="fas fa-calendar"></i>
                            @elseif($displayType === 'message')
                                <i class="fas fa-envelope"></i>
                            @elseif($displayType === 'announcement')
                                <i class="fas fa-bullhorn"></i>
                            @else
                                <i class="fas fa-bell"></i>
                            @endif
                        </div>

                        <!-- Content -->
                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; justify-content: space-between; align-items: start; gap: 8px;">
                                <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin: 0; margin-bottom: 4px;">{{ $notification->title }}</h4>
                                <span style="font-size: 11px; color: #64748b; white-space: nowrap;">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                            <p style="font-size: 13px; color: #475569; margin: 0; margin-bottom: 8px; line-height: 1.4;">{{ $notification->message }}</p>
                            <div style="display: flex; gap: 8px;">
                                @if($notification->related_type === 'DosenTask' && $notification->related_id)
                                    <a href="{{ route('tasks.show', $notification->related_id) }}" class="btn-action" style="padding: 6px 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                                        <i class="fas fa-arrow-right"></i> Lihat Detail
                                    </a>
                                @elseif($notification->related_type === 'DosenMessage' && $notification->related_id)
                                    <a href="{{ route('messages.show', $notification->related_id) }}" class="btn-action" style="padding: 6px 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                                        <i class="fas fa-arrow-right"></i> Lihat Pesan
                                    </a>
                                @elseif($notification->related_type === 'Announcement' && $notification->related_id)
                                    <a href="{{ route('announcements.show', $notification->related_id) }}" class="btn-action" style="padding: 6px 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                                        <i class="fas fa-arrow-right"></i> Lihat Pengumuman
                                    </a>
                                @endif
                                @if(!$notification->read)
                                    <button onclick="markAsRead({{ $notification->id }})" class="btn-mark-read" style="padding: 6px 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.3s ease;">
                                        Tandai Dibaca
                                    </button>
                                @endif
                                <button onclick="deleteNotification({{ $notification->id }})" class="btn-delete" style="padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.3s ease;">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state" style="text-align: center; padding: 40px 20px; color: #64748b;">
                        <i class="fas fa-inbox" style="font-size: 48px; opacity: 0.3; margin-bottom: 12px; display: block;"></i>
                        <p style="font-size: 14px;">
                            @if($filterType !== 'all')
                                Tidak ada notifikasi {{ 
                                    $filterType === 'task' ? 'tugas' : 
                                    ($filterType === 'schedule' ? 'jadwal' : 
                                    ($filterType === 'message' ? 'pesan' : 
                                    ($filterType === 'announcement' ? 'pengumuman' : 'dengan tipe ini'))) 
                                }}
                            @else
                                Tidak ada notifikasi
                            @endif
                        </p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div style="margin-top: 20px;">
                {{ $notifications->links() }}
            </div>
        </div>

        <!-- Sidebar -->
        <div class="notification-sidebar">
            <!-- Settings Card -->
            <div class="sidebar-card" style="background: white; padding: 16px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 16px;">
                <h5 style="font-size: 12px; font-weight: 700; color: #1e293b; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 12px 0;">
                    <i class="fas fa-cog"></i> Pengaturan
                </h5>
                <a href="{{ route('notifications.settings.show') }}" style="display: block; padding: 10px; text-align: center; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 13px; transition: all 0.3s ease;">
                    Atur Notifikasi
                </a>
            </div>

            <!-- Stats Card -->
            <div class="sidebar-card" style="background: white; padding: 14px; border-radius: 12px; border: 1px solid #e2e8f0;">
                <h5 style="font-size: 12px; font-weight: 700; color: #1e293b; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 12px 0;">
                    <i class="fas fa-chart-bar"></i> Statistik
                </h5>
                <div style="font-size: 12px;">
                    <div class="stat-divider" style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                        <span class="stat-label" style="color: #475569;">Belum Dibaca</span>
                        <span class="stat-value stat-unread" style="font-weight: 700; color: #3b82f6;">{{ auth()->user()->notifications()->where('read', false)->count() }}</span>
                    </div>
                    <div class="stat-divider" style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                        <span class="stat-label" style="color: #475569;">Tugas</span>
                        <span class="stat-value" style="font-weight: 700;">{{ auth()->user()->notifications()->whereIn('type', ['task', 'task_new'])->count() }}</span>
                    </div>
                    <div class="stat-divider" style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                        <span class="stat-label" style="color: #475569;">Jadwal</span>
                        <span class="stat-value" style="font-weight: 700;">{{ auth()->user()->notifications()->where('type', 'schedule')->count() }}</span>
                    </div>
                    <div class="stat-divider" style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                        <span class="stat-label" style="color: #475569;">Pesan</span>
                        <span class="stat-value" style="font-weight: 700;">{{ auth()->user()->notifications()->whereIn('type', ['message', 'message_new'])->count() }}</span>
                    </div>
                    <div class="stat-divider" style="display: flex; justify-content: space-between; padding: 8px 0;">
                        <span class="stat-label" style="color: #475569;">Pengumuman</span>
                        <span class="stat-value" style="font-weight: 700;">{{ auth()->user()->notifications()->where('type', 'announcement')->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 1024px) {
        .notification-grid {
            grid-template-columns: 1fr;
        }
    }

    .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* ========== DARK MODE STYLING ========== */
    html.dark-mode {
        background: #0a0e27 !important;
    }

    html.dark-mode body {
        background: #0a0e27 !important;
        color: #e2e8f0;
    }

    html.dark-mode .container {
        background: #0a0e27;
    }

    /* Header Dark Mode */
    html.dark-mode .notification-header {
        background: linear-gradient(135deg, #1e40af 0%, #7c3aed 100%) !important;
        box-shadow: 0 4px 16px rgba(59, 130, 246, 0.2) !important;
    }

    html.dark-mode .notification-header h2,
    html.dark-mode .notification-header p {
        color: white !important;
    }

    /* Main Grid Dark Mode */
    html.dark-mode div[style*="display: grid"][style*="grid-template-columns: 1fr 300px"] {
        background: #0a0e27 !important;
    }

    /* Filter & Actions Bar Dark Mode */
    html.dark-mode .notification-filter-bar {
        background: #1a1f3a !important;
        border-color: #2d3561 !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode .filter-btn {
        background: #2d3561 !important;
        color: #cbd5e1 !important;
        border-color: #3a4580 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2) !important;
    }

    html.dark-mode .filter-btn:hover {
        background: #3a4580 !important;
        color: #f1f5f9 !important;
        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.2) !important;
    }

    html.dark-mode .filter-btn.active {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%) !important;
        color: white !important;
        border-color: #1d4ed8 !important;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3) !important;
    }

    html.dark-mode .filter-btn i {
        color: inherit !important;
    }

    /* Mark All Button Dark Mode */
    html.dark-mode .btn-mark-all {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
        color: white !important;
        border: none !important;
        box-shadow: 0 2px 8px rgba(5, 150, 105, 0.3) !important;
    }

    html.dark-mode .btn-mark-all:hover {
        background: linear-gradient(135deg, #047857 0%, #059669 100%) !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.4) !important;
    }

    /* Notification Items Dark Mode */
    html.dark-mode .notification-item {
        background: #151a2f !important;
        border-left-color: #4a5578 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode .notification-item:hover {
        background: #1a1f3a !important;
        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.1) !important;
    }

    html.dark-mode .notification-item[data-read="false"] {
        background: #1e3a8a !important;
        border-left-color: #3b82f6 !important;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2) !important;
    }

    html.dark-mode .notification-item[data-read="false"]:hover {
        background: #1e40af !important;
    }

    html.dark-mode .notification-item h4 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .notification-item span {
        color: #94a3b8 !important;
    }

    html.dark-mode .notification-item p {
        color: #cbd5e1 !important;
    }

    html.dark-mode .notification-item i {
        color: white !important;
    }

    /* Buttons in Notification Items Dark Mode */
    html.dark-mode .btn-action {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%) !important;
        color: white !important;
        border: none !important;
        box-shadow: 0 1px 4px rgba(37, 99, 235, 0.3) !important;
    }

    html.dark-mode .btn-action:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%) !important;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.4) !important;
    }

    html.dark-mode .btn-mark-read {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%) !important;
        color: white !important;
        border: none !important;
        box-shadow: 0 1px 4px rgba(37, 99, 235, 0.3) !important;
    }

    html.dark-mode .btn-mark-read:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%) !important;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.4) !important;
    }

    html.dark-mode .btn-delete {
        background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%) !important;
        color: white !important;
        border: none !important;
        box-shadow: 0 1px 4px rgba(220, 38, 38, 0.3) !important;
    }

    html.dark-mode .btn-delete:hover {
        background: linear-gradient(135deg, #991b1b 0%, #b91c1c 100%) !important;
        box-shadow: 0 2px 6px rgba(220, 38, 38, 0.4) !important;
    }

    html.dark-mode .btn-action i,
    html.dark-mode .btn-mark-read i,
    html.dark-mode .btn-delete i,
    html.dark-mode .btn-mark-all i {
        color: white !important;
    }

    /* Empty State Dark Mode */
    html.dark-mode .empty-state {
        color: #94a3b8 !important;
    }

    html.dark-mode .empty-state i {
        color: #4a5578 !important;
    }

    /* Sidebar Dark Mode */
    html.dark-mode .notification-sidebar {
        background: transparent;
    }

    html.dark-mode .sidebar-card {
        background: #1a1f3a !important;
        border-color: #2d3561 !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode .sidebar-card h5 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .sidebar-card h5 i {
        color: #60a5fa !important;
    }

    html.dark-mode .sidebar-card a {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%) !important;
        color: white !important;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.2) !important;
    }

    html.dark-mode .sidebar-card a:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%) !important;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.3) !important;
    }

    html.dark-mode .sidebar-card .stat-label {
        color: #cbd5e1 !important;
    }

    html.dark-mode .sidebar-card .stat-value {
        color: #f1f5f9 !important;
    }

    html.dark-mode .sidebar-card .stat-value.stat-unread {
        color: #60a5fa !important;
    }

    html.dark-mode .sidebar-card .stat-divider {
        border-bottom-color: #2d3561 !important;
    }

    /* Pagination Dark Mode */
    html.dark-mode nav {
        background: transparent !important;
    }

    html.dark-mode .pagination {
        background: transparent !important;
    }

    html.dark-mode .pagination a,
    html.dark-mode .pagination button,
    html.dark-mode .pagination span {
        background: #1a1f3a !important;
        color: #cbd5e1 !important;
        border-color: #2d3561 !important;
    }

    html.dark-mode .pagination a:hover,
    html.dark-mode .pagination button:hover {
        background: #2d3561 !important;
        color: #f1f5f9 !important;
    }

    html.dark-mode .pagination .active button,
    html.dark-mode .pagination .active span {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%) !important;
        color: white !important;
        border-color: #1d4ed8 !important;
    }

    /* Delete All Button Styling */
    .btn-delete-all {
        transition: all 0.3s ease !important;
    }

    .btn-delete-all:hover {
        background: #dc2626 !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3) !important;
    }

    html.dark-mode .btn-delete-all {
        background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%) !important;
        color: white !important;
        border: none !important;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3) !important;
    }

    html.dark-mode .btn-delete-all:hover {
        background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%) !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4) !important;
    }

    /* Mark All Button Hover */
    .btn-mark-all:hover {
        background: #059669 !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3) !important;
    }

    html.dark-mode .btn-mark-all:hover {
        background: linear-gradient(135deg, #047857 0%, #059669 100%) !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.4) !important;
    }
</style>

<script>
    /**
     * Mark All Notifications as Read
     * Using AJAX to prevent page redirect
     */
    function markAllAsRead() {
        if (confirm('Tandai semua notifikasi sebagai dibaca?')) {
            fetch('{{ route("api.notifications.readall") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to show updated notifications
                    location.reload();
                } else {
                    alert('Gagal menandai semua notifikasi sebagai dibaca');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menandai notifikasi');
            });
        }
    }

    /**
     * Get CSRF Token from page meta tag
     */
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

    /**
     * Delete All Notifications
     * Standard pattern for bulk delete operations
     */
    function deleteAllNotifications() {
        if (confirm('Hapus semua notifikasi? Tindakan ini tidak dapat dibatalkan!')) {
            const token = getCsrfToken();
            
            if (!token) {
                alert('Error: CSRF token tidak ditemukan. Silakan refresh halaman.');
                return;
            }

            const url = '/api/notifications/delete-all';
            console.log('🔄 Sending DELETE-ALL request to:', url);
            console.log('📋 Token:', token.substring(0, 20) + '...');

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
                console.log('📨 Response received - Status:', response.status);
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

    /**
     * Mark Single Notification as Read
     * Standard pattern for individual operations
     */
    function markAsRead(notificationId) {
        const token = getCsrfToken();
        
        if (!token) {
            alert('Error: CSRF token tidak ditemukan');
            return;
        }

        const url = `/api/notifications/${notificationId}/mark-read`;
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
            if (response.status === 403) {
                throw new Error('Forbidden');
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
                alert('Gagal menandai notifikasi sebagai dibaca: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('❌ Error marking as read:', error);
            alert('Error: ' + error.message);
        });
    }

    /**
     * Delete Single Notification
     * Standard industry pattern for delete operations
     */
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

@endsection
