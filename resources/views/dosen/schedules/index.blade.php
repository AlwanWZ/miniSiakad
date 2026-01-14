@extends('layouts.dosen')

@section('title', 'Jadwal Mengajar')

@section('content')
    <!-- Page Header -->
    <div class="page-header" style="margin-bottom: 32px;">
        <h1>Jadwal Mengajar</h1>
        <p style="transition: color 0.3s ease;">Daftar lengkap jadwal mengajar Anda untuk semua mata kuliah</p>

        <!-- Quick Stats -->
        @php
            $totalSchedules = $schedules->count();
            $uniqueDays = $schedules->pluck('day')->unique()->count();
            $totalHours = $schedules->sum(function($s) {
                $start = \Carbon\Carbon::createFromFormat('H:i:s', $s->start_time);
                $end = \Carbon\Carbon::createFromFormat('H:i:s', $s->end_time);
                return $end->diffInHours($start);
            });
        @endphp
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 20px;">
            <div style="background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Total Jadwal</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $totalSchedules }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #10b981, #34d399); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Hari Aktif</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $uniqueDays }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Total Jam</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $totalHours }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #8b5cf6, #a78bfa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Mata Kuliah</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $courses->count() }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card" style="margin-bottom: 32px;">
        <div style="padding: 24px; border-bottom: 1px solid var(--border-color, #e2e8f0);">
            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary, #0f172a); margin: 0 0 16px 0; transition: color 0.3s ease;">
                <i class="fas fa-filter"></i> Filter
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary, #64748b); margin-bottom: 8px; transition: color 0.3s ease;">Mata Kuliah</label>
                    <select id="filterCourse" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color, #e2e8f0); border-radius: 8px; font-size: 14px; background: var(--bg-input, white); cursor: pointer; transition: all 0.2s ease; color: var(--text-primary, #0f172a);" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--border-color, #e2e8f0)'" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='var(--border-color, #e2e8f0)'">
                        <option value="">Semua Mata Kuliah ({{ $courses->count() }})</option>
                        @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Weekly Schedule View -->
    <div class="card" style="margin-bottom: 32px;">
        <div style="padding: 24px;">
            <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); margin: 0 0 24px 0; transition: color 0.3s ease;">
                <i class="fas fa-calendar-week"></i> Jadwal Minggu Ini
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px;">
                @php
                    $days = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                    $dayColors = ['Monday' => '#3b82f6', 'Tuesday' => '#06b6d4', 'Wednesday' => '#10b981', 'Thursday' => '#f59e0b', 'Friday' => '#ef4444', 'Saturday' => '#8b5cf6'];
                @endphp
                @foreach($days as $key => $dayName)
                    @php
                        $daySchedules = $schedules->where('day', $key);
                    @endphp
                    <div style="background: var(--bg-card, white); border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08); border: 1px solid var(--border-color, #e2e8f0); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 10px 25px rgba(0, 0, 0, 0.12)'; this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0, 0, 0, 0.08)'; this.style.transform='translateY(0)'">
                        <div style="background: linear-gradient(135deg, {{ $dayColors[$key] }}, transparent); padding: 16px; color: white; font-weight: 700; text-align: center; border-bottom: 2px solid {{ $dayColors[$key] }}20;">
                            {{ $dayName }}
                        </div>
                        <div style="padding: 16px;">
                            @forelse($daySchedules as $sched)
                                <div style="padding: 12px; background: var(--bg-deadline, #f8fafc); border-radius: 8px; margin-bottom: 12px; transition: background 0.3s ease;">
                                    <div style="font-size: 12px; color: {{ $dayColors[$key] }}; font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 4px;">
                                        <i class="fas fa-clock"></i> {{ substr($sched->start_time, 0, 5) }}
                                    </div>
                                    <div style="font-size: 13px; font-weight: 700; color: var(--text-primary, #0f172a); margin-bottom: 4px; transition: color 0.3s ease;">{{ $sched->course->code }}</div>
                                    <div style="font-size: 11px; color: var(--text-secondary, #64748b); transition: color 0.3s ease;">{{ $sched->class_name }}</div>
                                    <div style="font-size: 11px; color: var(--text-secondary, #64748b); transition: color 0.3s ease;"><i class="fas fa-door-open"></i> {{ $sched->room }}</div>
                                </div>
                            @empty
                                <div style="text-align: center; padding: 20px; color: #cbd5e1;">
                                    <i class="fas fa-moon" style="font-size: 24px; margin-bottom: 8px; display: block;"></i>
                                    <span style="font-size: 12px;">Libur</span>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Detailed Schedule Table -->
    <div class="card">
        <div style="padding: 24px;">
            <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); margin: 0 0 20px 0; transition: color 0.3s ease;">
                <i class="fas fa-list"></i> Daftar Lengkap Jadwal
            </h3>

            @if($schedules->count() > 0)
                <div style="overflow-x: auto;">
                    <table style="width: 100%;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--border-color, #e2e8f0); background: var(--bg-deadline, #f8fafc); transition: all 0.3s ease;">
                                <th style="text-align: left; padding: 12px; color: var(--text-secondary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;">Hari</th>
                                <th style="text-align: left; padding: 12px; color: var(--text-secondary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;">Waktu</th>
                                <th style="text-align: left; padding: 12px; color: var(--text-secondary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;">Mata Kuliah</th>
                                <th style="text-align: left; padding: 12px; color: var(--text-secondary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;">Kelas</th>
                                <th style="text-align: left; padding: 12px; color: var(--text-secondary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;">Ruangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $schedule)
                                <tr class="schedule-row" data-course="{{ $schedule->course_id }}" style="border-bottom: 1px solid var(--border-color, #e2e8f0); background: transparent; transition: all 0.2s ease;" onmouseover="this.style.background='var(--bg-card, white)'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 12px;">
                                        <span style="background: var(--badge-day-bg, #dbeafe); color: var(--badge-day-text, #1e40af); padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-block; transition: all 0.3s ease;">{{ $schedule->day }}</span>
                                    </td>
                                    <td style="padding: 12px; color: var(--text-primary, #0f172a); transition: color 0.3s ease;">
                                        <div style="font-weight: 600; color: var(--text-primary, #0f172a); transition: color 0.3s ease;">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</div>
                                        <div style="font-size: 11px; color: var(--text-secondary, #94a3b8); margin-top: 2px; transition: color 0.3s ease;">{{ \Carbon\Carbon::createFromFormat('H:i:s', $schedule->start_time)->diffInHours(\Carbon\Carbon::createFromFormat('H:i:s', $schedule->end_time)) }} jam</div>
                                    </td>
                                    <td style="padding: 12px;">
                                        <div style="font-weight: 600; color: var(--text-primary, #0f172a); margin-bottom: 4px; transition: color 0.3s ease;">{{ $schedule->course->name }}</div>
                                        <div style="font-size: 12px; color: #60a5fa; font-weight: 700; transition: color 0.3s ease;">{{ $schedule->course->code }}</div>
                                    </td>
                                    <td style="padding: 12px;">
                                        <span style="background: var(--badge-class-bg, #ede9fe); color: var(--badge-class-text, #5b21b6); padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; transition: all 0.3s ease;">{{ $schedule->class_name }}</span>
                                    </td>
                                    <td style="padding: 12px; color: var(--text-primary, #0f172a); transition: color 0.3s ease;">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <i class="fas fa-map-marker-alt" style="color: #f59e0b; font-size: 14px;"></i>
                                            <span style="font-weight: 600; color: var(--text-primary, #0f172a); transition: color 0.3s ease;">{{ $schedule->room }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-calendar" style="font-size: 64px; color: var(--text-secondary, #cbd5e1); margin-bottom: 24px; display: block; transition: color 0.3s ease;"></i>
                    <h3 style="font-size: 24px; font-weight: 700; color: var(--text-secondary, #64748b); margin-bottom: 12px; transition: color 0.3s ease;">Belum Ada Jadwal</h3>
                    <p style="font-size: 15px; color: var(--text-secondary, #94a3b8); transition: color 0.3s ease;">Jadwal mengajar Anda akan ditampilkan di sini</p>
                </div>
            @endif
        </div>
    </div>

<style>
    .schedule-row {
        animation: slideIn 0.4s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ===== DARK MODE SUPPORT ===== */
    html.dark-mode {
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --bg-card: #1e293b;
        --border-color: #334155;
        --bg-input: #0f172a;
        --bg-deadline: #0f172a;
        --bg-filter-active: #1e293b;
        --badge-day-bg: rgba(59, 130, 246, 0.3);
        --badge-day-text: #93c5fd;
        --badge-class-bg: rgba(139, 92, 246, 0.3);
        --badge-class-text: #d8b4fe;
    }

    /* Page Header Dark Mode */
    html.dark-mode .page-header {
        color: #f1f5f9 !important;
    }

    html.dark-mode .page-header h1 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .page-header p {
        color: #cbd5e1 !important;
    }

    /* Stat Cards Dark Mode - Vibrant & Bright Colors */
    html.dark-mode [style*="background: linear-gradient(135deg, #3b82f6"] {
        background: linear-gradient(135deg, #2563eb, #3b82f6, #60a5fa) !important;
        box-shadow: 0 8px 24px rgba(59, 130, 246, 0.8), inset 0 1px 0 rgba(147, 197, 253, 0.6) !important;
        border: 1px solid rgba(96, 165, 250, 0.5) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #10b981"] {
        background: linear-gradient(135deg, #059669, #10b981, #34d399) !important;
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.8), inset 0 1px 0 rgba(167, 243, 208, 0.6) !important;
        border: 1px solid rgba(52, 211, 153, 0.5) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] {
        background: linear-gradient(135deg, #d97706, #f59e0b, #fbbf24) !important;
        box-shadow: 0 8px 24px rgba(245, 158, 11, 0.8), inset 0 1px 0 rgba(253, 191, 36, 0.6) !important;
        border: 1px solid rgba(251, 191, 36, 0.5) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #8b5cf6"] {
        background: linear-gradient(135deg, #7c3aed, #8b5cf6, #a78bfa) !important;
        box-shadow: 0 8px 24px rgba(139, 92, 246, 0.8), inset 0 1px 0 rgba(196, 181, 253, 0.6) !important;
        border: 1px solid rgba(167, 139, 250, 0.5) !important;
    }

    /* Stat Card Text Dark Mode */
    html.dark-mode [style*="background: linear-gradient(135deg, #3b82f6"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #3b82f6"] > div:nth-child(2),
    html.dark-mode [style*="background: linear-gradient(135deg, #10b981"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #10b981"] > div:nth-child(2),
    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] > div:nth-child(2),
    html.dark-mode [style*="background: linear-gradient(135deg, #8b5cf6"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #8b5cf6"] > div:nth-child(2) {
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }

    /* Card Dark Mode */
    html.dark-mode .card {
        background: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
    }

    /* Card Headers Dark Mode */
    html.dark-mode .card h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .card h3 i {
        color: #60a5fa !important;
    }

    /* Filter Labels Dark Mode */
    html.dark-mode .card label {
        color: #f1f5f9 !important;
    }

    /* Select Input Dark Mode */
    html.dark-mode #filterCourse {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode #filterCourse:hover {
        border-color: #475569 !important;
    }

    html.dark-mode #filterCourse:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3) !important;
    }

    /* Weekly Schedule Cards Dark Mode */
    html.dark-mode [style*="background: var(--bg-card, white); border-radius: 12px"] {
        background: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg"] [style*="padding: 16px; color: white"] {
        color: #ffffff !important;
    }

    /* Day Schedule Items Dark Mode */
    html.dark-mode [style*="padding: 12px; background: var(--bg-deadline"] {
        background: #0f172a !important;
        border-color: #334155 !important;
    }

    html.dark-mode [style*="padding: 12px; background: var(--bg-deadline"] > div {
        color: #f1f5f9 !important;
    }

    /* Table Dark Mode */
    html.dark-mode table thead {
        background: #0f172a !important;
    }

    html.dark-mode table thead tr {
        border-bottom-color: #334155 !important;
    }

    html.dark-mode table thead th {
        color: #cbd5e1 !important;
    }

    html.dark-mode table tbody tr {
        border-bottom-color: #334155 !important;
    }

    html.dark-mode table tbody td {
        color: #f1f5f9 !important;
    }

    html.dark-mode table tbody tr:hover {
        background: rgba(30, 41, 59, 0.8) !important;
    }

    /* Table Badges Dark Mode */
    html.dark-mode [style*="background: var(--badge-day-bg"] {
        background: rgba(59, 130, 246, 0.3) !important;
        color: #93c5fd !important;
    }

    html.dark-mode [style*="background: var(--badge-class-bg"] {
        background: rgba(139, 92, 246, 0.3) !important;
        color: #d8b4fe !important;
    }

    /* Empty State Dark Mode */
    html.dark-mode .card i {
        color: #475569 !important;
    }

    html.dark-mode .card > div h3 {
        color: #cbd5e1 !important;
    }

    html.dark-mode .card > div p {
        color: #94a3b8 !important;
    }
</style>

<script>
    document.getElementById('filterCourse').addEventListener('change', function() {
        const courseId = this.value;
        document.querySelectorAll('.schedule-row').forEach(row => {
            if (!courseId || row.dataset.course === courseId) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
