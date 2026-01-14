@extends('layouts.dosen')

@section('title', 'Nilai dan KHS')

@section('content')
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <div>
            <h1>Input Nilai</h1>
            <p style="color: var(--text-secondary, #64748b); transition: color 0.3s ease;">Input dan kelola nilai mahasiswa untuk setiap mata kuliah</p>
        </div>
        <button onclick="openImportModal()" style="padding: 12px 24px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; font-weight: 700; text-decoration: none; transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.boxShadow='0 8px 20px rgba(59, 130, 246, 0.4)'" onmouseout="this.style.boxShadow='none'">
            <i class="fas fa-file-import"></i> Import Nilai
        </button>
    </div>

    <!-- Quick Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;" id="statsContainer" style="display: none;">
        <div style="background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Total Mahasiswa</div>
            <div style="font-size: 32px; font-weight: 800;" id="totalStudents">0</div>
        </div>
        <div style="background: linear-gradient(135deg, #10b981, #34d399); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Rata-rata Kelas</div>
            <div style="font-size: 32px; font-weight: 800;" id="classAverage">0</div>
        </div>
        <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Nilai Tertinggi</div>
            <div style="font-size: 32px; font-weight: 800;" id="highestGrade">0</div>
        </div>
        <div style="background: linear-gradient(135deg, #8b5cf6, #a78bfa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);">
            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Lulus (≥60)</div>
            <div style="font-size: 32px; font-weight: 800;" id="passCount">0</div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card" style="margin-bottom: 32px;">
        <div style="padding: 24px; border-bottom: 1px solid #e2e8f0;">
            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease; margin: 0 0 16px 0;">
                <i class="fas fa-filter"></i> Filter
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary, #64748b); transition: color 0.3s ease; margin-bottom: 8px;">Mata Kuliah <span style="color: #ef4444;">*</span></label>
                    <select id="filterCourse" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='#e2e8f0'" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary, #64748b); transition: color 0.3s ease; margin-bottom: 8px;">Cari Mahasiswa</label>
                    <div style="position: relative;">
                        <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none;"></i>
                        <input type="text" id="searchStudent" placeholder="Nama atau NIM..." style="width: 100%; padding: 10px 12px 10px 36px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.2s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='#e2e8f0'" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grades Table -->
    <div class="card" id="gradesContainer" style="display: none;">
        <div style="padding: 24px;">
            <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease; margin: 0 0 20px 0;">
                <i class="fas fa-list"></i> Daftar Nilai Mahasiswa
            </h3>

            <div style="overflow-x: auto;">
                <table style="width: 100%;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0; background: #f8fafc;">
                            <th style="text-align: left; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">No</th>
                            <th style="text-align: left; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">NIM</th>
                            <th style="text-align: left; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Nama</th>
                            <th style="text-align: center; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Tugas</th>
                            <th style="text-align: center; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">UTS</th>
                            <th style="text-align: center; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">UAS</th>
                            <th style="text-align: center; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Akhir</th>
                            <th style="text-align: center; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Grade</th>
                            <th style="text-align: center; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                            <th style="text-align: center; padding: 12px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="gradesBody">
                        <!-- Akan diisi dengan JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                <button id="saveGrades" style="padding: 10px 24px; background: linear-gradient(135deg, #10b981, #34d399); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; font-size: 14px;" onmouseover="this.style.boxShadow='0 8px 20px rgba(16, 185, 129, 0.4)'" onmouseout="this.style.boxShadow='0 2px 8px rgba(16, 185, 129, 0.2)'">
                    <i class="fas fa-save"></i> Simpan Nilai
                </button>
                <button id="resetGrades" style="padding: 10px 24px; background: var(--bg-secondary, #f3f4f6); color: var(--text-primary, #374151); border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.2s ease; font-size: 14px;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='var(--bg-secondary, #f3f4f6)'">
                    <i class="fas fa-redo"></i> Batal
                </button>
                <button onclick="exportGrades()" style="padding: 10px 24px; background: #dbeafe; color: #1e40af; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.2s ease; font-size: 14px; margin-left: auto;" onmouseover="this.style.background='#bfdbfe'" onmouseout="this.style.background='#dbeafe'">
                    <i class="fas fa-download"></i> Export Excel
                </button>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="emptyState" style="text-align: center; padding: 60px 20px;">
        <i class="fas fa-chart-bar" style="font-size: 64px; color: #cbd5e1; margin-bottom: 24px; display: block;"></i>
        <h3 style="font-size: 24px; font-weight: 700; color: var(--text-secondary, #64748b); transition: color 0.3s ease; margin-bottom: 12px;">Pilih Mata Kuliah</h3>
        <p style="font-size: 15px; color: #94a3b8;">Pilih mata kuliah untuk melihat dan mengelola daftar nilai mahasiswa</p>
    </div>

