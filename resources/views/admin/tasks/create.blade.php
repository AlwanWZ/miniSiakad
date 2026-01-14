@extends('layouts.admin')

@section('title', 'Buat Tugas Baru')

@section('content')
    <div class="admin-topbar">
        <h1><i class="fas fa-tasks"></i> Buat Tugas Baru</h1>
        <div class="admin-topbar-actions">
            <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary">
                <i class="fas fa-list"></i> Daftar Tugas
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div style="background: #fee2e2; border-left: 4px solid #dc2626; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <div style="color: #991b1b; font-weight: 600; margin-bottom: 8px;">
                <i class="fas fa-exclamation-circle"></i> Terjadi Kesalahan
            </div>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li style="color: #991b1b;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: white; border-radius: 16px; padding: 40px; box-shadow: 0 4px 16px rgba(0,0,0,0.1); max-width: 900px; margin: 20px auto;">
        <form method="POST" action="{{ route('admin.tasks.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Judul Tugas -->
            <div class="mb-4">
                <label for="title" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                    <i class="fas fa-heading"></i> Judul Tugas
                </label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                    placeholder="Masukkan judul tugas" value="{{ old('title') }}" required 
                    style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                @error('title')
                    <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
                <label for="description" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                    <i class="fas fa-align-left"></i> Deskripsi Tugas
                </label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                    rows="6" placeholder="Jelaskan tugas yang harus dikerjakan mahasiswa" required 
                    style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0; resize: vertical;">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tanggal Deadline & File -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="due_date" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-calendar"></i> Tanggal Deadline
                    </label>
                    <input type="datetime-local" name="due_date" id="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                        value="{{ old('due_date') }}" required 
                        style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    @error('due_date')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label for="file" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-file-upload"></i> Upload File (Opsional)
                    </label>
                    <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" 
                        style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    <small style="color: #6b7280; display: block; margin-top: 6px;">Maks 10MB (PDF, DOC, IMG)</small>
                    @error('file')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Checkbox -->
            <div class="mb-4">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <input type="checkbox" name="send_notification" id="send_notification" value="1" class="form-check-input" checked style="width: 20px; height: 20px; cursor: pointer;">
                    <label for="send_notification" style="color: #1e293b; font-size: 14px; margin: 0; cursor: pointer;">
                        <i class="fas fa-bell"></i> Kirim notifikasi ke semua mahasiswa
                    </label>
                </div>
            </div>

            <!-- Buttons -->
            <div style="display: flex; gap: 16px; padding-top: 24px; margin-top: 16px; border-top: 2px solid #e2e8f0;">
                <button type="submit" class="btn btn-primary" style="flex: 1; font-size: 15px; padding: 14px 24px; font-weight: 600; border-radius: 8px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none; color: white; cursor: pointer; transition: all 0.3s ease;">
                    <i class="fas fa-save"></i> Simpan Tugas
                </button>
                <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary" style="flex: 1; text-decoration: none; font-size: 15px; padding: 14px 24px; font-weight: 600; border-radius: 8px; background: #6b7280; border: none; color: white; cursor: pointer; transition: all 0.3s ease;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <style>
        .form-control, .form-select, .form-check-input {
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #ef4444 !important;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        html.dark-mode .form-control,
        html.dark-mode .form-select {
            background: #1e293b;
            border-color: #475569 !important;
            color: #f1f5f9;
        }

        html.dark-mode .form-control::placeholder {
            color: #94a3b8;
        }

        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        html.dark-mode .form-label {
            color: #cbd5e1 !important;
        }
    </style>
@endsection
