@extends('layouts.dosen')

@section('title', 'Hasil Pengumpulan - ' . $task->title)

@section('content')
<div style="padding: 24px;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 32px;">
        <div>
            <a href="{{ route('dosen.tasks.index') }}" style="color: #3b82f6; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 16px; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                <i class="fas fa-arrow-left"></i> Kembali ke Tugas
            </a>
            <h1 style="margin: 0 0 8px 0; font-size: 32px; font-weight: 800; color: #0f172a;">Hasil Pengumpulan</h1>
            <p style="margin: 0; font-size: 16px; color: #64748b;">{{ $task->title }}</p>
            <p style="margin: 8px 0 0 0; font-size: 13px; color: #94a3b8;">{{ $task->course->name }}</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px;">
        <div style="background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 20px rgba(59, 130, 246, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.3)'">
            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Total Pengumpul</div>
            <div style="font-size: 36px; font-weight: 800;">{{ $stats['total'] }}</div>
        </div>
        <div style="background: linear-gradient(135deg, #10b981, #34d399); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 20px rgba(16, 185, 129, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.3)'">
            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Sudah Dinilai</div>
            <div style="font-size: 36px; font-weight: 800;">{{ $stats['graded'] }}</div>
        </div>
        <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 20px rgba(245, 158, 11, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(245, 158, 11, 0.3)'">
            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Menunggu Nilai</div>
            <div style="font-size: 36px; font-weight: 800;">{{ $stats['pending'] }}</div>
        </div>
        <div style="background: linear-gradient(135deg, #8b5cf6, #a78bfa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 20px rgba(139, 92, 246, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(139, 92, 246, 0.3)'">
            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Rata-rata Nilai</div>
            <div style="font-size: 36px; font-weight: 800;">{{ $stats['average_score'] ? number_format($stats['average_score'], 1) : '-' }}</div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div style="background: white; padding: 20px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0;">
        <h3 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-filter" style="color: #3b82f6;"></i> Cari & Filter
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
            <input type="text" id="searchInput" placeholder="Cari nama atau NIM mahasiswa..." style="padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.15)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
            <select id="filterStatus" style="padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; cursor: pointer; transition: all 0.3s ease;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.15)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                <option value="">Semua Status</option>
                <option value="on-time">Tepat Waktu</option>
                <option value="late">Terlambat</option>
                <option value="graded">Sudah Dinilai</option>
            </select>
            <select id="sortBy" style="padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; cursor: pointer; transition: all 0.3s ease;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.15)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                <option value="newest">Terbaru</option>
                <option value="oldest">Tertua</option>
                <option value="name">Nama A-Z</option>
            </select>
        </div>
    </div>

    <!-- Submissions Table -->
    <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white;">
                        <th style="padding: 16px; text-align: left; font-weight: 700; border: 1px solid #dbeafe; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Nama Mahasiswa</th>
                        <th style="padding: 16px; text-align: left; font-weight: 700; border: 1px solid #dbeafe; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">NIM</th>
                        <th style="padding: 16px; text-align: center; font-weight: 700; border: 1px solid #dbeafe; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">File</th>
                        <th style="padding: 16px; text-align: center; font-weight: 700; border: 1px solid #dbeafe; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Tanggal Kirim</th>
                        <th style="padding: 16px; text-align: center; font-weight: 700; border: 1px solid #dbeafe; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                        <th style="padding: 16px; text-align: center; font-weight: 700; border: 1px solid #dbeafe; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Nilai</th>
                        <th style="padding: 16px; text-align: center; font-weight: 700; border: 1px solid #dbeafe; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="submissionsBody">
                    @forelse($submissions as $sub)
                        <tr data-name="{{ strtolower($sub->student->name) }}" data-nim="{{ $sub->student->nim ?? '' }}" data-status="{{ $sub->isLate() ? 'late' : 'on-time' }}" data-date="{{ $sub->submitted_at->timestamp }}" style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s ease;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 16px; border: 1px solid #e2e8f0; font-weight: 600; color: #0f172a;">{{ $sub->student->name }}</td>
                            <td style="padding: 16px; border: 1px solid #e2e8f0; color: #64748b; font-family: monospace; font-size: 13px;">{{ $sub->student->nim ?? '-' }}</td>
                            <td style="padding: 16px; border: 1px solid #e2e8f0; text-align: center;">
                                @if($sub->file_name)
                                    <a href="{{ route('submission.download', $sub) }}" class="btn-small" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 12px; background: #dbeafe; color: #1e40af; border: none; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='#bfdbfe'" onmouseout="this.style.background='#dbeafe'">
                                        <i class="fas fa-download"></i> {{ Str::limit($sub->file_name, 15) }}
                                    </a>
                                @else
                                    <span style="color: #94a3b8; font-style: italic;">Tidak ada file</span>
                                @endif
                            </td>
                            <td style="padding: 16px; border: 1px solid #e2e8f0; text-align: center; color: #64748b; font-size: 13px;">
                                {{ $sub->submitted_at->format('d M Y\nH:i') }}
                            </td>
                            <td style="padding: 16px; border: 1px solid #e2e8f0; text-align: center;">
                                @if($sub->isLate())
                                    <span style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">⚠️ Terlambat</span>
                                @else
                                    <span style="background: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">✓ Tepat Waktu</span>
                                @endif
                            </td>
                            <td style="padding: 16px; border: 1px solid #e2e8f0; text-align: center;">
                                @if($sub->score !== null)
                                    <div style="font-weight: 700; font-size: 18px; color: #3b82f6;">{{ $sub->score }}</div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 4px;">
                                        @if($sub->score >= 80)
                                            🎉 Luar Biasa
                                        @elseif($sub->score >= 70)
                                            👍 Bagus
                                        @elseif($sub->score >= 60)
                                            📚 Cukup
                                        @else
                                            ⚠️ Kurang
                                        @endif
                                    </div>
                                @else
                                    <button onclick="editGrade({{ $sub->id }})" class="btn-small" style="padding: 8px 16px; background: #fef3c7; color: #92400e; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='#fed7aa'" onmouseout="this.style.background='#fef3c7'">
                                        📝 Nilai
                                    </button>
                                @endif
                            </td>
                            <td style="padding: 16px; border: 1px solid #e2e8f0; text-align: center;">
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <button onclick="editGrade({{ $sub->id }})" class="btn-small" style="padding: 8px 12px; background: #dbeafe; color: #1e40af; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='#bfdbfe'" onmouseout="this.style.background='#dbeafe'" title="Edit nilai dan feedback">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deleteSubmission({{ $sub->id }})" class="btn-small" style="padding: 8px 12px; background: #fee2e2; color: #991b1b; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'" title="Hapus pengumpulan">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 60px 40px; text-align: center; color: #94a3b8;">
                                <i class="fas fa-inbox" style="font-size: 48px; color: #cbd5e1; margin-bottom: 16px; display: block;"></i>
                                <p style="font-size: 16px; margin: 0;">Belum ada pengumpulan untuk tugas ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Grade Modal -->
<div id="gradeModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 2000; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; border-radius: 12px; max-width: 500px; width: 100%; padding: 32px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
        <h2 style="margin: 0 0 24px 0; font-size: 24px; font-weight: 700; color: #0f172a;">Nilai dan Feedback</h2>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 14px; font-weight: 600; color: #0f172a; margin-bottom: 8px;">Nilai (0-100)</label>
            <input type="number" id="gradeInput" min="0" max="100" placeholder="Masukan nilai..." style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.15)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 14px; font-weight: 600; color: #0f172a; margin-bottom: 8px;">Feedback (Opsional)</label>
            <textarea id="feedbackInput" placeholder="Tuliskan feedback untuk mahasiswa..." style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; min-height: 120px; resize: vertical; font-family: inherit; transition: all 0.3s ease;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.15)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"></textarea>
        </div>

        <div style="display: flex; gap: 12px;">
            <button onclick="saveGrade()" class="btn-primary" style="flex: 1; padding: 12px 24px; background: #3b82f6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                💾 Simpan
            </button>
            <button onclick="closeGradeModal()" class="btn-secondary" style="flex: 1; padding: 12px 24px; background: #e2e8f0; color: #0f172a; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.background='#cbd5e1'" onmouseout="this.style.background='#e2e8f0'">
                ✕ Batal
            </button>
        </div>
    </div>
