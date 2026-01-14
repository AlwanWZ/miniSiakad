@extends('layouts.app')

@section('title', 'Detail Pengumpulan Tugas')

@section('styles')
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; }
    html.dark-mode body { background: #0f172a !important; color: #e2e8f0 !important; }
    
    .container { max-width: 900px; margin: 0 auto; padding: 30px 24px; }
    .page-header { margin-bottom: 30px; }
    .page-title { font-size: 32px; font-weight: 700; color: #1e293b; margin-bottom: 10px; transition: color 0.3s ease; }
    html.dark-mode .page-title { color: #f1f5f9; }
    
    .breadcrumb { display: flex; gap: 8px; margin-bottom: 20px; font-size: 14px; }
    .breadcrumb a { color: #3b82f6; text-decoration: none; }
    .breadcrumb a:hover { text-decoration: underline; }
    .breadcrumb span { color: #64748b; }
    
    .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07); border-left: 4px solid #3b82f6; }
    html.dark-mode .card { background: #1e293b !important; border-color: #334155 !important; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important; }
    
    .section { margin-bottom: 30px; }
    .section h2 { font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid #e2e8f0; }
    html.dark-mode .section h2 { color: #f1f5f9; border-bottom-color: #334155; }
    
    .info-row { display: grid; grid-template-columns: 200px 1fr; gap: 16px; margin-bottom: 12px; }
    .info-label { font-weight: 600; color: #475569; }
    .info-value { color: #1e293b; }
    html.dark-mode .info-label { color: #94a3b8; }
    html.dark-mode .info-value { color: #cbd5e1; }
    
    .status-badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .status-submitted { background: #d1fae5; color: #065f46; }
    .status-graded { background: #dbeafe; color: #1e40af; }
    .status-late { background: #fee2e2; color: #991b1b; }
    
    .button-group { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
    .btn { padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; }
    .btn-primary { background: #3b82f6; color: white; }
    .btn-primary:hover { background: #2563eb; transform: translateY(-2px); }
    .btn-secondary { background: #e2e8f0; color: #1e293b; }
    .btn-secondary:hover { background: #cbd5e1; }
    .btn-danger { background: #ef4444; color: white; }
    .btn-danger:hover { background: #dc2626; }
    
    .file-preview { background: #f1f5f9; padding: 16px; border-radius: 8px; margin: 12px 0; }
    html.dark-mode .file-preview { background: #334155; }
    
    .file-icon { font-size: 48px; margin-bottom: 12px; }
    .file-name { font-weight: 600; color: #1e293b; margin-bottom: 8px; }
    html.dark-mode .file-name { color: #f1f5f9; }
    
    .file-actions { display: flex; gap: 12px; margin-top: 12px; }
    .file-actions a { padding: 8px 16px; background: #3b82f6; color: white; border-radius: 6px; text-decoration: none; font-size: 14px; }
    .file-actions a:hover { background: #2563eb; }
    
    .score-display { font-size: 48px; font-weight: 700; color: #10b981; text-align: center; margin: 20px 0; }
    html.dark-mode .score-display { color: #6ee7b7; }
    
    .feedback-box { background: #fef3c7; padding: 16px; border-radius: 8px; border-left: 4px solid #f59e0b; }
    html.dark-mode .feedback-box { background: #78350f; border-left-color: #f59e0b; }
    
    .feedback-text { color: #92400e; line-height: 1.6; }
    html.dark-mode .feedback-text { color: #fef3c7; }
    
    .empty-state { text-align: center; padding: 40px 20px; color: #64748b; }
    .empty-state i { font-size: 64px; color: #cbd5e1; margin-bottom: 16px; display: block; }
    
    .alert { padding: 16px; border-radius: 8px; margin-bottom: 20px; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
</style>
@endsection

@section('content')
<div class="container">
    @if(!$submission)
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> <strong>Error:</strong> Pengumpulan tugas tidak ditemukan.
        </div>
        <a href="{{ url('/tasks') }}" class="btn btn-secondary">← Kembali ke Tugas</a>
    @else
        <div class="page-header">
            <div class="breadcrumb">
                <a href="{{ url('/tasks') }}">Tugas Saya</a>
                <span>/</span>
                <span>Detail Pengumpulan</span>
            </div>
            <h1 class="page-title">
                <i class="fas fa-file-upload"></i> Detail Pengumpulan Tugas
            </h1>
        </div>

        <!-- Informasi Tugas -->
        <div class="card section">
            <h2><i class="fas fa-book"></i> Informasi Tugas</h2>
            <div class="info-row">
                <div class="info-label">Judul Tugas:</div>
                <div class="info-value">
                    <strong>{{ $submission->task->title ?? 'N/A' }}</strong>
                </div>
            </div>
            @if($submission->task)
            <div class="info-row">
                <div class="info-label">Mata Kuliah:</div>
                <div class="info-value">{{ $submission->task->course->name ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Dosen:</div>
                <div class="info-value">{{ $submission->task->dosen->name ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Deadline:</div>
                <div class="info-value">
                    {{ $submission->task->deadline->format('d M Y H:i') ?? 'N/A' }}
                </div>
            </div>
            @endif
        </div>

        <!-- Informasi Pengumpulan -->
        <div class="card section">
            <h2><i class="fas fa-clock"></i> Informasi Pengumpulan</h2>
            <div class="info-row">
                <div class="info-label">Tanggal Dikumpulkan:</div>
                <div class="info-value">
                    {{ $submission->submitted_at->format('d M Y H:i:s') }}
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    @if($submission->status === 'late')
                        <span class="status-badge status-late">⚠️ Terlambat</span>
                    @elseif($submission->status === 'graded')
                        <span class="status-badge status-graded">✅ Sudah Dinilai</span>
                    @else
                        <span class="status-badge status-submitted">📝 Dikumpulkan</span>
                    @endif
                </div>
            </div>
            @if($submission->submission_text)
                <div class="info-row">
                    <div class="info-label">Catatan:</div>
                    <div class="info-value" style="white-space: pre-wrap;">{{ $submission->submission_text }}</div>
                </div>
            @endif
        </div>

        <!-- File Submission -->
        @if($submission->file_name)
            <div class="card section">
                <h2><i class="fas fa-file"></i> File yang Dikumpulkan</h2>
                <div class="file-preview">
                    <div class="file-icon">
                        @if(str_ends_with($submission->file_name, '.pdf'))
                            📄
                        @elseif(str_ends_with($submission->file_name, ['.doc', '.docx']))
                            📋
                        @elseif(str_ends_with($submission->file_name, ['.xls', '.xlsx']))
                            📊
                        @elseif(str_ends_with($submission->file_name, ['.jpg', '.jpeg', '.png']))
                            🖼️
                        @elseif(str_ends_with($submission->file_name, ['.zip', '.rar']))
                            📦
                        @else
                            📎
                        @endif
                    </div>
                    <div class="file-name">{{ $submission->file_name }}</div>
                    <div class="file-actions">
                        <a href="{{ route('submission.download', $submission->id) }}" target="_blank">
                            <i class="fas fa-download"></i> Download File
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Penilaian -->
        @if($submission->score !== null)
            <div class="card section">
                <h2><i class="fas fa-star"></i> Penilaian</h2>
                <div style="text-align: center; padding: 20px;">
                    <div class="score-display">{{ number_format($submission->score, 0) }}/100</div>
                    <div style="font-size: 16px; color: #64748b; margin-bottom: 20px;">
                        @if($submission->score >= 80)
                            🎉 Luar Biasa!
                        @elseif($submission->score >= 70)
                            👍 Bagus!
                        @elseif($submission->score >= 60)
                            📚 Bisa Diperbaiki
                        @else
                            ⚠️ Perlu Revisi
                        @endif
                    </div>
                </div>

                @if($submission->feedback)
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 12px; margin-top: 20px;">Feedback Dosen:</h3>
                    <div class="feedback-box">
                        <div class="feedback-text" style="white-space: pre-wrap;">
                            {{ $submission->feedback }}
                        </div>
                    </div>
                @endif
            </div>
        @else
            <div class="card section">
                <h2><i class="fas fa-hourglass"></i> Penilaian</h2>
                <div class="empty-state">
                    <i class="fas fa-clock"></i>
                    <p>Tugas Anda belum dinilai oleh dosen.</p>
                    <p style="font-size: 13px; margin-top: 8px;">Mohon tunggu...</p>
                </div>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="button-group">
            <a href="{{ url('/tasks') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Tugas
            </a>
        </div>
    @endif
</div>
@endsection
