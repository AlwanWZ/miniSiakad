@extends('layouts.app')

@section('title', 'Pengumuman - Mini Siakad')

@section('styles')
<style>
        html.dark-mode {
            --bg-light: #0f172a;
            --text-light: #f1f5f9;
        }

        body {
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        html.dark-mode body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }

        header {
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        html.dark-mode header {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; min-height: 100vh; transition: background-color 0.3s ease, color 0.3s ease; }
        header { background: white; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); position: sticky; top: 0; z-index: 100; transition: background-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease; }
        .header-content { max-width: 1200px; margin: 0 auto; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 22px; font-weight: 700; background: linear-gradient(135deg, #3b82f6, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; display: flex; align-items: center; gap: 10px; }
        .header-right { display: flex; align-items: center; gap: 25px; }
        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6, #60a5fa); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; }
        .user-name { font-weight: 600; font-size: 14px; }
        .logout-btn { padding: 8px 14px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; font-size: 13px; transition: all 0.3s ease; }
        .logout-btn:hover { background: #dc2626; }
        .container { max-width: 1200px; margin: 0 auto; padding: 30px 24px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-title { font-size: 32px; font-weight: 700; color: #1e293b; transition: color 0.3s ease; }
        html.dark-mode .page-title { color: #f1f5f9; }
        .filters { display: flex; gap: 12px; margin-bottom: 24px; background: white; padding: 16px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07); flex-wrap: wrap; }
        .filter-btn { padding: 8px 16px; background: #e2e8f0; color: #1e293b; border: 2px solid transparent; border-radius: 6px; cursor: pointer; font-weight: 500; transition: all 0.3s ease; }
        .filter-btn.active { background: #3b82f6; color: white; }
        .announcement-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 24px; }
        .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07); transition: all 0.3s ease; border-top: 4px solid #3b82f6; }
        .card:hover { box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1); transform: translateY(-4px); }
        .card.exam { border-top-color: #ef4444; }
        .card.event { border-top-color: #10b981; }
        .card.faculty { border-top-color: #f59e0b; }
        .card.important { background: linear-gradient(135deg, #fee2e2, #fef2f2); }
        .card-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px; }
        .card-title { font-size: 20px; font-weight: 700; color: #1e293b; line-height: 1.4; }
        .card-category { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .category-exam { background: #fee2e2; color: #991b1b; }
        .category-event { background: #dcfce7; color: #166534; }
        .category-faculty { background: #fef3c7; color: #92400e; }
        .importance-badge { display: inline-block; margin-left: 8px; padding: 6px 10px; background: #ef4444; color: white; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .card-content { font-size: 14px; color: #475569; line-height: 1.6; margin: 16px 0; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 16px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #64748b; }
        .date-range { display: flex; align-items: center; gap: 8px; }
        .date-range i { color: #3b82f6; }
        .card-actions { display: flex; gap: 8px; }
        .btn-small { padding: 6px 12px; background: #e2e8f0; color: #1e293b; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 500; transition: all 0.3s ease; }
        .btn-small:hover { background: #cbd5e1; }
        .btn-info { background: #dbeafe; color: #1e40af; }
        .btn-info:hover { background: #bfdbfe; }
        .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: 12px; grid-column: 1/-1; }
        .empty-state i { font-size: 64px; color: #cbd5e1; margin-bottom: 16px; }
        .empty-state p { font-size: 16px; color: #64748b; }
        @media (max-width: 768px) { .announcement-grid { grid-template-columns: 1fr; } }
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
    </style>
@endsection

@section('content')
<div class="announcements-container">
        <h1 class="page-title">
            <i class="fas fa-megaphone"></i> Pengumuman Akademik
        </h1>

        <div class="filters">
            <button class="filter-btn active" onclick="filterAnnouncements('all')">Semua</button>
            <button class="filter-btn" onclick="filterAnnouncements('exam')">Ujian</button>
            <button class="filter-btn" onclick="filterAnnouncements('event')">Acara</button>
            <button class="filter-btn" onclick="filterAnnouncements('faculty')">Fakultas</button>
            <button class="filter-btn" onclick="filterAnnouncements('important')">Penting</button>
        </div>

        <div class="announcement-grid" id="announcementContainer">
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Tidak ada pengumuman</p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let allAnnouncements = [];

        // Setup CSRF token
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Load announcements on page load
        $(document).ready(function() {
            loadAnnouncements();
        });

        function loadAnnouncements() {
            $.ajax({
                url: '/api/announcements/my-announcements',
                type: 'GET',
                success: function(response) {
                    console.log('API Response:', response);
                    if (response.success && response.data && response.data.length > 0) {
                        allAnnouncements = response.data;
                        displayAnnouncements(allAnnouncements);
                    } else {
                        console.log('No announcements found or success=false', response);
                        showEmptyState();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('API Error:', status, error, xhr.responseJSON);
                    showEmptyState();
                }
            });
        }

        function displayAnnouncements(announcements) {
            const container = $('#announcementContainer');
            container.empty();

            if (announcements.length === 0) {
                showEmptyState();
                return;
            }

            announcements.forEach(announcement => {
                const card = createAnnouncementCard(announcement);
                container.append(card);
            });
        }

        function createAnnouncementCard(announcement) {
            const startDate = new Date(announcement.start_date).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });

            const endDate = announcement.end_date ? 
                ' → ' + new Date(announcement.end_date).toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                }) : '';

            let html = `
                <div class="card ${announcement.category} ${announcement.is_important ? 'important' : ''}" 
                     data-category="${announcement.category}" 
                     data-important="${announcement.is_important ? 'yes' : 'no'}">
                    <div class="card-header">
                        <div class="card-title">
                            ${announcement.title}
                            ${announcement.is_important ? '<span class="importance-badge"><i class="fas fa-star"></i> PENTING</span>' : ''}
                        </div>
                    </div>
                    
                    <span class="card-category category-${announcement.category}">
                        <i class="fas fa-tag"></i> ${announcement.category}
                    </span>

                    <div class="card-content">
                        ${announcement.content.substring(0, 150)}${announcement.content.length > 150 ? '...' : ''}
                    </div>

                    <div class="card-footer">
                        <div class="date-range">
                            <i class="fas fa-calendar-alt"></i>
                            <span>${startDate}${endDate}</span>
                        </div>
                    </div>
                </div>
            `;

            return html;
        }

        function filterAnnouncements(category) {
            const buttons = document.querySelectorAll('.filter-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            let filtered = allAnnouncements;

            if (category === 'all') {
                filtered = allAnnouncements;
            } else if (category === 'important') {
                filtered = allAnnouncements.filter(a => a.is_important);
            } else {
                filtered = allAnnouncements.filter(a => a.category.toLowerCase() === category.toLowerCase());
            }

            displayAnnouncements(filtered);
        }

        function showEmptyState() {
            const container = $('#announcementContainer');
            container.html(`
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada pengumuman</p>
                </div>
            `);
        }
    </script>
@endsection