</div>

<style>
    html.dark-mode {
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --bg-card: #1e293b;
        --border-color: #334155;
    }

    html.dark-mode body {
        background: #0f172a;
    }

    html.dark-mode [style*="background: white"] {
        background: #1e293b !important;
        color: #f1f5f9;
    }

    html.dark-mode h1, html.dark-mode h2, html.dark-mode h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode p {
        color: #cbd5e1 !important;
    }

    html.dark-mode input, html.dark-mode textarea, html.dark-mode select {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode input::placeholder, html.dark-mode textarea::placeholder {
        color: #64748b !important;
    }

    html.dark-mode table {
        background: #1e293b !important;
    }

    html.dark-mode tbody tr {
        border-bottom-color: #334155 !important;
    }

    html.dark-mode tbody tr:hover {
        background: #334155 !important;
    }

    html.dark-mode td {
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }

    html.dark-mode #gradeModal > div {
        background: #1e293b !important;
    }
</style>

<script>
let currentSubmissionId = null;

function editGrade(submissionId) {
    currentSubmissionId = submissionId;
    
    // Fetch current data if exists
    fetch(`/api/submissions/${submissionId}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.submission) {
            document.getElementById('gradeInput').value = data.submission.score || '';
            document.getElementById('feedbackInput').value = data.submission.feedback || '';
        }
        document.getElementById('gradeModal').style.display = 'flex';
    })
    .catch(err => {
        console.error('Error:', err);
        document.getElementById('gradeModal').style.display = 'flex';
    });
}

function closeGradeModal() {
    document.getElementById('gradeModal').style.display = 'none';
    currentSubmissionId = null;
}

async function saveGrade() {
    const score = document.getElementById('gradeInput').value;
    const feedback = document.getElementById('feedbackInput').value;

    if (!score) {
        alert('Nilai harus diisi!');
        return;
    }

    try {
        const response = await fetch(`/api/submissions/${currentSubmissionId}/grade`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                score: parseInt(score),
                feedback: feedback
            })
        });

        if (response.ok) {
            alert('✓ Nilai berhasil disimpan!');
            location.reload();
        } else {
            const data = await response.json();
            alert('Error: ' + (data.message || 'Gagal menyimpan nilai'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error: ' + error.message);
    }
}

async function deleteSubmission(submissionId) {
    if (!confirm('Yakin ingin menghapus pengumpulan ini?')) return;

    try {
        const response = await fetch(`/api/submissions/${submissionId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        });

        if (response.ok) {
            alert('✓ Pengumpulan berhasil dihapus!');
            location.reload();
        } else {
            alert('Gagal menghapus pengumpulan');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error: ' + error.message);
    }
}

