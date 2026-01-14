@extends('layouts.app')

@section('title', 'Calendar - Mini Siakad')

@section('styles')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        html.dark-mode body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }

        .calendar-wrapper {
            padding: 24px;
            min-height: 100vh;
        }

        .calendar-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .calendar-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 32px;
            border-radius: 12px;
            margin-bottom: 32px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        html.dark-mode .calendar-header {
            background: linear-gradient(135deg, #1e40af, #6d28d9) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
        }

        .calendar-header h1 {
            margin: 0 0 8px 0;
            font-size: 28px;
            font-weight: 700;
        }

        .calendar-header p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .calendar-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .view-toggle {
            display: flex;
            gap: 8px;
        }

        .view-toggle button {
            background: white;
            color: #475569;
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        html.dark-mode .view-toggle button {
            background: #1e293b !important;
            color: #cbd5e1 !important;
            border: 1px solid #334155 !important;
        }

        .view-toggle button.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        html.dark-mode .view-toggle button.active {
            background: #3b82f6 !important;
            color: white !important;
        }

        .view-toggle button:hover:not(.active) {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        html.dark-mode .view-toggle button:hover:not(.active) {
            background: #334155 !important;
            border-color: #475569 !important;
        }

        .calendar-legend {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            transition: all 0.3s ease;
        }

        html.dark-mode .calendar-legend {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #475569;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        html.dark-mode .legend-item {
            color: #cbd5e1 !important;
        }

        .legend-icon {
            width: 16px;
            height: 16px;
            border-radius: 4px;
        }

        .legend-today { background: #fbbf24; }
        .legend-ongoing { background: #10b981; }
        .legend-completed { background: #64748b; }
        .legend-upcoming { background: #3b82f6; }

        .schedule-grid {
            display: grid;
            gap: 16px;
            margin-bottom: 32px;
        }

        .schedule-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        html.dark-mode .schedule-card {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
        }

        .schedule-card:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
            transform: translateY(-2px);
        }

        html.dark-mode .schedule-card:hover {
            border-color: #60a5fa !important;
            box-shadow: 0 4px 12px rgba(96, 165, 250, 0.2) !important;
        }

        .schedule-card-left {
            flex: 1;
        }

        .schedule-time {
            font-size: 14px;
            font-weight: 700;
            color: #3b82f6;
            margin-bottom: 4px;
            transition: color 0.3s ease;
        }

        html.dark-mode .schedule-time {
            color: #60a5fa !important;
        }

        .schedule-course {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
            transition: color 0.3s ease;
        }

        html.dark-mode .schedule-course {
            color: #f1f5f9 !important;
        }

        .schedule-room {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 4px;
            transition: color 0.3s ease;
        }

        html.dark-mode .schedule-room {
            color: #cbd5e1 !important;
        }

        .schedule-lecturer {
            font-size: 13px;
            color: #94a3b8;
            transition: color 0.3s ease;
        }

        html.dark-mode .schedule-lecturer {
            color: #94a3b8 !important;
        }

        .schedule-card-right {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: flex-end;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            border: 1px solid #cbd5e1;
            background: #f1f5f9;
            color: #475569;
            transition: all 0.3s ease;
        }

        html.dark-mode .status-badge {
            background: #334155 !important;
            color: #cbd5e1 !important;
            border: 1px solid #475569 !important;
        }

        .status-badge.today {
            background: #fef3c7;
            border-color: #fbbf24;
            color: #92400e;
        }

        html.dark-mode .status-badge.today {
            background: rgba(251, 191, 36, 0.15) !important;
            border-color: #fbbf24 !important;
            color: #fcd34d !important;
        }

        .status-badge.ongoing {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
        }

        html.dark-mode .status-badge.ongoing {
            background: rgba(16, 185, 129, 0.15) !important;
            border-color: #10b981 !important;
            color: #86efac !important;
        }

        .status-badge.completed {
            background: #e2e8f0;
            border-color: #cbd5e1;
            color: #475569;
        }

        html.dark-mode .status-badge.completed {
            background: rgba(100, 116, 139, 0.15) !important;
            border-color: #475569 !important;
            color: #cbd5e1 !important;
        }

        .status-badge.upcoming {
            background: #dbeafe;
            border-color: #3b82f6;
            color: #1e40af;
        }

        html.dark-mode .status-badge.upcoming {
            background: rgba(59, 130, 246, 0.15) !important;
            border-color: #60a5fa !important;
            color: #93c5fd !important;
        }

        .schedule-duration {
            font-size: 12px;
            color: #64748b;
            transition: color 0.3s ease;
        }

        html.dark-mode .schedule-duration {
            color: #cbd5e1 !important;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
            transition: color 0.3s ease;
        }

        html.dark-mode .empty-state {
            color: #94a3b8 !important;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .loading-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        html.dark-mode .loading-state {
            color: #94a3b8 !important;
        }

        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #e2e8f0;
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 16px;
        }

        html.dark-mode .loading-spinner {
            border: 4px solid #334155 !important;
            border-top-color: #60a5fa !important;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Ensure modal is always on top */
        #calendarModal {
            z-index: 9999 !important;
        }

        #calendarModal::backdrop {
            z-index: 9998 !important;
        }

        @media (max-width: 768px) {
            .schedule-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .schedule-card-right {
                align-items: flex-start;
                width: 100%;
            }

            .calendar-controls {
                flex-direction: column;
            }

            .view-toggle {
                width: 100%;
            }

            .view-toggle button {
                flex: 1;
            }

            .calendar-legend {
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="calendar-wrapper">
        <div class="calendar-container">
            <!-- Header -->
            <div class="calendar-header">
                <h1>
                    <i class="fas fa-calendar-alt"></i> Class Schedule Calendar
                </h1>
                <p>Your complete schedule for this semester with real-time status</p>
            </div>

            <!-- Controls -->
            <div class="calendar-controls">
                <div class="view-toggle">
                    <button id="viewDay" class="active" onclick="switchView('day')">
                        <i class="fas fa-calendar-day"></i> Day
                    </button>
                    <button id="viewWeek" onclick="switchView('week')">
                        <i class="fas fa-calendar-week"></i> Week
                    </button>
                    <button id="viewMonth" onclick="switchView('month')">
                        <i class="fas fa-calendar"></i> Month
                    </button>
                </div>
            </div>

            <!-- Legend -->
            <div class="calendar-legend">
                <div class="legend-item">
                    <div class="legend-icon legend-today"></div>
                    <span>Today</span>
                </div>
                <div class="legend-item">
                    <div class="legend-icon legend-ongoing"></div>
                    <span>Ongoing (Right Now)</span>
                </div>
                <div class="legend-item">
                    <div class="legend-icon legend-completed"></div>
                    <span>Completed</span>
                </div>
                <div class="legend-item">
                    <div class="legend-icon legend-upcoming"></div>
                    <span>Upcoming</span>
                </div>
            </div>

            <!-- Loading State -->
            <div id="loadingState" class="loading-state" style="display: none;">
                <div class="loading-spinner"></div>
                <p>Loading your schedule...</p>
            </div>

            <!-- Schedule Grid -->
            <div id="scheduleContainer" class="schedule-grid" style="display: none;">
                <!-- Dynamically populated -->
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="empty-state" style="display: none;">
                <div class="empty-state-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <p>No classes scheduled for today</p>
                <small>Switch to Week or Month view to see upcoming classes</small>
            </div>
        </div>
    </div>

    <script>
        console.log('Calendar page loaded');
        
        let scheduleData = [];
        let currentView = 'day';
        let calendarPageDate = new Date();

        // Sample schedule data (from backend)
        const sampleSchedules = [
            {
                id: 1,
                courseCode: 'PAM101',
                courseName: 'Dasar Pemrograman',
                lecturer: 'Dr. Budi Santoso',
                room: 'Lab 101',
                day: 1,
                startTime: '08:00',
                endTime: '10:00'
            },
            {
                id: 2,
                courseCode: 'PAM102',
                courseName: 'Struktur Data',
                lecturer: 'Dr. Ahmad Wijaya',
                room: 'Ruang 301',
                day: 2,
                startTime: '10:30',
                endTime: '12:30'
            },
            {
                id: 3,
                courseCode: 'WEB101',
                courseName: 'Web Development',
                lecturer: 'Ir. Siti Nurhaliza',
                room: 'Lab 201',
                day: 3,
                startTime: '13:00',
                endTime: '15:00'
            },
            {
                id: 4,
                courseCode: 'DB101',
                courseName: 'Database Design',
                lecturer: 'Dr. Rini Setiawati',
                room: 'Ruang 401',
                day: 4,
                startTime: '09:00',
                endTime: '11:00'
            },
            {
                id: 5,
                courseCode: 'ALG101',
                courseName: 'Algorithms',
                lecturer: 'Prof. Hendra Kusuma',
                room: 'Lab 301',
                day: 5,
                startTime: '14:00',
                endTime: '16:00'
            }
        ];

        function getScheduleStatus(startTime, endTime, scheduleDate) {
            const now = new Date();
            const [startHour, startMin] = startTime.split(':').map(Number);
            const [endHour, endMin] = endTime.split(':').map(Number);

            const startDate = new Date(scheduleDate);
            startDate.setHours(startHour, startMin, 0);

            const endDate = new Date(scheduleDate);
            endDate.setHours(endHour, endMin, 0);

            const isToday = scheduleDate.toDateString() === now.toDateString();
            const isCompleted = now > endDate;
            const isOngoing = now >= startDate && now < endDate;
            const isUpcoming = now < startDate;

            if (isCompleted) return { status: 'completed', label: 'Completed', icon: 'check-circle' };
            if (isOngoing && isToday) return { status: 'ongoing', label: 'Ongoing', icon: 'hourglass-half' };
            if (isToday) return { status: 'today', label: 'Today', icon: 'calendar-day' };
            if (isUpcoming) return { status: 'upcoming', label: 'Upcoming', icon: 'clock' };

            return { status: 'completed', label: 'Completed', icon: 'check-circle' };
        }

        function createScheduleCard(schedule, scheduleDate) {
            const status = getScheduleStatus(schedule.startTime, schedule.endTime, scheduleDate);
            const dateStr = scheduleDate.toLocaleDateString('id-ID', { weekday: 'short', month: 'short', day: 'numeric' });

            const card = document.createElement('div');
            card.className = 'schedule-card';
            card.innerHTML = `
                <div class="schedule-card-left">
                    <div class="schedule-time">
                        <i class="fas fa-clock"></i> ${schedule.startTime} - ${schedule.endTime}
                    </div>
                    <div class="schedule-course">
                        ${schedule.courseName}
                    </div>
                    <div class="schedule-room">
                        <i class="fas fa-door-open"></i> ${schedule.room}
                    </div>
                    <div class="schedule-lecturer">
                        <i class="fas fa-chalkboard-user"></i> ${schedule.lecturer}
                    </div>
                </div>
                <div class="schedule-card-right">
                    <span class="status-badge ${status.status}">
                        <i class="fas fa-${status.icon}"></i> ${status.label}
                    </span>
                    <div class="schedule-duration">
                        ${dateStr}
                    </div>
                </div>
            `;

            card.addEventListener('click', () => showScheduleDetail(schedule, scheduleDate, status));
            return card;
        }

        function showScheduleDetail(schedule, scheduleDate, status) {
            alert(`
📚 ${schedule.courseName}
⏰ ${schedule.startTime} - ${schedule.endTime}
🏛️ ${schedule.room}
👨‍🏫 ${schedule.lecturer}
📅 ${scheduleDate.toLocaleDateString('id-ID')}
Status: ${status.label}
            `);
        }

        function loadSchedules(view = 'day', referenceDate = new Date()) {
            const container = document.getElementById('scheduleContainer');
            const emptyState = document.getElementById('emptyState');
            const loadingState = document.getElementById('loadingState');

            loadingState.style.display = 'block';
            container.style.display = 'none';
            emptyState.style.display = 'none';

            setTimeout(() => {
                container.innerHTML = '';
                let schedulesToShow = [];

                if (view === 'day') {
                    const todaySchedules = sampleSchedules.filter(s => {
                        return s.day === referenceDate.getDay();
                    });

                    todaySchedules.forEach(schedule => {
                        const card = createScheduleCard(schedule, referenceDate);
                        container.appendChild(card);
                        schedulesToShow.push(schedule);
                    });

                    if (schedulesToShow.length === 0) {
                        emptyState.style.display = 'block';
                    } else {
                        container.style.display = 'grid';
                    }
                } else if (view === 'week') {
                    const weekStart = new Date(referenceDate);
                    weekStart.setDate(referenceDate.getDate() - referenceDate.getDay());

                    for (let i = 0; i < 7; i++) {
                        const date = new Date(weekStart);
                        date.setDate(weekStart.getDate() + i);

                        const daySchedules = sampleSchedules.filter(s => s.day === date.getDay());
                        daySchedules.forEach(schedule => {
                            const card = createScheduleCard(schedule, date);
                            container.appendChild(card);
                            schedulesToShow.push(schedule);
                        });
                    }

                    if (schedulesToShow.length === 0) {
                        emptyState.innerHTML = '<div class="empty-state-icon"><i class="fas fa-inbox"></i></div><p>No classes this week</p>';
                        emptyState.style.display = 'block';
                    } else {
                        container.style.display = 'grid';
                    }
                } else if (view === 'month') {
                    const monthStart = new Date(referenceDate.getFullYear(), referenceDate.getMonth(), 1);
                    const monthEnd = new Date(referenceDate.getFullYear(), referenceDate.getMonth() + 1, 0);

                    let currentDate = new Date(monthStart);
                    while (currentDate <= monthEnd) {
                        const daySchedules = sampleSchedules.filter(s => s.day === currentDate.getDay());
                        daySchedules.forEach(schedule => {
                            const card = createScheduleCard(schedule, new Date(currentDate));
                            container.appendChild(card);
                            schedulesToShow.push(schedule);
                        });
                        currentDate.setDate(currentDate.getDate() + 1);
                    }

                    if (schedulesToShow.length === 0) {
                        emptyState.innerHTML = '<div class="empty-state-icon"><i class="fas fa-inbox"></i></div><p>No classes this month</p>';
                        emptyState.style.display = 'block';
                    } else {
                        container.style.display = 'grid';
                    }
                }

                loadingState.style.display = 'none';
            }, 500);
        }

        function switchView(view) {
            currentView = view;
            
            document.querySelectorAll('.view-toggle button').forEach(btn => btn.classList.remove('active'));
            document.getElementById(`view${view.charAt(0).toUpperCase() + view.slice(1)}`).classList.add('active');

            loadSchedules(view, calendarPageDate);
        }

        // Initialize
        loadSchedules('day', calendarPageDate);
    </script>

    <script src="{{ asset('js/app.js') }}"></script>
@endsection
