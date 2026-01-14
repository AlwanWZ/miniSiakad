@extends('layouts.dosen')

@section('title', 'Presensi & Kehadiran')

@section('content')
    <!-- Page Header -->
    <div class="page-header" style="margin-bottom: 32px;">
        <h1>Presensi & Kehadiran</h1>
        <p style="transition: color 0.3s ease;">Kelola dan pantau kehadiran mahasiswa di setiap kelas</p>

        <!-- Quick Stats -->
        @php
            $totalStudents = $attendance->sum('student_count');
            $presentCount = $attendance->where('status', 'Present')->count();
            $absentCount = $attendance->where('status', 'Absent')->count();
            $attendanceRate = $totalStudents > 0 ? round(($presentCount / $totalStudents) * 100) : 0;
        @endphp
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 20px;">
            <div style="background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Total Mahasiswa</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $totalStudents }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #10b981, #34d399); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Hadir</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $presentCount }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #ef4444, #f87171); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Absen</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $absentCount }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Tingkat Kehadiran</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $attendanceRate }}%</div>
            </div>
        </div>
    </div>

    <!-- Filter & Record Form Card -->
    <div class="card" style="margin-bottom: 32px;">
        <div style="padding: 24px;">
            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary, #0f172a); margin: 0 0 20px 0; transition: color 0.3s ease;">
                <i class="fas fa-plus-circle"></i> Rekam Presensi
            </h3>
            <form action="{{ route('dosen.createAttendance') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary, #64748b); margin-bottom: 8px; transition: color 0.3s ease;\">Mata Kuliah <span style="color: #ef4444;">*</span></label>
                        <select name="course_id" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; background: white; color: #0f172a; cursor: pointer; transition: all 0.2s ease;\" onmouseover=\"this.style.borderColor='#cbd5e1'\" onmouseout=\"this.style.borderColor='#e2e8f0'\" onfocus=\"this.style.borderColor='#3b82f6'\" onblur=\"this.style.borderColor='#e2e8f0'\">
                            <option value="">Pilih Mata Kuliah</option>
                            @foreach($courses as $course)
                            <option value="{{ $course->id }}\">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary, #64748b); margin-bottom: 8px; transition: color 0.3s ease;\">Tanggal <span style="color: #ef4444;">*</span></label>
                        <input type="date" name="attendance_date" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; background: white; color: #0f172a; transition: all 0.2s ease;\" onmouseover=\"this.style.borderColor='#cbd5e1'\" onmouseout=\"this.style.borderColor='#e2e8f0'\" onfocus=\"this.style.borderColor='#3b82f6'\" onblur=\"this.style.borderColor='#e2e8f0'\">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary, #64748b); margin-bottom: 8px; transition: color 0.3s ease;\">Status <span style="color: #ef4444;">*</span></label>
                        <select name="status" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; background: white; color: #0f172a; cursor: pointer; transition: all 0.2s ease;\" onmouseover=\"this.style.borderColor='#cbd5e1'\" onmouseout=\"this.style.borderColor='#e2e8f0'\" onfocus=\"this.style.borderColor='#3b82f6'\" onblur=\"this.style.borderColor='#e2e8f0'\">
                            <option value="">Pilih Status</option>
                            <option value="Present">Hadir</option>
                            <option value="Absent">Absen</option>
                            <option value="Late">Terlambat</option>
                        </select>
                    </div>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" style="padding: 10px 24px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; font-size: 14px;\" onmouseover=\"this.style.boxShadow='0 8px 20px rgba(59, 130, 246, 0.4)'\" onmouseout=\"this.style.boxShadow='0 2px 8px rgba(59, 130, 246, 0.2)'\">
                        <i class="fas fa-check-circle" style="color: #ffffff; margin-right: 6px;\"></i> Catat Presensi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance History -->
    <div class=\"card\">
        <div style=\"padding: 24px;\">
            <h3 style=\"font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); margin: 0 0 20px 0; transition: color 0.3s ease;\">
                <i class=\"fas fa-history\"></i> Riwayat Presensi
            </h3>

            @if($attendance->count() > 0)
                <div style=\"overflow-x: auto;\">
                    <table style=\"width: 100%;\">
                        <thead>
                            <tr style=\"border-bottom: 2px solid #e2e8f0; background: #f8fafc;\">
                                <th style=\"text-align: left; padding: 12px; color: var(--text-primary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;\">Tanggal</th>
                                <th style=\"text-align: left; padding: 12px; color: var(--text-primary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;\">Mata Kuliah</th>
                                <th style=\"text-align: left; padding: 12px; color: var(--text-primary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;\">Status</th>
                                <th style=\"text-align: left; padding: 12px; color: var(--text-primary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;\">Mahasiswa</th>
                                <th style=\"text-align: left; padding: 12px; color: var(--text-primary, #64748b); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease;\">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attendance as $record)
                                <tr style=\"border-bottom: 1px solid #f1f5f9; transition: all 0.2s ease;\" onmouseover=\"this.style.background='#f8fafc'\" onmouseout=\"this.style.background='white'\">
                                    <td style=\"padding: 12px;\">
                                        <div style=\"font-weight: 600; color: var(--text-primary, #0f172a); transition: color 0.3s ease;\">{{ $record->attendance_date->format('d M Y') }}</div>
                                        <div style=\"font-size: 11px; color: var(--text-secondary, #94a3b8); transition: color 0.3s ease;\">{{ $record->attendance_date->translatedFormat('l') }}</div>
                                    </td>
                                    <td style=\"padding: 12px;\">
                                        <div style=\"font-weight: 600; color: var(--text-primary, #0f172a); transition: color 0.3s ease;\">{{ $record->course_name ?? 'N/A' }}</div>
                                        <div style=\"font-size: 12px; color: #3b82f6; font-weight: 700;\">{{ $record->course_code ?? 'N/A' }}</div>
                                    </td>
                                    <td style=\"padding: 12px;\">
                                        @php
                                            $statusColor = match($record->status) {
                                                'Present' => '#10b981',
                                                'Absent' => '#ef4444',
                                                'Late' => '#f59e0b',
                                                default => '#6b7280'
                                            };
                                            $statusText = match($record->status) {
                                                'Present' => 'Hadir',
                                                'Absent' => 'Absen',
                                                'Late' => 'Terlambat',
                                                default => $record->status
                                            };
                                            $statusIcon = match($record->status) {
                                                'Present' => 'check-circle',
                                                'Absent' => 'times-circle',
                                                'Late' => 'clock',
                                                default => 'circle'
                                            };
                                        @endphp
                                        <span style="background: {{ $statusColor }}20; color: {{ $statusColor }}; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fas fa-{{ $statusIcon }}"></i>
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td style="padding: 12px;">
                                        <div style="font-weight: 600; color: #0f172a;">{{ $record->student_count }}</div>
                                        <div style="font-size: 11px; color: #94a3b8;">mahasiswa</div>
                                    </td>
                                    <td style="padding: 12px;">
                                        <button type="button" onclick="editAttendance(this)" data-id="{{ $record->id }}" style="padding: 6px 12px; background: #f3f4f6; color: #3b82f6; border: 1px solid #d1d5db; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.2s ease; margin-right: 6px;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('dosen.deleteAttendance', $record->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')" style="padding: 6px 12px; background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-clipboard-list" style="font-size: 64px; color: #cbd5e1; margin-bottom: 24px; display: block;"></i>
                    <h3 style="font-size: 24px; font-weight: 700; color: #64748b; margin-bottom: 12px;">Belum Ada Presensi</h3>
                    <p style="font-size: 15px; color: #94a3b8;">Mulai catat presensi mahasiswa menggunakan form di atas</p>
                </div>
            @endif
        </div>
    </div>

