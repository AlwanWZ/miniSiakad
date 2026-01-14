@extends('layouts.dosen')

@section('title', 'Daftar Mahasiswa')

@section('content')
    <!-- Page Header -->
    <div class="page-header" style="margin-bottom: 24px;">
        <h1>Daftar Mahasiswa</h1>
        <p style="color: var(--text-secondary, #64748b); transition: color 0.3s ease;">Kelola mahasiswa di setiap mata kuliah</p>

        <!-- Quick Stats -->
        @php
            $totalStudents = $students->count();
            $totalCourses = $courses->count();
            $activeStudents = $students->where('is_active', true)->count();
        @endphp
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 20px;">
            <div style="background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Total Mahasiswa</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $totalStudents }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #10b981, #34d399); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Mahasiswa Aktif</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $activeStudents }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Mata Kuliah</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $totalCourses }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #8b5cf6, #a78bfa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Rata-rata per Kelas</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $totalStudents > 0 ? round($totalStudents / $totalCourses) : 0 }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card" style="margin-bottom: 24px;">
        <div style="padding: 24px; border-bottom: 1px solid #e2e8f0;">
            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease; margin: 0 0 16px 0;">
                <i class="fas fa-filter"></i> Filter
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary, #64748b); transition: color 0.3s ease; margin-bottom: 8px;">Cari Mahasiswa</label>
                    <div style="position: relative;">
                        <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none;"></i>
                        <input type="text" id="searchInput" placeholder="Nama atau NIM..." style="width: 100%; padding: 10px 12px 10px 36px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.2s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='#e2e8f0'" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 8px;">Mata Kuliah</label>
                    <select id="filterCourse" style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='#e2e8f0'" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'">
                        <option value="">Semua Mata Kuliah ({{ $courses->count() }})</option>
                        @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Students Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; margin-bottom: 32px;" id="studentGrid">
        @forelse($students as $student)
            <div class="student-card" data-course="{{ implode(',', $student->courses->pluck('id')->toArray()) }}" style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); overflow: hidden; transition: all 0.3s ease; animation: slideIn 0.4s ease;" onmouseover="this.style.boxShadow='0 12px 24px rgba(0, 0, 0, 0.15)'; this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.08)'; this.style.transform='translateY(0)'">
                <!-- Header with Gradient -->
                <div style="height: 4px; background: linear-gradient(135deg, #3b82f6, #60a5fa);"></div>

                <!-- Card Body -->
                <div style="padding: 20px;">
                    <!-- Avatar & Name -->
                    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                        @if($student->avatar)
                            <img src="{{ asset('storage/' . $student->avatar) }}" 
                                 alt="{{ $student->name }}" 
                                 style="width: 48px; height: 48px; border-radius: 50%; border: 2px solid #e2e8f0; object-fit: cover;">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&size=48&background=random" 
                                 style="width: 48px; height: 48px; border-radius: 50%; border: 2px solid #e2e8f0;">
                        @endif
                        <div style="flex: 1; min-width: 0;">
                            <h3 style="font-size: 15px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease; margin: 0 0 4px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $student->name }}</h3>
                            <p style="font-size: 12px; color: #94a3b8; margin: 0;">{{ $student->nim }}</p>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div style="display: flex; gap: 8px; margin-bottom: 16px;">
                        <span style="background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase;">Aktif</span>
                        <span style="background: #ede9fe; color: #5b21b6; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">{{ $student->courses->count() }} MK</span>
                    </div>

                    <!-- Info Section -->
                    <div style="border-top: 1px solid #f1f5f9; padding-top: 12px; margin-bottom: 12px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="font-size: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease;">Email</span>
                            <span style="font-size: 12px; color: var(--text-primary, #0f172a); transition: color 0.3s ease; font-weight: 700;">{{ substr($student->email, 0, 20) }}...</span>
                        </div>
                        @if($student->academicRecord)
                            <div style="display: flex; justify-content: space-between;">
                                <span style="font-size: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease;">IPK</span>
                                <span style="font-size: 12px; color: var(--text-primary, #0f172a); transition: color 0.3s ease; font-weight: 700;">{{ $student->academicRecord->ipk ?? '-' }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Action Button -->
                    <button type="button" onclick="openStudentModal('{{ $student->id }}')" style="width: 100%; padding: 10px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.boxShadow='0 6px 16px rgba(59, 130, 246, 0.3)'" onmouseout="this.style.boxShadow='none'">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </button>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                <i class="fas fa-users" style="font-size: 64px; color: #cbd5e1; margin-bottom: 24px; display: block;"></i>
                <h3 style="font-size: 24px; font-weight: 700; color: #64748b; margin-bottom: 12px;">Belum Ada Mahasiswa</h3>
                <p style="font-size: 15px; color: #94a3b8;">Mahasiswa akan ditampilkan di sini</p>
            </div>
        @endforelse
    </div>

    <!-- Student Detail Modal -->
    @foreach($students as $student)
        <div id="studentModal{{ $student->id }}" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
            <div style="background: white; border-radius: 12px; max-width: 500px; width: 100%; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); max-height: 90vh; overflow-y: auto;">
                <!-- Modal Header -->
                <div style="padding: 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                    <h2 style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease; margin: 0;">Profil Mahasiswa</h2>
                    <button onclick="closeStudentModal('{{ $student->id }}')" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">✕</button>
                </div>

                <!-- Modal Body -->
                <div style="padding: 24px;">
                    <!-- Avatar -->
                    <div style="text-align: center; margin-bottom: 24px;">
                        @if($student->avatar)
                            <img src="{{ asset('storage/' . $student->avatar) }}" 
                                 alt="{{ $student->name }}" 
                                 style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid #e2e8f0; object-fit: cover;">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&size=80&background=random" 
                                 style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid #e2e8f0;">
                        @endif
                    </div>

                    <!-- Name & Basic Info -->
                    <div style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
                        <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease; margin: 0 0 4px 0;">{{ $student->name }}</h3>
                        <p style="font-size: 13px; color: #94a3b8; margin: 0;">{{ $student->nim }}</p>
                    </div>

                    <!-- Contact Info -->
                    <div style="margin-bottom: 24px;">
                        <h4 style="font-size: 13px; font-weight: 700; color: var(--text-secondary, #64748b); transition: color 0.3s ease; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">Kontak</h4>
                        <div style="display: flex; align-items: center; gap: 12px; padding: 10px; background: #f1f5f9; border-radius: 8px;">
                            <i class="fas fa-envelope" style="color: #3b82f6;"></i>
                            <span style="font-size: 13px; color: var(--text-primary, #0f172a); transition: color 0.3s ease;">{{ $student->email }}</span>
                        </div>
                    </div>

                    <!-- Academic Info -->
                    @if($student->academicRecord)
                        <div style="margin-bottom: 24px;">
                            <h4 style="font-size: 13px; font-weight: 700; color: var(--text-secondary, #64748b); transition: color 0.3s ease; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">Informasi Akademik</h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                                    <div style="font-size: 11px; color: var(--text-secondary, #94a3b8); transition: color 0.3s ease; margin-bottom: 4px;">IPK</div>
                                    <div style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease;">{{ $student->academicRecord->ipk ?? '-' }}</div>
                                </div>
                                <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                                    <div style="font-size: 11px; color: var(--text-secondary, #94a3b8); transition: color 0.3s ease; margin-bottom: 4px;">Semester</div>
                                    <div style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease;">{{ $student->academicRecord->semester ?? '-' }}</div>
                                </div>
                                <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                                    <div style="font-size: 11px; color: var(--text-secondary, #94a3b8); transition: color 0.3s ease; margin-bottom: 4px;">IP Semester</div>
                                    <div style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease;">{{ $student->academicRecord->ip_semester ?? '-' }}</div>
                                </div>
                                <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                                    <div style="font-size: 11px; color: var(--text-secondary, #94a3b8); transition: color 0.3s ease; margin-bottom: 4px;">Total SKS</div>
                                    <div style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease;">{{ $student->academicRecord->total_sks_completed ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Courses -->
                    <div>
                        <h4 style="font-size: 13px; font-weight: 700; color: var(--text-secondary, #64748b); transition: color 0.3s ease; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">Mata Kuliah Diikuti</h4>
                        @if($student->courses->count() > 0)
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                @foreach($student->courses as $course)
                                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px; border-left: 3px solid #3b82f6;">
                                        <div style="font-size: 11px; color: #3b82f6; font-weight: 700;">{{ $course->code }}</div>
                                        <div style="font-size: 13px; font-weight: 600; color: #0f172a;">{{ $course->name }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div style="text-align: center; padding: 20px; color: #cbd5e1;">
                                <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: 8px; display: block;"></i>
                                Belum mengambil mata kuliah
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Modal Footer -->
                <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; text-align: right;">
                    <button onclick="closeStudentModal('{{ $student->id }}')" style="padding: 10px 20px; background: #f3f4f6; color: #374151; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endforeach

<style>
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
    html.dark-mode [style*="background: linear-gradient(135deg, #3b82f6"] > div,
    html.dark-mode [style*="background: linear-gradient(135deg, #10b981"] > div,
    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] > div,
    html.dark-mode [style*="background: linear-gradient(135deg, #8b5cf6"] > div {
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }

    /* Filter Card Dark Mode */
    html.dark-mode .card {
        background: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode .card h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .card label {
        color: #f1f5f9 !important;
    }

    /* Search Input Dark Mode */
    html.dark-mode #searchInput {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode #searchInput:hover {
        border-color: #475569 !important;
    }

    html.dark-mode #searchInput:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3) !important;
    }

    html.dark-mode #searchInput::placeholder {
        color: #64748b;
    }

    /* Course Filter Dark Mode */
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

    /* Search Icon Dark Mode */
    html.dark-mode i[style*="color: #94a3b8"] {
        color: #64748b !important;
    }

    /* Student Card Dark Mode */
    html.dark-mode .student-card {
        background: #1e293b !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode .student-card:hover {
        box-shadow: 0 12px 24px rgba(59, 130, 246, 0.2) !important;
    }

    /* Student Card Content Dark Mode */
    html.dark-mode .student-card h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .student-card p {
        color: #cbd5e1 !important;
    }

    /* Badge Dark Mode */
    html.dark-mode span[style*="background: #dbeafe"] {
        background: rgba(59, 130, 246, 0.3) !important;
        color: #93c5fd !important;
    }

    html.dark-mode span[style*="background: #ede9fe"] {
        background: rgba(139, 92, 246, 0.3) !important;
        color: #d8b4fe !important;
    }

    /* Student Card Button Dark Mode */
    html.dark-mode button[onclick*="openStudentModal"] {
        background: linear-gradient(135deg, #3b82f6, #60a5fa) !important;
        color: white !important;
    }

    /* Avatar Border Dark Mode */
    html.dark-mode img[style*="border: 2px solid #e2e8f0"] {
        border-color: #334155 !important;
    }

    /* Empty State Dark Mode */
    html.dark-mode [style*="grid-column: 1 / -1"] {
        color: #f1f5f9;
    }

    html.dark-mode [style*="color: #cbd5e1"] {
        color: #475569 !important;
    }

    html.dark-mode [style*="color: #64748b"] {
        color: #cbd5e1 !important;
    }

    html.dark-mode [style*="color: #94a3b8"] {
        color: #64748b !important;
    }

    /* Modal Dark Mode */
    html.dark-mode [id*="studentModal"] {
        background: rgba(0, 0, 0, 0.7) !important;
    }

    html.dark-mode [id*="studentModal"] > div {
        background: #1e293b !important;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5) !important;
    }

    html.dark-mode [id*="studentModal"] h2 {
        color: #f1f5f9 !important;
    }

    html.dark-mode [id*="studentModal"] h3,
    html.dark-mode [id*="studentModal"] h4 {
        color: #f1f5f9 !important;
    }

    html.dark-mode [id*="studentModal"] p {
        color: #cbd5e1 !important;
    }

    html.dark-mode [style*="background: #f8fafc"] {
        background: #0f172a !important;
    }

    html.dark-mode [style*="background: #f1f5f9"] {
        background: #0f172a !important;
    }

    html.dark-mode [style*="color: #f3f4f6"] {
        background: #334155 !important;
    }

    html.dark-mode button[onclick*="closeStudentModal"] {
        background: #334155 !important;
        color: #f1f5f9 !important;
    }

    html.dark-mode button[onclick*="closeStudentModal"]:hover {
        background: #475569 !important;
    }
</style>

<script>
function openStudentModal(studentId) {
    const modal = document.getElementById('studentModal' + studentId);
    modal.style.display = 'flex';
}

function closeStudentModal(studentId) {
    const modal = document.getElementById('studentModal' + studentId);
    modal.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterCourse = document.getElementById('filterCourse');
    const studentCards = document.querySelectorAll('.student-card');

    function filterStudents() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCourse = filterCourse.value;

        studentCards.forEach(card => {
            const name = card.querySelector('h3').textContent.toLowerCase();
            const nim = card.querySelector('p').textContent.toLowerCase();
            const courses = card.dataset.course;

            const matchSearch = name.includes(searchTerm) || nim.includes(searchTerm);
            const matchCourse = !selectedCourse || courses.split(',').includes(selectedCourse);

            card.style.display = matchSearch && matchCourse ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterStudents);
    filterCourse.addEventListener('change', filterStudents);

    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        if (e.target.id.startsWith('studentModal')) {
            e.target.style.display = 'none';
        }
    });
});
</script>
@endsection