<!-- Import Modal -->
<div id="importModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; border-radius: 12px; max-width: 500px; width: 100%; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
        <!-- Modal Header -->
        <div style="padding: 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0f172a); transition: color 0.3s ease; margin: 0;">Import Nilai</h2>
            <button onclick="closeImportModal()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">✕</button>
        </div>

        <!-- Modal Body -->
        <div style="padding: 24px;">
            <p style="font-size: 13px; color: var(--text-secondary, #64748b); transition: color 0.3s ease; margin-bottom: 16px;">Upload file Excel (.xlsx) dengan format: NIM, Nama, Tugas, UTS, UAS</p>
            
            <div style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 20px; border: 2px dashed #cbd5e1; text-align: center;">
                <i class="fas fa-cloud-upload-alt" style="font-size: 32px; color: #3b82f6; margin-bottom: 12px; display: block;"></i>
                <input type="file" id="importFile" accept=".xlsx,.xls" style="display: none;">
                <button onclick="document.getElementById('importFile').click()" style="background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 700; cursor: pointer; margin-bottom: 8px;">
                    Pilih File
                </button>
                <div id="fileName" style="font-size: 12px; color: #94a3b8;">Belum ada file dipilih</div>
            </div>

            <a href="#" onclick="downloadTemplate(); return false;" style="display: block; padding: 10px 24px; background: var(--bg-secondary, #f3f4f6); color: var(--text-primary, #374151); border: none; border-radius: 8px; font-weight: 700; cursor: pointer; text-decoration: none; text-align: center; transition: all 0.2s ease;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='var(--bg-secondary, #f3f4f6)'">
                <i class="fas fa-download"></i> Download Template
            </a>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; display: flex; gap: 12px;">
            <button onclick="closeImportModal()" style="flex: 1; padding: 10px; background: var(--bg-secondary, #f3f4f6); color: var(--text-primary, #374151); border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='var(--bg-secondary, #f3f4f6)'">
                Batal
            </button>
            <button onclick="importGrades()" style="flex: 1; padding: 10px; background: linear-gradient(135deg, #10b981, #34d399); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 20px rgba(16, 185, 129, 0.4)'" onmouseout="this.style.boxShadow='none'">
                Import
            </button>
        </div>
    </div>
</div>

<style>
    .card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    input[type="number"].grade-input {
        width: 70px;
        text-align: center;
        padding: 8px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    input[type="number"].grade-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    tbody tr:hover {
        background: #f8fafc;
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
    }

    /* Page Header Dark Mode */
    html.dark-mode h1 {
        color: #f1f5f9 !important;
    }

    html.dark-mode > div > p {
        color: #cbd5e1 !important;
    }

    /* Button Dark Mode */
    html.dark-mode button[onclick="openImportModal()"] {
        background: linear-gradient(135deg, #3b82f6, #60a5fa) !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4) !important;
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

    /* Card Dark Mode */
    html.dark-mode .card {
        background: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
    }

    /* Card Headers & Labels Dark Mode */
    html.dark-mode .card h3,
    html.dark-mode .card label {
        color: #f1f5f9 !important;
    }

    /* Form Inputs Dark Mode */
    html.dark-mode #filterCourse,
    html.dark-mode #searchStudent,
    html.dark-mode input[type="text"] {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode #filterCourse:hover,
    html.dark-mode #searchStudent:hover,
    html.dark-mode input[type="text"]:hover {
        border-color: #475569 !important;
    }

    html.dark-mode #filterCourse:focus,
    html.dark-mode #searchStudent:focus,
    html.dark-mode input[type="text"]:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3) !important;
    }

    /* Grade Input Dark Mode */
    html.dark-mode input[type="number"].grade-input {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode input[type="number"].grade-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3) !important;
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

    html.dark-mode tbody tr:hover {
        background: rgba(30, 41, 59, 0.8) !important;
    }

    /* Button Dark Mode */
    html.dark-mode button {
        background: var(--btn-bg, transparent) !important;
        color: var(--btn-color, inherit) !important;
    }

    html.dark-mode #saveGrades {
        background: linear-gradient(135deg, #10b981, #34d399) !important;
        color: white !important;
    }

    html.dark-mode #resetGrades {
        background: #334155 !important;
        color: #f1f5f9 !important;
    }

    /* Export Button Dark Mode */
    html.dark-mode button[onclick="exportGrades()"] {
        background: rgba(59, 130, 246, 0.3) !important;
        color: #93c5fd !important;
    }

    /* Modal Dark Mode */
    html.dark-mode #importModal > div {
        background: #1e293b !important;
    }

    html.dark-mode #importModal h2 {
        color: #f1f5f9 !important;
    }

    html.dark-mode #importModal p {
        color: #cbd5e1 !important;
    }

    html.dark-mode #importModal input,
    html.dark-mode #importModal button {
        background: var(--btn-bg, #0f172a) !important;
        color: var(--btn-color, #f1f5f9) !important;
    }

    /* Badge Dark Mode */
    html.dark-mode span[style*="background: #d1fae5"] {
        background: rgba(16, 185, 129, 0.3) !important;
        color: #86efac !important;
    }

    html.dark-mode span[style*="background: #fee2e2"] {
        background: rgba(239, 68, 68, 0.3) !important;
        color: #fca5a5 !important;
    }

    /* Empty State Dark Mode */
    html.dark-mode #emptyState {
        color: #f1f5f9;
    }

    html.dark-mode #emptyState h3 {
        color: #cbd5e1 !important;
    }

    html.dark-mode #emptyState p {
        color: #94a3b8 !important;
    }

    html.dark-mode #emptyState i {
        color: #475569 !important;
    }