// Filter and Search
document.getElementById('searchInput').addEventListener('input', filterSubmissions);
document.getElementById('filterStatus').addEventListener('change', filterSubmissions);
document.getElementById('sortBy').addEventListener('change', sortSubmissions);

function filterSubmissions() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const status = document.getElementById('filterStatus').value;
    const rows = document.querySelectorAll('#submissionsBody tr');

    rows.forEach(row => {
        if (row.cells.length === 7) { // Actual data row
            const name = row.dataset.name;
            const nim = row.dataset.nim;
            const rowStatus = row.dataset.status;
            
            const matchSearch = name.includes(search) || nim.includes(search);
            const matchStatus = !status || rowStatus.includes(status) || (status === 'graded' && row.querySelector('[style*="font-weight: 700; font-size: 18px"]'));
            
            row.style.display = (matchSearch && matchStatus) ? '' : 'none';
        }
    });
}

function sortSubmissions() {
    const sortBy = document.getElementById('sortBy').value;
    const tbody = document.getElementById('submissionsBody');
    const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => r.cells.length === 7);

    rows.sort((a, b) => {
        switch(sortBy) {
            case 'name':
                return a.dataset.name.localeCompare(b.dataset.name);
            case 'oldest':
                return parseInt(a.dataset.date) - parseInt(b.dataset.date);
            case 'newest':
            default:
                return parseInt(b.dataset.date) - parseInt(a.dataset.date);
        }
    });

    rows.forEach(row => tbody.appendChild(row));
}

// Close modal when clicking outside
document.getElementById('gradeModal').addEventListener('click', function(e) {
    if (e.target === this) closeGradeModal();
});
</script>
@endsection
