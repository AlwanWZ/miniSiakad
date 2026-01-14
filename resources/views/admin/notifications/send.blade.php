@extends('layouts.admin')

@section('title', 'Kirim Notifikasi')

@section('content')
    <div class="admin-topbar">
        <h1><i class="fas fa-bell"></i> Kirim Notifikasi</h1>
        <div class="admin-topbar-actions">
            <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary">
                <i class="fas fa-list"></i> Daftar Notifikasi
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
        <form method="POST" action="{{ route('admin.notifications.store') }}">
            @csrf

            <!-- Row 1: Pengguna & Tipe -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="user_id" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-user"></i> Pilih Pengguna
                    </label>
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                        <option value="">-- Pilih Pengguna --</option>
                        <option value="">-- Semua Mahasiswa --</option>
                        @if(isset($users))
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->nim }})
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label for="type" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-tag"></i> Tipe Notifikasi
                    </label>
                    <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="task" {{ old('type') == 'task' ? 'selected' : '' }}>Tugas Baru</option>
                        <option value="message_dosen" {{ old('type') == 'message_dosen' ? 'selected' : '' }}>Pesan Dosen</option>
                        <option value="message_akademik" {{ old('type') == 'message_akademik' ? 'selected' : '' }}>Pesan Akademik</option>
                        <option value="schedule" {{ old('type') == 'schedule' ? 'selected' : '' }}>Jadwal</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Judul -->
            <div class="mb-4">
                <label for="title" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                    <i class="fas fa-heading"></i> Judul Notifikasi
                </label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                    placeholder="Masukkan judul notifikasi" value="{{ old('title') }}" required 
                    style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                @error('title')
                    <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Isi Notifikasi -->
            <div class="mb-4">
                <label for="body" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                    <i class="fas fa-envelope-open"></i> Isi Notifikasi
                </label>
                <textarea name="body" id="body" class="form-control @error('body') is-invalid @enderror" 
                    rows="6" placeholder="Masukkan isi notifikasi" required 
                    style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0; resize: vertical;">{{ old('body') }}</textarea>
                @error('body')
                    <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Buttons -->
            <div style="display: flex; gap: 16px; padding-top: 24px; margin-top: 16px; border-top: 2px solid #e2e8f0;">
                <button type="submit" class="btn btn-primary" style="flex: 1; font-size: 15px; padding: 14px 24px; font-weight: 600; border-radius: 8px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none; color: white; cursor: pointer; transition: all 0.3s ease;">
                    <i class="fas fa-paper-plane"></i> Kirim Notifikasi
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="flex: 1; text-decoration: none; font-size: 15px; padding: 14px 24px; font-weight: 600; border-radius: 8px; background: #6b7280; border: none; color: white; cursor: pointer; transition: all 0.3s ease;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <style>
        .form-control, .form-select {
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

        html.dark-mode .form-control::placeholder,
        html.dark-mode .form-select::placeholder {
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