</style>

<script>
// Sample data for demo
const sampleGrades = {
    1: [
        { nim: '12345678', name: 'Muhammad Rizki', tugas: 85, uts: 78, uas: 82 },
        { nim: '87654321', name: 'Siti Nurhaliza', tugas: 90, uts: 88, uas: 92 },
        { nim: '11223344', name: 'Ahmad Hidayat', tugas: 75, uts: 72, uas: 78 },
        { nim: '44332211', name: 'Nur Aini', tugas: 95, uts: 91, uas: 94 },
    ]
};

// Calculate final grade
function calculateFinal(tugas, uts, uas) {
    if (!tugas || !uts || !uas) return 0;
    return ((parseFloat(tugas) * 0.3) + (parseFloat(uts) * 0.3) + (parseFloat(uas) * 0.4)).toFixed(2);
}

// Get grade letter
function getGrade(score) {
    score = parseFloat(score);
    if (score >= 85) return 'A';
    if (score >= 70) return 'B';
    if (score >= 60) return 'C';
    if (score >= 50) return 'D';
    return 'E';
}

// Get status badge
function getStatusBadge(score) {
    score = parseFloat(score);
    if (score >= 60) {
        return '<span style="background: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 700;">LULUS</span>';
    } else {
        return '<span style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 700;">TIDAK LULUS</span>';
    }
}

// Get grade color
function getGradeColor(grade) {
    switch(grade) {
        case 'A': return '#10b981';
        case 'B': return '#3b82f6';
        case 'C': return '#f59e0b';
        case 'D': return '#ef4444';
        default: return '#6b7280';
    }
}

// Calculate stats
function updateStats(grades) {
    const totalStudents = grades.length;
    let totalScore = 0;
    let highest = 0;
    let passCount = 0;

    grades.forEach(grade => {
        const final = calculateFinal(grade.tugas, grade.uts, grade.uas);
        totalScore += parseFloat(final);
        if (parseFloat(final) > highest) highest = parseFloat(final);
        if (parseFloat(final) >= 60) passCount++;
    });

    const average = totalStudents > 0 ? (totalScore / totalStudents).toFixed(2) : 0;

    document.getElementById('totalStudents').textContent = totalStudents;
    document.getElementById('classAverage').textContent = average;
    document.getElementById('highestGrade').textContent = highest.toFixed(2);
    document.getElementById('passCount').textContent = passCount;
}

