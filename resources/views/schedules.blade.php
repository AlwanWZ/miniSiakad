@extends('layouts.app')

@section('title', 'Jadwal Kuliah')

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

        /* ========== SCHEDULES PAGE STYLES ========== */
        .schedules-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 24px;
        }

        .page-title { font-size: 32px; font-weight: 700; color: #1e293b; margin-bottom: 30px; transition: color 0.3s ease; display: flex; align-items: center; gap: 12px; }
        html.dark-mode .page-title { color: #f1f5f9; }

        /* ========== STATS SECTION ========== */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }

        .stat-card { 
            padding: 28px; 
            border-radius: 16px; 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07); 
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:nth-child(1) {
            background: linear-gradient(135deg, #dbeafe 0%, #e0f2fe 100%);
            border-left: 4px solid #3b82f6;
        }

        .stat-card:nth-child(2) {
            background: linear-gradient(135deg, #d1fae5 0%, #d1fae5 100%);
            border-left: 4px solid #10b981;
        }

        .stat-card:nth-child(3) {
            background: linear-gradient(135deg, #fef08a 0%, #fef3c7 100%);
            border-left: 4px solid #f59e0b;
        }

        html.dark-mode .stat-card:nth-child(1) {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%) !important;
            border-left-color: #60a5fa !important;
        }

        html.dark-mode .stat-card:nth-child(2) {
            background: linear-gradient(135deg, #065f46 0%, #047857 100%) !important;
            border-left-color: #6ee7b7 !important;
        }

        html.dark-mode .stat-card:nth-child(3) {
            background: linear-gradient(135deg, #78350f 0%, #92400e 100%) !important;
            border-left-color: #fcd34d !important;
        }

        html.dark-mode .stat-card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2), transparent);
            border-radius: 50%;
            transform: translate(30px, -30px);
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        html.dark-mode .stat-card:hover {
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.4) !important;
        }

        .stat-value { 
            font-size: 36px; 
            font-weight: 800; 
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .stat-card:nth-child(1) .stat-value {
            background: linear-gradient(135deg, #0c4a6e, #0369a1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-card:nth-child(2) .stat-value {
            background: linear-gradient(135deg, #065f46, #047857);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-card:nth-child(3) .stat-value {
            background: linear-gradient(135deg, #92400e, #b45309);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        html.dark-mode .stat-card:nth-child(1) .stat-value {
            background: linear-gradient(135deg, #93c5fd, #bfdbfe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        html.dark-mode .stat-card:nth-child(2) .stat-value {
            background: linear-gradient(135deg, #6ee7b7, #a7f3d0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        html.dark-mode .stat-card:nth-child(3) .stat-value {
            background: linear-gradient(135deg, #fcd34d, #fde68a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-label { 
            font-size: 14px; 
            font-weight: 600;
            transition: color 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
        }

        .stat-card:nth-child(1) .stat-label { 
            color: #0c4a6e;
        }

        .stat-card:nth-child(2) .stat-label { 
            color: #065f46;
        }

        .stat-card:nth-child(3) .stat-label { 
            color: #92400e;
        }

        html.dark-mode .stat-card:nth-child(1) .stat-label { 
            color: #bfdbfe !important;
        }

        html.dark-mode .stat-card:nth-child(2) .stat-label { 
            color: #a7f3d0 !important;
        }

        html.dark-mode .stat-card:nth-child(3) .stat-label { 
            color: #fde68a !important;
        }

        /* ========== SCHEDULE TABLE ========== */
        .schedule-table { 
            background: white; 
            border-radius: 16px; 
            overflow: hidden; 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        html.dark-mode .schedule-table {
            background: #1e293b !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important;
        }

        .table-header { 
            display: grid; 
            grid-template-columns: 100px repeat(5, 1fr); 
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
            color: white; 
            font-weight: 700; 
            padding: 0;
            transition: all 0.3s ease;
        }

        html.dark-mode .table-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%) !important;
        }

        .table-header-cell { 
            padding: 16px; 
            text-align: center; 
            font-size: 13px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .table-row { 
            display: grid; 
            grid-template-columns: 100px repeat(5, 1fr); 
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        html.dark-mode .table-row {
            border-bottom-color: #334155 !important;
        }

        .table-row:hover { 
            background: #f0f9ff;
        }

        html.dark-mode .table-row:hover {
            background: #334155 !important;
        }

        .table-row:last-child { border-bottom: none; }

        .table-cell { 
            padding: 16px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            text-align: center; 
            font-size: 13px;
            transition: all 0.3s ease;
        }

        html.dark-mode .table-cell {
            color: #cbd5e1 !important;
        }

        .time-slot { 
            color: #3b82f6; 
            font-weight: 700;
            font-size: 13px;
            transition: color 0.3s ease;
        }

        html.dark-mode .time-slot {
            color: #60a5fa !important;
        }

        .day-empty { 
            color: #cbd5e1; 
            font-style: italic;
            font-size: 13px;
            transition: color 0.3s ease;
        }

        html.dark-mode .day-empty {
            color: #475569 !important;
        }

        .class-item { 
            background: linear-gradient(135deg, #dbeafe, #e0f2fe); 
            border-left: 4px solid #3b82f6; 
            padding: 14px; 
            border-radius: 10px; 
            min-height: 110px; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            cursor: pointer; 
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin: 4px;
        }

        html.dark-mode .class-item {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
            border-left-color: #60a5fa !important;
        }

        .class-item::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 60px;
            height: 60px;
            background: radial-gradient(circle, rgba(255,255,255,0.2), transparent);
            border-radius: 50%;
        }

        .class-item:hover { 
            box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
            transform: translateY(-4px) scale(1.02);
        }

        html.dark-mode .class-item:hover {
            box-shadow: 0 8px 16px rgba(96, 165, 250, 0.3) !important;
        }

        .class-name { 
            font-weight: 700; 
            color: #1e40af; 
            margin-bottom: 6px;
            font-size: 13px;
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }

        html.dark-mode .class-name {
            color: #93c5fd !important;
        }

        .class-code { 
            font-size: 11px; 
            color: #0c4a6e;
            font-weight: 600;
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }

        html.dark-mode .class-code {
            color: #bfdbfe !important;
        }

        .class-info {
            font-size: 11px;
            color: #0c4a6e;
            margin-top: 4px;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: color 0.3s ease;
        }

        html.dark-mode .class-info {
            color: #bfdbfe !important;
        }

        /* ========== COURSE LIST TABLE ========== */
        .course-section {
            background: white;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            transition: all 0.3s ease;
        }

        html.dark-mode .course-section {
            background: #1e293b !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important;
        }

        .section-title { 
            font-size: 20px; 
            font-weight: 700; 
            margin-bottom: 24px; 
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: color 0.3s ease;
        }

        html.dark-mode .section-title {
            color: #f1f5f9 !important;
        }

        .table-responsive { overflow-x: auto; }

        table { 
            width: 100%; 
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        html.dark-mode thead {
            background: #0f172a !important;
            border-bottom: 2px solid #334155 !important;
        }

        th { 
            padding: 16px; 
            text-align: left; 
            font-weight: 700; 
            color: #1e293b; 
            font-size: 13px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        html.dark-mode th {
            color: #f1f5f9 !important;
        }

        td { 
            padding: 14px 16px; 
            border-bottom: 1px solid #e2e8f0; 
            font-size: 14px; 
            color: #475569;
            transition: all 0.3s ease;
        }

        html.dark-mode td {
            border-bottom: 1px solid #334155 !important;
            color: #cbd5e1 !important;
        }

        tbody tr:hover { 
            background: #f0f9ff;
        }

        html.dark-mode tbody tr:hover {
            background: #334155 !important;
        }

        .code-badge {
            background: linear-gradient(135deg, #dbeafe, #e0f2fe);
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        html.dark-mode .code-badge {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
            color: #93c5fd !important;
        }

        .sks-badge {
            background: linear-gradient(135deg, #dcfce7, #d1fae5);
            color: #065f46;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 700;
            text-align: center;
            min-width: 40px;
            transition: all 0.3s ease;
        }

        html.dark-mode .sks-badge {
            background: linear-gradient(135deg, #164e63, #0c4a6e) !important;
            color: #a5f3fc !important;
        }

        .empty-state { 
            text-align: center; 
            padding: 80px 20px; 
            background: white; 
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        html.dark-mode .empty-state {
            background: #1e293b !important;
        }

        .empty-state i { 
            font-size: 80px; 
            color: #cbd5e1; 
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state p { 
            font-size: 16px; 
            color: #64748b;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        html.dark-mode .empty-state p {
            color: #94a3b8 !important;
        }

        @media (max-width: 1024px) { 
            .table-header, .table-row { 
                grid-template-columns: 80px repeat(3, 1fr); 
            } 
        }

        @media (max-width: 768px) {
            .table-header-cell {
                font-size: 12px;
                padding: 12px;
            }
            .table-cell {
                padding: 12px;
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
@endsection

@section('content')
<div class="schedules-container">
        <h1 class="page-title">
            <i class="fas fa-calendar-alt"></i> Jadwal Kuliah
        </h1>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ auth()->user()->schedules()->count() }}</div>
                <div class="stat-label">Total Mata Kuliah</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ auth()->user()->schedules()->sum('credits') }}</div>
                <div class="stat-label">Total SKS</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">5</div>
                <div class="stat-label">Hari Aktif</div>
            </div>
        </div>

        @if(auth()->user()->schedules()->count() > 0)
            <div class="schedule-table">
                <div class="table-header">
                    <div class="table-header-cell"><i class="fas fa-clock"></i> Jam</div>
                    <div class="table-header-cell">Senin</div>
                    <div class="table-header-cell">Selasa</div>
                    <div class="table-header-cell">Rabu</div>
                    <div class="table-header-cell">Kamis</div>
                    <div class="table-header-cell">Jumat</div>
                </div>

                @php
                    $times = [
                        '07:00 - 08:40',
                        '09:00 - 10:40',
                        '11:00 - 12:40',
                        '13:00 - 14:40',
                        '15:00 - 16:40'
                    ];
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                @endphp

                @foreach($times as $timeSlot)
                    <div class="table-row">
                        <div class="table-cell time-slot">{{ $timeSlot }}</div>
                        @foreach($days as $day)
                            @php
                                $schedule = auth()->user()->schedules()->where('day', $day)->first();
                            @endphp
                            <div class="table-cell">
                                @if($schedule)
                                    <div class="class-item" title="{{ $schedule->course_name }}">
                                        <div class="class-name">{{ Str::limit($schedule->course_name, 16) }}</div>
                                        <div class="class-code">{{ $schedule->course_code }}</div>
                                        <div class="class-info"><i class="fas fa-door-open"></i> {{ $schedule->room }}</div>
                                        <div class="class-info"><i class="fas fa-chalkboard-user"></i> {{ Str::limit($schedule->lecturer, 14) }}</div>
                                    </div>
                                @else
                                    <div class="day-empty">-</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-calendar-slash"></i>
                <p>Jadwal belum tersedia</p>
            </div>
        @endif

        <div class="course-section">
            <h2 class="section-title">
                <i class="fas fa-list"></i> Daftar Mata Kuliah
            </h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 120px;">Kode MK</th>
                            <th>Mata Kuliah</th>
                            <th style="width: 200px;">Pengajar</th>
                            <th style="width: 120px;">Ruangan</th>
                            <th style="width: 80px; text-align: center;">SKS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(auth()->user()->schedules()->get() as $schedule)
                            <tr>
                                <td><span class="code-badge">{{ $schedule->course_code }}</span></td>
                                <td style="font-weight: 500;">{{ $schedule->course_name }}</td>
                                <td><i class="fas fa-user" style="margin-right: 6px; color: #3b82f6;"></i> {{ $schedule->lecturer }}</td>
                                <td><i class="fas fa-door-open" style="margin-right: 6px; color: #3b82f6;"></i> {{ $schedule->room }}</td>
                                <td><span class="sks-badge">{{ $schedule->credits }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 30px; text-align: center; color: #64748b;">
                                    <i class="fas fa-inbox" style="font-size: 32px; opacity: 0.5; margin-bottom: 8px; display: block;"></i>
                                    Tidak ada jadwal
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
