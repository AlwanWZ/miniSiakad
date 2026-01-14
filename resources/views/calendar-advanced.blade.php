@extends('layouts.app')

@section('title', 'Kalender Akademik')

@section('styles')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            transition: background-color 0.3s ease;
        }

        html.dark-mode body {
            background: #0f172a;
            color: #e2e8f0;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px;
        }

        /* Calendar Header */
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .calendar-title {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
        }

        html.dark-mode .calendar-title {
            color: #f1f5f9;
        }

        .calendar-controls {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .calendar-btn {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        html.dark-mode .calendar-btn {
            background: #1e293b;
            border-color: #334155;
            color: #f1f5f9;
        }

        .calendar-btn:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        html.dark-mode .calendar-btn:hover {
            background: #334155;
            border-color: #475569;
        }

        .calendar-btn.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .month-year {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            min-width: 200px;
            text-align: center;
        }

        html.dark-mode .month-year {
            color: #f1f5f9;
        }

        /* Calendar Container */
        .calendar-grid {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
            transition: all 0.3s ease;
        }

        html.dark-mode .calendar-grid {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        /* Days of Week Header */
        .days-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin-bottom: 8px;
        }

        .day-name {
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            padding: 12px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        html.dark-mode .day-name {
            color: #94a3b8;
        }

        /* Calendar Dates Grid */
        .dates-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            min-height: 500px;
        }

        .calendar-day {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        html.dark-mode .calendar-day {
            background: #0f172a;
            border-color: #334155;
        }

        .calendar-day:hover {
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
            border-color: #3b82f6;
            transform: translateY(-2px);
        }

        .calendar-day.other-month {
            opacity: 0.5;
            background: transparent;
            border: none;
            cursor: default;
        }

        .calendar-day.other-month:hover {
            box-shadow: none;
            border: none;
            transform: none;
        }

        .calendar-day.today {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            border-color: #0284c7;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
        }

        html.dark-mode .calendar-day.today {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            border-color: #60a5fa;
            box-shadow: 0 4px 12px rgba(96, 165, 250, 0.2);
        }

        .day-date {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        html.dark-mode .day-date {
            color: #f1f5f9;
        }

        .calendar-day.other-month .day-date {
            color: #cbd5e1;
        }

        /* Event Items in Calendar */
        .day-events {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
            overflow-y: auto;
            max-height: 80px;
        }

        .event-item {
            font-size: 10px;
            padding: 4px 6px;
            border-radius: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .event-item:hover {
            transform: scale(1.05);
        }

        .event-item.ongoing {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border-left: 3px solid #ef4444;
        }

        html.dark-mode .event-item.ongoing {
            background: linear-gradient(135deg, #7f1d1d, #5f1d1d);
            color: #fca5a5;
        }

        .event-item.upcoming {
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: #166534;
            border-left: 3px solid #10b981;
        }

        html.dark-mode .event-item.upcoming {
            background: linear-gradient(135deg, #064e3b, #047857);
            color: #86efac;
        }

        .event-item.ended {
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            color: #6b7280;
            border-left: 3px solid #9ca3af;
            text-decoration: line-through;
        }

        html.dark-mode .event-item.ended {
            background: linear-gradient(135deg, #374151, #4b5563);
            color: #d1d5db;
        }

        /* Sidebar with Schedule List */
        .calendar-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1200px) {
            .calendar-container {
                grid-template-columns: 1fr;
            }
        }

        .schedule-sidebar {
            background: white;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            max-height: fit-content;
            position: sticky;
            top: 24px;
        }

        html.dark-mode .schedule-sidebar {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .sidebar-title {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        html.dark-mode .sidebar-title {
            color: #f1f5f9;
        }

        .sidebar-title i {
            color: #3b82f6;
        }

        .schedule-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .schedule-item {
            background: #f8fafc;
            border-left: 3px solid #3b82f6;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        html.dark-mode .schedule-item {
            background: #0f172a;
            border-left-color: #60a5fa;
        }

        .schedule-item:hover {
            background: #f1f5f9;
            transform: translateX(4px);
        }

        html.dark-mode .schedule-item:hover {
            background: #334155;
        }

        .schedule-item.ongoing {
            border-left-color: #ef4444;
            background: #fee2e2;
        }

        html.dark-mode .schedule-item.ongoing {
            background: #7f1d1d;
        }

        .schedule-item.upcoming {
            border-left-color: #10b981;
            background: #dcfce7;
        }

        html.dark-mode .schedule-item.upcoming {
            background: #064e3b;
        }

        .schedule-code {
            font-size: 11px;
            font-weight: 700;
            color: #3b82f6;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        html.dark-mode .schedule-code {
            color: #60a5fa;
        }

        .schedule-name {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }

        html.dark-mode .schedule-name {
            color: #f1f5f9;
        }

        .schedule-time {
            font-size: 11px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        html.dark-mode .schedule-time {
            color: #94a3b8;
        }

        .schedule-lecturer {
            font-size: 11px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
        }

        html.dark-mode .schedule-lecturer {
            color: #94a3b8;
        }

        /* Event Detail Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 24px;
            animation: slideUp 0.3s ease;
        }

        html.dark-mode .modal-content {
            background: #1e293b;
        }

        @keyframes slideUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 16px;
            gap: 12px;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }

        html.dark-mode .modal-title {
            color: #f1f5f9;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 20px;
            color: #64748b;
            cursor: pointer;
            padding: 4px 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            background: #f1f5f9;
            border-radius: 6px;
            color: #1e293b;
        }

        html.dark-mode .modal-close:hover {
            background: #334155;
            color: #f1f5f9;
        }

        .modal-details {
            display: grid;
            gap: 14px;
        }

        .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 8px;
            border-left: 3px solid #3b82f6;
        }

        html.dark-mode .detail-item {
            background: #0f172a;
            border-left-color: #60a5fa;
        }

        .detail-icon {
            color: #3b82f6;
            font-size: 16px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .detail-content {
            flex: 1;
        }

        .detail-label {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        html.dark-mode .detail-label {
            color: #94a3b8;
        }

        .detail-value {
            font-size: 13px;
            color: #1e293b;
            font-weight: 500;
        }

        html.dark-mode .detail-value {
            color: #f1f5f9;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-top: 8px;
        }

        .status-ended {
            background: #f3f4f6;
            color: #6b7280;
        }

        html.dark-mode .status-ended {
            background: #374151;
            color: #d1d5db;
        }

        .status-ongoing {
            background: #fee2e2;
            color: #991b1b;
        }

        html.dark-mode .status-ongoing {
            background: #7f1d1d;
            color: #fca5a5;
        }

        .status-upcoming {
            background: #dcfce7;
            color: #166534;
        }

        html.dark-mode .status-upcoming {
            background: #064e3b;
            color: #86efac;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
        }

        html.dark-mode .empty-state {
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 48px;
            color: #cbd5e1;
            margin-bottom: 12px;
        }

        html.dark-mode .empty-state i {
            color: #475569;
        }

        .today-marker {
            display: inline-block;
            width: 6px;
            height: 6px;
            background: #3b82f6;
            border-radius: 50%;
            margin-left: 6px;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <!-- Calendar Header -->
        <div class="calendar-header">
            <div>
                <h1 class="calendar-title">Kalender Akademik</h1>
            </div>
            <div class="calendar-controls">
                <button class="calendar-btn" id="prevMonth" onclick="previousMonth()">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="month-year" id="currentMonth">Januari 2024</div>
                <button class="calendar-btn" id="nextMonth" onclick="nextMonth()">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <button class="calendar-btn active" id="monthViewBtn" onclick="setView('month')">
                    <i class="fas fa-calendar-alt" style="margin-right: 6px;"></i>Bulan
                </button>
                <button class="calendar-btn" id="listViewBtn" onclick="setView('list')">
                    <i class="fas fa-list" style="margin-right: 6px;"></i>Daftar
                </button>
            </div>
        </div>

        <!-- Calendar Grid with Sidebar -->
        <div class="calendar-container">
            <!-- Main Calendar -->
            <div class="calendar-grid" id="calendarGrid">
                <!-- Days header -->
                <div class="days-header">
                    <div class="day-name">Min</div>
                    <div class="day-name">Sen</div>
                    <div class="day-name">Sel</div>
                    <div class="day-name">Rab</div>
                    <div class="day-name">Kam</div>
                    <div class="day-name">Jum</div>
                    <div class="day-name">Sab</div>
                </div>
                <!-- Dates will be inserted here via JavaScript -->
                <div class="dates-grid" id="datesGrid"></div>
            </div>

            <!-- Sidebar with Today's Schedule -->
            <div class="schedule-sidebar">
                <div class="sidebar-title">
                    <i class="fas fa-clock"></i>
                    Jadwal Hari Ini
                </div>
                <div class="schedule-list" id="todaySchedule">
                    <!-- Will be populated via JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <!-- Event Detail Modal -->
    <div class="modal-overlay" id="eventModal" onclick="if(event.target === this) closeEventModal()">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title" id="modalTitle"></h2>
                    <div id="modalStatus" class="status-badge"></div>
                </div>
                <button class="modal-close" onclick="closeEventModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-details" id="modalDetails"></div>
        </div>
    </div>

    <script>
        let currentDate = new Date();
        let schedules = @json($schedules);
        let currentView = 'month';

        // Initialize calendar
        document.addEventListener('DOMContentLoaded', function() {
            renderCalendar();
            updateTodaySchedule();
        });

        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            // Update month-year display
            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            document.getElementById('currentMonth').textContent = monthNames[month] + ' ' + year;

            // Get first day of month and number of days
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const daysInPrevMonth = new Date(year, month, 0).getDate();

            let datesHTML = '';

            // Previous month's days
            for (let i = firstDay - 1; i >= 0; i--) {
                const day = daysInPrevMonth - i;
                datesHTML += `<div class="calendar-day other-month"><div class="day-date">${day}</div></div>`;
            }

            // Current month's days
            const today = new Date();
            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const dayEvents = getSchedulesForDate(dateStr);
                const isToday = day === today.getDate() && month === today.getMonth() && year === today.getFullYear();

                let dayHTML = `<div class="calendar-day ${isToday ? 'today' : ''}" onclick="selectDay(new Date(${year}, ${month}, ${day}))">`;
                dayHTML += `<div class="day-date">${day}${isToday ? '<span class="today-marker"></span>' : ''}</div>`;
                dayHTML += '<div class="day-events">';

                dayEvents.forEach(event => {
                    const status = getEventStatus(event);
                    dayHTML += `<div class="event-item ${status}" title="${event.course_name}" onclick="showEventDetails(event, '${status}'); event.stopPropagation();">
                        ${event.course_code}
                    </div>`;
                });

                if (dayEvents.length === 0 && !isToday) {
                    dayHTML += '<div style="flex: 1;"></div>';
                }

                dayHTML += '</div></div>';
                datesHTML += dayHTML;
            }

            // Next month's days
            const totalCells = firstDay + daysInMonth;
            const remainingCells = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
            for (let day = 1; day <= remainingCells; day++) {
                datesHTML += `<div class="calendar-day other-month"><div class="day-date">${day}</div></div>`;
            }

            document.getElementById('datesGrid').innerHTML = datesHTML;
        }

        function getSchedulesForDate(dateStr) {
            const dayOfWeek = new Date(dateStr).toLocaleDateString('en-US', { weekday: 'long' });
            return schedules.filter(s => s.day === dayOfWeek);
        }

        function getEventStatus(event) {
            const now = new Date();
            const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            const eventDate = today;

            // Parse time
            const [startHour, startMin] = event.start_time.split(':').map(Number);
            const [endHour, endMin] = event.end_time.split(':').map(Number);

            const startTime = new Date(eventDate);
            startTime.setHours(startHour, startMin);

            const endTime = new Date(eventDate);
            endTime.setHours(endHour, endMin);

            if (now < startTime) {
                return 'upcoming';
            } else if (now > endTime) {
                return 'ended';
            } else {
                return 'ongoing';
            }
        }

        function updateTodaySchedule() {
            const today = new Date();
            const dayName = today.toLocaleDateString('en-US', { weekday: 'long' });
            const todaySchedules = schedules.filter(s => s.day === dayName).sort((a, b) => {
                return a.start_time.localeCompare(b.start_time);
            });

            let html = '';
            if (todaySchedules.length === 0) {
                html = `<div class="empty-state">
                    <i class="fas fa-calendar-check"></i>
                    <p>Tidak ada jadwal hari ini</p>
                </div>`;
            } else {
                todaySchedules.forEach(schedule => {
                    const status = getEventStatus(schedule);
                    html += `<div class="schedule-item ${status}" onclick="showEventDetails(schedule, '${status}')">
                        <div class="schedule-code">${schedule.course_code}</div>
                        <div class="schedule-name">${schedule.course_name}</div>
                        <div class="schedule-time">
                            <i class="fas fa-clock"></i>
                            ${schedule.start_time} - ${schedule.end_time}
                        </div>
                        <div class="schedule-lecturer">
                            <i class="fas fa-chalkboard-user"></i>
                            ${schedule.lecturer}
                        </div>
                    </div>`;
                });
            }

            document.getElementById('todaySchedule').innerHTML = html;
        }

        function showEventDetails(schedule, status) {
            document.getElementById('modalTitle').textContent = schedule.course_name;
            
            const statusText = status === 'ongoing' ? 'Sedang Berjalan' : 
                              status === 'upcoming' ? 'Akan Berjalan' : 
                              'Sudah Berakhir';
            const statusClass = status === 'ongoing' ? 'status-ongoing' : 
                               status === 'upcoming' ? 'status-upcoming' : 
                               'status-ended';

            document.getElementById('modalStatus').className = `status-badge ${statusClass}`;
            document.getElementById('modalStatus').textContent = statusText;

            let detailsHTML = `
                <div class="detail-item">
                    <i class="fas fa-book detail-icon"></i>
                    <div class="detail-content">
                        <div class="detail-label">Kode Mata Kuliah</div>
                        <div class="detail-value">${schedule.course_code}</div>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-clock detail-icon"></i>
                    <div class="detail-content">
                        <div class="detail-label">Waktu</div>
                        <div class="detail-value">${schedule.start_time} - ${schedule.end_time}</div>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-door-open detail-icon"></i>
                    <div class="detail-content">
                        <div class="detail-label">Ruangan</div>
                        <div class="detail-value">${schedule.room || 'Belum ditentukan'}</div>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-chalkboard-user detail-icon"></i>
                    <div class="detail-content">
                        <div class="detail-label">Dosen Pengampu</div>
                        <div class="detail-value">${schedule.lecturer}</div>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-star detail-icon"></i>
                    <div class="detail-content">
                        <div class="detail-label">SKS</div>
                        <div class="detail-value">${schedule.credits || '-'} Kredit</div>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-calendar-day detail-icon"></i>
                    <div class="detail-content">
                        <div class="detail-label">Hari</div>
                        <div class="detail-value">${schedule.day}</div>
                    </div>
                </div>
            `;

            document.getElementById('modalDetails').innerHTML = detailsHTML;
            document.getElementById('eventModal').classList.add('active');
        }

        function closeEventModal() {
            document.getElementById('eventModal').classList.remove('active');
        }

        function previousMonth() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        }

        function nextMonth() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        }

        function selectDay(date) {
            currentDate = date;
            renderCalendar();
        }

        function setView(view) {
            currentView = view;
            document.getElementById('monthViewBtn').classList.toggle('active', view === 'month');
            document.getElementById('listViewBtn').classList.toggle('active', view === 'list');
            
            if (view === 'list') {
                renderListView();
            } else {
                renderCalendar();
            }
        }

        function renderListView() {
            // TODO: Implement list view
            console.log('List view not yet implemented');
        }
    </script>
@endsection