<style>
    .page-header {
        animation: slideIn 0.5s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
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
    }

    /* Page Header Dark Mode */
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

    html.dark-mode [style*="background: linear-gradient(135deg, #ef4444"] {
        background: linear-gradient(135deg, #dc2626, #ef4444, #f87171) !important;
        box-shadow: 0 8px 24px rgba(239, 68, 68, 0.8), inset 0 1px 0 rgba(248, 113, 113, 0.6) !important;
        border: 1px solid rgba(248, 113, 113, 0.5) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] {
        background: linear-gradient(135deg, #d97706, #f59e0b, #fbbf24) !important;
        box-shadow: 0 8px 24px rgba(245, 158, 11, 0.8), inset 0 1px 0 rgba(253, 191, 36, 0.6) !important;
        border: 1px solid rgba(251, 191, 36, 0.5) !important;
    }

    /* Stat Card Text Dark Mode */
    html.dark-mode [style*="background: linear-gradient(135deg, #3b82f6"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #3b82f6"] > div:nth-child(2),
    html.dark-mode [style*="background: linear-gradient(135deg, #10b981"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #10b981"] > div:nth-child(2),
    html.dark-mode [style*="background: linear-gradient(135deg, #ef4444"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #ef4444"] > div:nth-child(2),
    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] > div:nth-child(2) {
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }

    /* Card Dark Mode */
    html.dark-mode .card {
        background: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
    }

    /* Card Header & Labels Dark Mode */
    html.dark-mode .card h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .card label {
        color: #f1f5f9 !important;
    }

    /* Form Inputs Dark Mode */
    html.dark-mode .card input[type="text"],
    html.dark-mode .card input[type="date"],
    html.dark-mode .card select {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode .card input[type="text"]:hover,
    html.dark-mode .card input[type="date"]:hover,
    html.dark-mode .card select:hover {
        border-color: #475569 !important;
    }

    html.dark-mode .card input[type="text"]:focus,
    html.dark-mode .card input[type="date"]:focus,
    html.dark-mode .card select:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3) !important;
    }

    /* Button Dark Mode */
    html.dark-mode .card button {
        background: linear-gradient(135deg, #3b82f6, #60a5fa) !important;
        color: white !important;
        border: none !important;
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

    /* Status Badge Dark Mode */
    html.dark-mode span[style*="background: #10b981"] {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.3), rgba(52, 211, 153, 0.3)) !important;
        color: #86efac !important;
    }

    html.dark-mode span[style*="background: #ef4444"] {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.3), rgba(248, 113, 113, 0.3)) !important;
        color: #fca5a5 !important;
    }

    html.dark-mode span[style*="background: #f59e0b"] {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.3), rgba(251, 191, 36, 0.3)) !important;
        color: #fbbf24 !important;
    }

    /* Empty State Dark Mode */
    html.dark-mode .card i[style*="font-size: 64px"] {
        color: #475569 !important;
    }

    html.dark-mode .card h3[style*="font-size: 24px"] {
        color: #cbd5e1 !important;
    }

    html.dark-mode .card p[style*="font-size: 15px"] {
        color: #94a3b8 !important;
    }
</style>

<script>
function editAttendance(button) {
    alert('Edit attendance feature coming soon');
}
</script>
@endsection