// Filter courses and display grades
document.getElementById('filterCourse').addEventListener('change', function() {
    const courseId = this.value;
    const gradesContainer = document.getElementById('gradesContainer');
    const statsContainer = document.getElementById('statsContainer');
    const emptyState = document.getElementById('emptyState');
    const gradesBody = document.getElementById('gradesBody');

    if (!courseId) {
        gradesContainer.style.display = 'none';
        statsContainer.style.display = 'none';
        emptyState.style.display = 'block';
        return;
    }

    const grades = sampleGrades[courseId] || [];

    if (grades.length === 0) {
        gradesContainer.style.display = 'none';
        statsContainer.style.display = 'none';
        emptyState.innerHTML = '<i class="fas fa-inbox" style="font-size: 64px; color: #cbd5e1; margin-bottom: 24px; display: block;"></i><h3 style="font-size: 24px; font-weight: 700; color: #64748b; margin-bottom: 12px;">Belum ada mahasiswa</h3><p style="font-size: 15px; color: #94a3b8;">Tidak ada mahasiswa di mata kuliah ini</p>';
        emptyState.style.display = 'block';
        return;
    }

    updateStats(grades);

    gradesBody.innerHTML = grades.map((grade, index) => {
        const final = calculateFinal(grade.tugas, grade.uts, grade.uas);
        const gradeLettr = getGrade(final);
        const gradeColor = getGradeColor(gradeLettr);
        
        return `
            <tr>
                <td style="padding: 12px; text-align: left;">${index + 1}</td>
                <td style="padding: 12px; text-align: left; font-weight: 600; color: #0f172a;">${grade.nim}</td>
                <td style="padding: 12px; text-align: left; font-weight: 600; color: #0f172a;">${grade.name}</td>
                <td style="padding: 12px; text-align: center;">
                    <input type="number" class="grade-input" min="0" max="100" value="${grade.tugas}" onchange="updateRowGrade(this)">
                </td>
                <td style="padding: 12px; text-align: center;">
                    <input type="number" class="grade-input" min="0" max="100" value="${grade.uts}" onchange="updateRowGrade(this)">
                </td>
                <td style="padding: 12px; text-align: center;">
                    <input type="number" class="grade-input" min="0" max="100" value="${grade.uas}" onchange="updateRowGrade(this)">
                </td>
                <td style="padding: 12px; text-align: center; font-weight: 700; color: #0f172a;">${final}</td>
                <td style="padding: 12px; text-align: center;">
                    <span style="background: ${gradeColor}20; color: ${gradeColor}; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700;">${gradeLettr}</span>
                </td>
                <td style="padding: 12px; text-align: center;">
                    ${getStatusBadge(final)}
                </td>
                <td style="padding: 12px; text-align: center;">
                    <button onclick="this.closest('tr').remove()" style="padding: 6px 12px; background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');

    gradesContainer.style.display = 'block';
    statsContainer.style.display = 'grid';
    emptyState.style.display = 'none';
});

// Update row grade
function updateRowGrade(element) {
    const row = element.closest('tr');
    const inputs = row.querySelectorAll('.grade-input');
    const tugas = inputs[0].value;
    const uts = inputs[1].value;
    const uas = inputs[2].value;
    const final = calculateFinal(tugas, uts, uas);
    const gradeLettr = getGrade(final);
    const gradeColor = getGradeColor(gradeLettr);

    const cells = row.querySelectorAll('td');
    cells[6].textContent = final;
    cells[7].innerHTML = `<span style="background: ${gradeColor}20; color: ${gradeColor}; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700;">${gradeLettr}</span>`;
    cells[8].innerHTML = getStatusBadge(final);
}

// Search student
document.getElementById('searchStudent').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('#gradesBody tr').forEach(row => {
        const nim = row.cells[1].textContent.toLowerCase();
        const name = row.cells[2].textContent.toLowerCase();
        row.style.display = nim.includes(searchTerm) || name.includes(searchTerm) ? '' : 'none';
    });
});

// Save grades
document.getElementById('saveGrades')?.addEventListener('click', function() {
    alert('Nilai berhasil disimpan!');
});

// Reset grades
document.getElementById('resetGrades')?.addEventListener('click', function() {
    location.reload();
});

// Modal functions
function openImportModal() {
    document.getElementById('importModal').style.display = 'flex';
}

function closeImportModal() {
    document.getElementById('importModal').style.display = 'none';
}

document.getElementById('importFile')?.addEventListener('change', function() {
    const fileName = this.files[0]?.name || 'Belum ada file dipilih';
    document.getElementById('fileName').textContent = fileName;
});

function importGrades() {
    alert('Fitur import sedang dalam pengembangan');
}

function exportGrades() {
    alert('Fitur export sedang dalam pengembangan');
}

function downloadTemplate() {
    alert('Template sedang dalam pengembangan');
}
</script>
@endsection
