@extends('layouts.dosen')

@section('title', 'Buat Tugas Baru')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="page-header mb-4" style="margin-bottom: 32px;">
        <h1 style="color: #0f172a; margin-bottom: 8px; transition: color 0.3s ease;">Buat Tugas Baru</h1>
        <p style="color: #64748b; font-size: 15px; margin: 0; transition: color 0.3s ease;">Berikan tugas kepada mahasiswa Anda dengan informasi yang jelas dan deadline yang tepat</p>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(59, 130, 246, 0.03)); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.2); transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #3b82f6, #60a5fa); padding: 24px; color: white; border-bottom: 2px solid rgba(59, 130, 246, 0.3);">
                    <h5 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-plus-circle"></i>Detail Tugas
                    </h5>
                </div>
                <div style="padding: 32px;">
                    <form action="{{ route('dosen.tasks.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Mata Kuliah Selection -->
                        <div style="margin-bottom: 28px;">
                            <label for="course_id" style="display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; transition: color 0.3s ease;">
                                <i class="fas fa-book" style="color: #3b82f6; margin-right: 8px;"></i>Mata Kuliah
                            </label>
                            <select class="form-select @error('course_id') is-invalid @enderror" id="course_id" name="course_id" style="width: 100%; padding: 12px 14px; border: 2px solid #dbeafe; border-radius: 8px; font-size: 14px; background: #f0f9ff; color: #0f172a; transition: all 0.2s ease; font-weight: 500;" required onmouseover="this.style.borderColor='#60a5fa'; this.style.background='#eff6ff'" onmouseout="this.style.borderColor='#dbeafe'; this.style.background='#f0f9ff'" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.15)'; this.style.background='#eff6ff'" onblur="this.style.borderColor='#dbeafe'; this.style.boxShadow='none'; this.style.background='#f0f9ff'">
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach($courses as $course)
                                <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                    {{ $course->code }} - {{ $course->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('course_id')
                            <div style="color: #ef4444; font-size: 13px; margin-top: 6px; font-weight: 500;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Judul Tugas -->
                        <div style="margin-bottom: 28px;">
                            <label for="title" style="display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; transition: color 0.3s ease;">
                                <i class="fas fa-heading" style="color: #10b981; margin-right: 8px;"></i>Judul Tugas
                            </label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" placeholder="Masukkan judul tugas yang jelas..." value="{{ old('title') }}" style="width: 100%; padding: 12px 14px; border: 2px solid #d1fae5; border-radius: 8px; font-size: 14px; background: #f0fdf4; color: #0f172a; transition: all 0.2s ease; font-weight: 500;" required onmouseover="this.style.borderColor='#6ee7b7'; this.style.background='#ecfdf5'" onmouseout="this.style.borderColor='#d1fae5'; this.style.background='#f0fdf4'" onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 3px rgba(16, 185, 129, 0.15)'; this.style.background='#ecfdf5'" onblur="this.style.borderColor='#d1fae5'; this.style.boxShadow='none'; this.style.background='#f0fdf4'">
                            @error('title')
                            <div style="color: #ef4444; font-size: 13px; margin-top: 6px; font-weight: 500;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div style="margin-bottom: 28px;">
                            <label for="description" style="display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; transition: color 0.3s ease;">
                                <i class="fas fa-align-left" style="color: #f59e0b; margin-right: 8px;"></i>Deskripsi Tugas
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="6" placeholder="Deskripsikan tugas secara detail dan jelas..." style="width: 100%; padding: 12px 14px; border: 2px solid #fed7aa; border-radius: 8px; font-size: 14px; background: #fffbeb; color: #0f172a; transition: all 0.2s ease; font-weight: 500; resize: vertical;" required onmouseover="this.style.borderColor='#fcd34d'; this.style.background='#fef3c7'" onmouseout="this.style.borderColor='#fed7aa'; this.style.background='#fffbeb'" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.15)'; this.style.background='#fef3c7'" onblur="this.style.borderColor='#fed7aa'; this.style.boxShadow='none'; this.style.background='#fffbeb'">{{ old('description') }}</textarea>
                            @error('description')
                            <div style="color: #ef4444; font-size: 13px; margin-top: 6px; font-weight: 500;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Deadline -->
                        <div style="margin-bottom: 28px;">
                            <label for="deadline" style="display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; transition: color 0.3s ease;">
                                <i class="fas fa-calendar-check" style="color: #8b5cf6; margin-right: 8px;"></i>Batas Waktu Pengumpulan
                            </label>
                            <input type="datetime-local" class="form-control @error('deadline') is-invalid @enderror" id="deadline" name="deadline" value="{{ old('deadline', now()->addDays(7)->format('Y-m-d\TH:i')) }}" style="width: 100%; padding: 12px 14px; border: 2px solid #e9d5ff; border-radius: 8px; font-size: 14px; background: #faf5ff; color: #0f172a; transition: all 0.2s ease; font-weight: 500;" required onmouseover="this.style.borderColor='#d8b4fe'; this.style.background='#faf5ff'" onmouseout="this.style.borderColor='#e9d5ff'; this.style.background='#faf5ff'" onfocus="this.style.borderColor='#8b5cf6'; this.style.boxShadow='0 0 0 3px rgba(139, 92, 246, 0.15)'; this.style.background='#faf5ff'" onblur="this.style.borderColor='#e9d5ff'; this.style.boxShadow='none'; this.style.background='#faf5ff'">
                            @error('deadline')
                            <div style="color: #ef4444; font-size: 13px; margin-top: 6px; font-weight: 500;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div style="margin-bottom: 28px;">
                            <label for="status" style="display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; transition: color 0.3s ease;">
                                <i class="fas fa-toggle-on" style="color: #06b6d4; margin-right: 8px;"></i>Status Tugas
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" style="width: 100%; padding: 12px 14px; border: 2px solid #cffafe; border-radius: 8px; font-size: 14px; background: #f0f9fa; color: #0f172a; transition: all 0.2s ease; font-weight: 500;" required onmouseover="this.style.borderColor='#a5f3fc'; this.style.background='#ecf9fb'" onmouseout="this.style.borderColor='#cffafe'; this.style.background='#f0f9fa'" onfocus="this.style.borderColor='#06b6d4'; this.style.boxShadow='0 0 0 3px rgba(6, 182, 212, 0.15)'; this.style.background='#ecf9fb'" onblur="this.style.borderColor='#cffafe'; this.style.boxShadow='none'; this.style.background='#f0f9fa'">
                                <option value="open" @selected(old('status', 'open') == 'open')>✓ Dibuka untuk Mahasiswa</option>
                                <option value="closed" @selected(old('status') == 'closed')>✗ Ditutup</option>
                            </select>
                            @error('status')
                            <div style="color: #ef4444; font-size: 13px; margin-top: 6px; font-weight: 500;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Preview -->
                        <div style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(34, 197, 94, 0.05)); padding: 20px; border-radius: 10px; margin-bottom: 28px; border: 1px solid rgba(59, 130, 246, 0.15);" id="preview">
                            <h6 style="font-weight: 700; margin-bottom: 16px; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-eye" style="color: #3b82f6;"></i>Pratinjau Tugas
                            </h6>
                            <div class="preview-content" style="font-size: 14px; line-height: 1.6; color: #64748b;">
                                <p style="color: #94a3b8;">Pratinjau akan ditampilkan di sini...</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: flex; gap: 12px;">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1" style="flex: 1; padding: 14px 24px; font-size: 15px; display: flex; align-items: center; justify-content: center; gap: 8px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 16px rgba(59, 130, 246, 0.5)'; this.style.transform='translateY(-2px)'; this.style.background='linear-gradient(135deg, #60a5fa, #3b82f6)'" onmouseout="this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.3)'; this.style.transform='translateY(0)'; this.style.background='linear-gradient(135deg, #3b82f6, #60a5fa)'">
                                <i class="fas fa-save"></i>Buat Tugas
                            </button>
                            <a href="{{ route('dosen.tasks.index') }}" class="btn btn-outline-secondary btn-lg" style="padding: 14px 24px; font-size: 15px; display: flex; align-items: center; justify-content: center; gap: 8px; background: white; color: #64748b; border: 2px solid #e2e8f0; border-radius: 8px; text-decoration: none; cursor: pointer; font-weight: 700; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#cbd5e1'; this.style.background='#f8fafc'" onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='white'">
                                <i class="fas fa-arrow-left"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="col-lg-4">
            <div class="card" style="background: linear-gradient(135deg, #fef3c7, #fef08a); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.3); margin-bottom: 20px; transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); padding: 16px; color: white; border-bottom: 1px solid rgba(245, 158, 11, 0.2);">
                    <h6 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-lightbulb"></i>Tips Membuat Tugas
                    </h6>
                </div>
                <div style="padding: 16px;">
                    <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #92400e;">
                        <li style="margin-bottom: 10px;">Buat judul yang jelas dan deskriptif</li>
                        <li style="margin-bottom: 10px;">Jelaskan detail dan tujuan tugas</li>
                        <li style="margin-bottom: 10px;">Tetapkan deadline yang realistis</li>
                        <li style="margin-bottom: 10px;">Berikan waktu cukup untuk pengerjaan</li>
                        <li>Nyatakan kriteria penilaian jika ada</li>
                    </ul>
                </div>
            </div>

            <div class="card" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.3); transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #3b82f6, #60a5fa); padding: 16px; color: white; border-bottom: 1px solid rgba(59, 130, 246, 0.2);">
                    <h6 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-info-circle"></i>Informasi Penting
                    </h6>
                </div>
                <div style="padding: 16px;">
                    <p style="margin: 0; font-size: 13px; color: #1e40af; line-height: 1.6;">
                        Tugas yang dibuat akan langsung terlihat oleh mahasiswa di mata kuliah yang dipilih. Pastikan semua informasi sudah benar sebelum membuat tugas.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-label {
        margin-bottom: 0.5rem;
        color: #333;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .preview-content {
        font-size: 0.95rem;
        line-height: 1.6;
    }

    /* ===== DARK MODE SUPPORT ===== */
    html.dark-mode {
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --bg-card: #1e293b;
        --border-color: #334155;
        --bg-input: #0f172a;
    }

    html.dark-mode .page-header h1 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .page-header p {
        color: #cbd5e1 !important;
    }

    html.dark-mode .card {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.9)) !important;
        border-color: #334155 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5) !important;
    }

    html.dark-mode label {
        color: #f1f5f9 !important;
    }

    html.dark-mode .form-control,
    html.dark-mode .form-select {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode .form-control::placeholder,
    html.dark-mode .form-select::placeholder {
        color: #94a3b8;
    }

    html.dark-mode .form-control:focus,
    html.dark-mode .form-select:focus {
        background: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3) !important;
    }

    html.dark-mode .invalid-feedback {
        color: #fca5a5 !important;
    }

    html.dark-mode #preview {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(34, 197, 94, 0.1)) !important;
        border-color: rgba(59, 130, 246, 0.3) !important;
    }

    html.dark-mode #preview h6 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .preview-content {
        color: #cbd5e1 !important;
    }

    html.dark-mode .btn-outline-secondary {
        color: #cbd5e1 !important;
        border-color: #475569 !important;
        background: transparent !important;
    }

    html.dark-mode .btn-outline-secondary:hover {
        background: #1e293b !important;
        border-color: #64748b !important;
        color: #f1f5f9 !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const descriptionInput = document.getElementById('description');
    const deadlineInput = document.getElementById('deadline');
    const statusSelect = document.getElementById('status');
    const previewContent = document.querySelector('.preview-content');

    function updatePreview() {
        const title = titleInput.value || 'Judul Tugas';
        const description = descriptionInput.value || 'Deskripsi tidak ada';
        const deadline = deadlineInput.value ? new Date(deadlineInput.value).toLocaleString('id-ID') : 'Belum ditentukan';
        const status = statusSelect.value === 'open' ? '✓ Dibuka' : '✗ Ditutup';
        const statusColor = statusSelect.value === 'open' ? '#10b981' : '#ef4444';

        previewContent.innerHTML = `
            <div style="margin-bottom: 12px;">
                <strong style="font-size: 15px; color: #0f172a;">${title}</strong>
                <span style="background: ${statusColor}; color: white; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 700; display: inline-block; margin-left: 8px;">${status}</span>
            </div>
            <p style="margin-bottom: 12px; color: #475569; font-size: 13px; line-height: 1.5;">${description}</p>
            <p style="margin: 0; color: #94a3b8; font-size: 12px;">
                <i class="fas fa-calendar-alt" style="margin-right: 6px;"></i>Deadline: ${deadline}
            </p>
        `;
    }

    titleInput.addEventListener('input', updatePreview);
    descriptionInput.addEventListener('input', updatePreview);
    deadlineInput.addEventListener('input', updatePreview);
    statusSelect.addEventListener('change', updatePreview);

    updatePreview();
});
</script>
@endsection
