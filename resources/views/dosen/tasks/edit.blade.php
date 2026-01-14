@extends('layouts.dosen')

@section('title', 'Edit Tugas')

@section('content')
<!-- ========== PAGE WRAPPER ========== -->
<div class="page-wrapper">
    <div class="container-fluid">

        <!-- ========== PAGE HEADER ========== -->
        <div class="page-header mb-4">
            <div class="header-wrapper">
                <div class="header-left">
                    <a href="{{ route('dosen.tasks.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                    <span class="header-divider"></span>
                    <h1 class="page-title">Edit Tugas</h1>
                </div>
                <p class="page-subtitle">Perbarui informasi tugas untuk mahasiswa</p>
                <div class="page-status">
                    <i class="fas fa-edit"></i> Ubah Tugas
                </div>
            </div>
        </div>

        <!-- ========== MAIN CONTENT GRID ========== -->
        <div class="row g-3">
            
            <!-- ========== LEFT COLUMN: FORM ========== -->
            <div class="col-lg-9">
                <div class="form-container">
                    
                    <!-- Form Header -->
                    <div class="form-header">
                        <div class="form-header-icon">
                            <i class="fas fa-pen-fancy"></i>
                        </div>
                        <div>
                            <h3>Perbarui Detail Tugas</h3>
                            <p>Lengkapi semua informasi dengan detail yang akurat</p>
                        </div>
                    </div>

                    <!-- Form Body -->
                    <div class="form-body">
                        <form action="{{ route('dosen.tasks.update', $task) }}" method="POST" novalidate>
                            @csrf
                            @method('PUT')

                            <!-- ===== ROW 1: COURSE & TITLE ===== -->
                            <div class="form-row">
                                <div class="form-col-5">
                                    <label for="course_id" class="form-label">
                                        <i class="fas fa-book-open" style="color: #3b82f6;"></i>
                                        Mata Kuliah <span class="required">*</span>
                                    </label>
                                    <select class="form-select @error('course_id') is-invalid @enderror" 
                                            id="course_id" name="course_id" required>
                                        @foreach($courses as $course)
                                        <option value="{{ $course->id }}" @selected($task->course_id == $course->id)>
                                            {{ $course->code }} - {{ $course->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('course_id')
                                    <small class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-col-7">
                                    <label for="title" class="form-label">
                                        <i class="fas fa-heading" style="color: #10b981;"></i>
                                        Judul Tugas <span class="required">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $task->title) }}" 
                                           required placeholder="Judul yang jelas dan deskriptif">
                                    @error('title')
                                    <small class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- ===== ROW 2: DESCRIPTION ===== -->
                            <div class="form-row">
                                <div class="form-col-12">
                                    <label for="description" class="form-label">
                                        <i class="fas fa-file-alt" style="color: #f59e0b;"></i>
                                        Deskripsi Tugas <span class="required">*</span>
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4" required 
                                              placeholder="Jelaskan detail, instruksi, dan kriteria penilaian...">{{ old('description', $task->description) }}</textarea>
                                    @error('description')
                                    <small class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- ===== ROW 3: DEADLINE & STATUS ===== -->
                            <div class="form-row">
                                <div class="form-col-6">
                                    <label for="deadline" class="form-label">
                                        <i class="fas fa-calendar-alt" style="color: #8b5cf6;"></i>
                                        Batas Waktu <span class="required">*</span>
                                    </label>
                                    <input type="datetime-local" class="form-control @error('deadline') is-invalid @enderror" 
                                           id="deadline" name="deadline" 
                                           value="{{ old('deadline', $task->deadline->format('Y-m-d\TH:i')) }}" required>
                                    @error('deadline')
                                    <small class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-col-6">
                                    <label for="status" class="form-label">
                                        <i class="fas fa-toggle-on" style="color: #06b6d4;"></i>
                                        Status <span class="required">*</span>
                                    </label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" name="status" required>
                                        <option value="open" @selected(old('status', $task->status) == 'open')>✓ Dibuka untuk Mahasiswa</option>
                                        <option value="closed" @selected(old('status', $task->status) == 'closed')>✗ Ditutup</option>
                                    </select>
                                    @error('status')
                                    <small class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- ===== INFO CARD ===== -->
                            <div class="info-card">
                                <div class="info-icon">
                                    <i class="fas fa-history"></i>
                                </div>
                                <div class="info-content">
                                    <p class="info-title">Riwayat</p>
                                    <p class="info-text">
                                        <strong>📝 Dibuat:</strong> {{ $task->created_at->format('d M Y, H:i') }}<br>
                                        <strong>✏️ Diubah:</strong> {{ $task->updated_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>

                            <!-- ===== PREVIEW CARD ===== -->
                            <div class="preview-card">
                                <h6 class="preview-title">
                                    <i class="fas fa-eye"></i> Pratinjau
                                </h6>
                                <div id="preview" class="preview-content">
                                    <p class="loading-text"><i class="fas fa-spinner fa-spin"></i> Loading...</p>
                                </div>
                            </div>

                            <!-- ===== ACTION BUTTONS ===== -->
                            <div class="form-actions">
                                <button type="submit" class="btn btn-save">
                                    <i class="fas fa-check-circle"></i> Simpan
                                </button>
                                <a href="{{ route('dosen.tasks.index') }}" class="btn btn-cancel">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ========== RIGHT COLUMN: SIDEBAR ========== -->
            <div class="col-lg-3">
                <div class="sidebar-wrapper">
                    
                    <!-- ===== WARNING CARD ===== -->
                    <div class="sidebar-card sidebar-card-warning">
                        <div class="sidebar-card-bar"></div>
                        <div class="sidebar-card-content">
                            <h6 class="sidebar-card-title">
                                <i class="fas fa-exclamation-circle"></i> ⚠️ Perhatian
                            </h6>
                            <p class="sidebar-card-text">
                                Perubahan akan <strong>langsung terlihat</strong> ke mahasiswa yang sudah melihat tugas.
                            </p>
                        </div>
                    </div>

                    <!-- ===== TIPS CARD ===== -->
                    <div class="sidebar-card sidebar-card-tips">
                        <div class="sidebar-card-bar"></div>
                        <div class="sidebar-card-content">
                            <h6 class="sidebar-card-title">
                                <i class="fas fa-lightbulb"></i> 💡 Tips
                            </h6>
                            <ul class="sidebar-card-list">
                                <li><strong>Deadline:</strong> Jangan ubah terlalu dekat</li>
                                <li><strong>Notifikasi:</strong> Beri tahu perubahan penting</li>
                                <li><strong>Konsistensi:</strong> Ikuti silabus yang sudah dibuat</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

<style>
/* ===== COLOR VARIABLES ===== */
:root {
    --color-blue: #3b82f6;
    --color-blue-light: #60a5fa;
    --color-blue-dark: #1e40af;
    --color-green: #10b981;
    --color-green-light: #34d399;
    --color-orange: #f59e0b;
    --color-orange-light: #fbbf24;
    --color-purple: #8b5cf6;
    --color-purple-light: #a78bfa;
    --color-cyan: #06b6d4;
    --color-cyan-light: #22d3ee;
    --color-red: #ef4444;
    --color-gray-50: #f8fafc;
    --color-gray-100: #f1f5f9;
    --color-gray-200: #e2e8f0;
    --color-gray-300: #cbd5e1;
    --color-gray-600: #64748b;
    --color-gray-900: #0f172a;
    --color-gray-950: #020617;
    --color-white: #ffffff;

    --text-primary: var(--color-gray-900);
    --text-secondary: var(--color-gray-600);
    --bg-card: var(--color-white);
    --bg-page: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    --border-color: var(--color-gray-200);
    --bg-input: var(--color-gray-50);
    --shadow-sm: 0 2px 6px rgba(0, 0, 0, 0.04);
    --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 10px 40px rgba(0, 0, 0, 0.08);
    --shadow-xl: 0 15px 40px rgba(0, 0, 0, 0.12);
}

html.dark-mode {
    --text-primary: #f1f5f9;
    --text-secondary: #cbd5e1;
    --bg-card: #1e293b;
    --bg-page: #000000;
    --border-color: #334155;
    --bg-input: #0f172a;
    --shadow-sm: 0 2px 6px rgba(0, 0, 0, 0.3);
    --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.4);
    --shadow-lg: 0 10px 40px rgba(0, 0, 0, 0.5);
    --shadow-xl: 0 15px 40px rgba(0, 0, 0, 0.6);
}

/* ===== ANIMATIONS ===== */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* ===== PAGE WRAPPER ===== */
.page-wrapper {
    background: var(--bg-page);
    min-height: 100vh;
    padding: 1.5rem 1rem;
    transition: background-color 0.3s ease;
}

.page-header {
    animation: slideDown 0.5s ease-out;
    margin-bottom: 1.5rem;
}

.header-wrapper {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: var(--color-blue);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: linear-gradient(135deg, #2563eb, var(--color-blue));
    color: white !important;
}

.header-divider {
    background: linear-gradient(135deg, var(--color-blue), var(--color-blue-light));
    border-radius: 6px;
    width: 3px;
    height: 20px;
}

.page-title {
    color: var(--text-primary);
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
    letter-spacing: -0.5px;
}

.page-subtitle {
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin: 0;
}

.page-status {
    background: linear-gradient(135deg, #ecfdf5 0%, #dcfce7 100%);
    border: 1px solid #86efac;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
    color: #166534;
    font-weight: 500;
    white-space: nowrap;
    width: fit-content;
}

html.dark-mode .page-status {
    background: linear-gradient(135deg, #1e3a1f, #2d5a2d) !important;
    border-color: #4b7c4f !important;
    color: #86efac !important;
}

/* ===== FORM CONTAINER ===== */
.form-container {
    background: var(--bg-card);
    border-radius: 14px;
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    transition: all 0.3s ease;
    animation: slideUp 0.5s ease-out 0.1s both;
}

.form-container:hover {
    box-shadow: var(--shadow-xl);
}

/* ===== FORM HEADER ===== */
.form-header {
    background: linear-gradient(135deg, #f0f9ff 0%, #ecf7ff 100%);
    border-bottom: 2px solid #bfdbfe;
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.875rem;
    position: relative;
    overflow: hidden;
}

.form-header-icon {
    background: linear-gradient(135deg, var(--color-blue), var(--color-blue-light));
    border-radius: 10px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-white);
    font-size: 1.2rem;
    flex-shrink: 0;
}

.form-header h3 {
    color: var(--color-blue-dark);
    font-size: 1.05rem;
    font-weight: 700;
    margin: 0;
}

.form-header p {
    color: var(--color-blue-light);
    font-size: 0.8rem;
    margin: 0.2rem 0 0 0;
}

html.dark-mode .form-header {
    background: linear-gradient(135deg, #1e293b, #334155) !important;
    border-bottom-color: #475569 !important;
}

html.dark-mode .form-header h3 {
    color: #93c5fd !important;
}

html.dark-mode .form-header p {
    color: #60a5fa !important;
}

/* ===== FORM BODY ===== */
.form-body {
    padding: 1.75rem;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.form-col-5 {
    grid-column: span 5;
}

.form-col-6 {
    grid-column: span 6;
}

.form-col-7 {
    grid-column: span 7;
}

.form-col-12 {
    grid-column: span 12;
}

/* ===== FORM LABELS & INPUTS ===== */
.form-label {
    color: var(--text-primary);
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

.required {
    color: var(--color-red);
}

.form-control,
.form-select {
    width: 100%;
    border: 2px solid var(--border-color);
    background: var(--bg-input);
    color: var(--text-primary);
    padding: 0.6rem 0.875rem;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: var(--shadow-sm);
    font-family: inherit;
}

.form-select {
    cursor: pointer;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--color-blue) !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1), var(--shadow-md) !important;
    transform: translateY(-1px);
}

.form-control::placeholder {
    color: var(--color-gray-300);
    font-weight: 400;
}

.form-error {
    color: var(--color-red);
    display: block;
    margin-top: 0.3rem;
    font-size: 0.8rem;
}

.is-invalid {
    border-color: var(--color-red) !important;
}

.is-invalid:focus {
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
}

html.dark-mode .form-control,
html.dark-mode .form-select {
    background: var(--bg-input) !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

html.dark-mode .form-control:focus,
html.dark-mode .form-select:focus {
    background: #1e293b !important;
    border-color: var(--color-blue) !important;
}

html.dark-mode .form-error {
    color: #fca5a5 !important;
}

html.dark-mode .is-invalid {
    border-color: #fca5a5 !important;
}

/* ===== INFO CARD ===== */
.info-card {
    background: linear-gradient(135deg, #dbeafe 0%, #e0f2fe 100%);
    border: 2px solid #bfdbfe;
    border-radius: 10px;
    padding: 1rem;
    display: flex;
    gap: 1rem;
    align-items: flex-start;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateX(2px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.12);
}

.info-icon {
    background: linear-gradient(135deg, var(--color-blue), var(--color-blue-light));
    border-radius: 8px;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-white);
    flex-shrink: 0;
    font-size: 0.9rem;
}

.info-title {
    color: var(--color-blue-dark);
    font-weight: 600;
    margin: 0 0 0.25rem 0;
    font-size: 0.9rem;
}

.info-text {
    color: #0c4a6e;
    margin: 0;
    line-height: 1.4;
    font-size: 0.85rem;
}

html.dark-mode .info-card {
    background: linear-gradient(135deg, #1e293b, #334155) !important;
    border-color: #475569 !important;
}

html.dark-mode .info-title {
    color: #93c5fd !important;
}

html.dark-mode .info-text {
    color: #bfdbfe !important;
}

/* ===== PREVIEW CARD ===== */
.preview-card {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 2px solid var(--border-color);
    border-radius: 10px;
    padding: 1.25rem;
    box-shadow: var(--shadow-md);
    overflow: hidden;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.preview-card:hover {
    box-shadow: var(--shadow-lg);
}

.preview-title {
    color: var(--text-primary);
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0 0 0.75rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.preview-content {
    background: var(--color-white);
    border-radius: 8px;
    padding: 1rem;
    border-left: 4px solid var(--color-blue);
    box-shadow: var(--shadow-sm);
    font-size: 0.85rem;
    min-height: 100px;
    transition: all 0.3s ease;
}

.loading-text {
    color: var(--color-gray-300);
    text-align: center;
    margin: 0;
}

html.dark-mode .preview-card {
    background: linear-gradient(135deg, #1e293b, #334155) !important;
}

html.dark-mode .preview-content {
    background: var(--bg-input) !important;
    border-left-color: var(--color-blue) !important;
    color: var(--text-primary) !important;
}

/* ===== FORM ACTIONS ===== */
.form-actions {
    display: flex;
    gap: 0.75rem;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.btn {
    flex: 1;
    border: none;
    border-radius: 8px;
    padding: 0.8rem 1rem;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    cursor: pointer;
    font-family: inherit;
}

.btn-save {
    background: linear-gradient(135deg, var(--color-blue), var(--color-blue-light));
    color: var(--color-white);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    position: relative;
    overflow: hidden;
}

.btn-save::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-save:hover::before {
    width: 250px;
    height: 250px;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(59, 130, 246, 0.5);
}

.btn-cancel {
    background: var(--bg-input);
    color: var(--text-primary);
    border: 2px solid var(--border-color);
}

.btn-cancel:hover {
    background: var(--color-gray-100);
    transform: translateY(-2px);
}

html.dark-mode .btn-cancel {
    background: var(--border-color) !important;
    color: var(--text-primary) !important;
    border-color: #475569 !important;
}

html.dark-mode .btn-cancel:hover {
    background: #475569 !important;
}

/* ===== SIDEBAR ===== */
.sidebar-wrapper {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.sidebar-card {
    border-radius: 10px;
    overflow: hidden;
    transition: all 0.3s ease;
    animation: slideUp 0.5s ease-out;
}

.sidebar-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.12);
}

.sidebar-card-bar {
    height: 3px;
}

.sidebar-card-content {
    padding: 1rem;
}

.sidebar-card-title {
    font-weight: 700;
    font-size: 0.9rem;
    margin: 0 0 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

.sidebar-card-text {
    font-size: 0.8rem;
    margin: 0;
    line-height: 1.5;
}

.sidebar-card-list {
    font-size: 0.8rem;
    margin: 0;
    padding-left: 1.25rem;
    line-height: 1.6;
}

.sidebar-card-list li {
    margin-bottom: 0.5rem;
}

.sidebar-card-list li:last-child {
    margin-bottom: 0;
}

/* Warning Card */
.sidebar-card-warning {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    border: 2px solid #fca5a5;
    box-shadow: 0 8px 24px rgba(239, 68, 68, 0.12);
}

.sidebar-card-warning .sidebar-card-bar {
    background: linear-gradient(135deg, #ef4444, #f87171);
}

.sidebar-card-warning .sidebar-card-title {
    color: #b91c1c;
}

.sidebar-card-warning .sidebar-card-text {
    color: #7f1d1d;
}

/* Tips Card */
.sidebar-card-tips {
    background: linear-gradient(135deg, #fed7aa 0%, #fcdab7 100%);
    border: 2px solid #fdba74;
    box-shadow: 0 8px 24px rgba(251, 146, 60, 0.12);
}

.sidebar-card-tips .sidebar-card-bar {
    background: linear-gradient(135deg, var(--color-orange), var(--color-orange-light));
}

.sidebar-card-tips .sidebar-card-title {
    color: #92400e;
}

.sidebar-card-tips .sidebar-card-text,
.sidebar-card-tips .sidebar-card-list {
    color: #78350f;
}

html.dark-mode .sidebar-card-warning {
    background: linear-gradient(135deg, #3a1f1f, #5a2d2d) !important;
    border-color: #7c4f4f !important;
}

html.dark-mode .sidebar-card-warning .sidebar-card-title {
    color: #fca5a5 !important;
}

html.dark-mode .sidebar-card-warning .sidebar-card-text {
    color: #fecaca !important;
}

html.dark-mode .sidebar-card-tips {
    background: linear-gradient(135deg, #3a2a1f, #5a4a2d) !important;
    border-color: #7c6a4f !important;
}

html.dark-mode .sidebar-card-tips .sidebar-card-title {
    color: #fbbf24 !important;
}

html.dark-mode .sidebar-card-tips .sidebar-card-text,
html.dark-mode .sidebar-card-tips .sidebar-card-list {
    color: #fcd34d !important;
}

/* ===== UTILITIES ===== */
.fa-spinner {
    animation: spin 2s linear infinite;
}

*:focus {
    outline: none;
}

*:focus-visible {
    outline: 2px solid var(--color-blue);
    outline-offset: 2px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
    .form-actions {
        flex-direction: column;
    }

    .btn {
        width: 100%;
    }

    .form-col-5,
    .form-col-6,
    .form-col-7 {
        grid-column: span 12 !important;
    }
}

@media (max-width: 768px) {
    .page-wrapper {
        padding: 1rem 0.75rem;
    }

    .page-title {
        font-size: 1.5rem;
    }

    .form-body {
        padding: 1.25rem;
    }

    .preview-card {
        padding: 1rem;
    }

    .header-left {
        flex-wrap: wrap;
    }
}
</style>

<script>
// ===== FORM PREVIEW UPDATER ===== 
class FormPreviewUpdater {
    constructor() {
        this.titleInput = document.getElementById('title');
        this.courseSelect = document.getElementById('course_id');
        this.descriptionInput = document.getElementById('description');
        this.deadlineInput = document.getElementById('deadline');
        this.statusSelect = document.getElementById('status');
        this.previewContent = document.querySelector('.preview-content');
        
        this.init();
    }

    init() {
        this.attachEventListeners();
        this.updatePreview();
    }

    attachEventListeners() {
        this.titleInput.addEventListener('input', () => this.updatePreview());
        this.courseSelect.addEventListener('change', () => this.updatePreview());
        this.descriptionInput.addEventListener('input', () => this.updatePreview());
        this.deadlineInput.addEventListener('input', () => this.updatePreview());
        this.statusSelect.addEventListener('change', () => this.updatePreview());
    }

    getCourseName() {
        const selected = this.courseSelect.options[this.courseSelect.selectedIndex];
        return selected.text || 'Mata Kuliah';
    }

    getStatusBadge() {
        const isOpen = this.statusSelect.value === 'open';
        const bgColor = isOpen ? '#10b981' : '#ef4444';
        const statusText = isOpen ? '✓ Dibuka' : '✗ Ditutup';
        return `<span style="background: ${bgColor}; color: white; padding: 0.3rem 0.7rem; border-radius: 5px; font-size: 0.8rem; font-weight: 600;">${statusText}</span>`;
    }

    getDaysUntilDeadline() {
        if (!this.deadlineInput.value) return null;
        
        const deadline = new Date(this.deadlineInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        deadline.setHours(0, 0, 0, 0);
        
        const timeDiff = deadline - today;
        const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));
        return daysDiff;
    }

    getDeadlineStatusColor() {
        const days = this.getDaysUntilDeadline();
        if (days === null) return '#94a3b8';
        if (days < 0) return '#ef4444';
        if (days <= 3) return '#f59e0b';
        return '#10b981';
    }

    formatDeadlineDisplay() {
        if (!this.deadlineInput.value) return 'Belum ditentukan';
        
        const deadline = new Date(this.deadlineInput.value);
        const formatted = deadline.toLocaleString('id-ID', {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        const days = this.getDaysUntilDeadline();
        let daysText = '';
        
        if (days !== null) {
            if (days < 0) daysText = ` (${Math.abs(days)} hari lalu)`;
            else if (days === 0) daysText = ' (Hari ini)';
            else if (days === 1) daysText = ' (Besok)';
            else daysText = ` (${days} hari)`;
        }
        
        return `${formatted}${daysText}`;
    }

    updatePreview() {
        const title = this.titleInput.value || 'Judul Tugas';
        const course = this.getCourseName();
        const description = this.descriptionInput.value || 'Deskripsi tidak ada';
        const deadlineDisplay = this.formatDeadlineDisplay();
        const statusBadge = this.getStatusBadge();
        const deadlineColor = this.getDeadlineStatusColor();

        this.previewContent.innerHTML = `
            <div style="margin-bottom: 0.75rem;">
                <strong style="color: inherit; font-size: 1rem;">${title}</strong>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.5rem;">
                    ${statusBadge}
                    <span style="background: #3b82f6; color: white; padding: 0.3rem 0.7rem; border-radius: 5px; font-size: 0.8rem; font-weight: 600;">📚 ${course}</span>
                </div>
            </div>
            <p style="color: inherit; line-height: 1.5; margin: 0.75rem 0; font-size: 0.85rem;">${description.replace(/\n/g, '<br>')}</p>
            <div style="margin-top: 0.75rem; display: flex; align-items: center; gap: 0.4rem; font-size: 0.8rem;">
                <i class="fas fa-calendar-alt" style="color: ${deadlineColor};"></i>
                <strong>Deadline:</strong> <span style="color: ${deadlineColor};">${deadlineDisplay}</span>
            </div>
        `;
    }
}

// ===== INPUT FOCUS EFFECTS =====
class InputFocusEffect {
    constructor() {
        this.inputs = document.querySelectorAll('.form-control, .form-select');
        this.init();
    }

    init() {
        this.inputs.forEach(input => {
            input.addEventListener('focus', () => this.onFocus(input));
            input.addEventListener('blur', () => this.onBlur(input));
        });
    }

    onFocus(input) {
        input.style.boxShadow = '0 0 0 3px rgba(59, 130, 246, 0.1), 0 2px 8px rgba(59, 130, 246, 0.12)';
    }

    onBlur(input) {
        input.style.boxShadow = 'none';
    }
}

// ===== INITIALIZE ===== 
document.addEventListener('DOMContentLoaded', function() {
    new FormPreviewUpdater();
    new InputFocusEffect();
});
</script>
@endsection
