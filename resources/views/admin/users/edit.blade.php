@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    <div class="admin-topbar">
        <h1>Edit User</h1>
        <div class="admin-topbar-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Container -->
    <div style="background: white; border-radius: 16px; padding: 40px; box-shadow: 0 4px 16px rgba(0,0,0,0.1); max-width: 900px; margin: 20px auto;">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Row 1: Nama & Email -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="name" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-user" style="color: #3b82f6; margin-right: 8px;"></i> Nama Lengkap
                    </label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                        id="name" name="name" placeholder="Masukkan nama lengkap" 
                        value="{{ old('name', $user->name) }}" required style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    @error('name')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-4">
                    <label for="email" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-envelope" style="color: #3b82f6; margin-right: 8px;"></i> Email
                    </label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                        id="email" name="email" placeholder="example@email.com" 
                        value="{{ old('email', $user->email) }}" required style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    @error('email')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Row 2: NIM & Role -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="nim" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-id-card" style="color: #3b82f6; margin-right: 8px;"></i> NIM / NIDN / NIP
                    </label>
                    <input type="text" class="form-control @error('nim') is-invalid @enderror" 
                        id="nim" name="nim" placeholder="Masukkan nomor identitas (harus unik)"
                        value="{{ old('nim', $user->nim) }}" required style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    @error('nim')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-4">
                    <label for="role" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-shield-alt" style="color: #3b82f6; margin-right: 8px;"></i> Role / Jabatan
                    </label>
                    <select class="form-select @error('role') is-invalid @enderror" 
                        id="role" name="role" required style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                        <option value="">-- Pilih Role --</option>
                        <option value="mahasiswa" {{ old('role', $user->role) === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="dosen" {{ old('role', $user->role) === 'dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Row 3: Password & Konfirmasi -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="password" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-lock" style="color: #3b82f6; margin-right: 8px;"></i> Password
                    </label>
                    <div style="position: relative;">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                            id="password" name="password" placeholder="Kosongkan jika tidak diubah" style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0; padding-right: 45px;">
                        <button type="button" class="btn-toggle-password" onclick="togglePassword('password')" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #64748b; cursor: pointer; font-size: 18px;">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-4">
                    <label for="password_confirmation" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-lock" style="color: #3b82f6; margin-right: 8px;"></i> Konfirmasi Password
                    </label>
                    <div style="position: relative;">
                        <input type="password" class="form-control" 
                            id="password_confirmation" name="password_confirmation" 
                            placeholder="Ulangi password" style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0; padding-right: 45px;">
                        <button type="button" class="btn-toggle-password" onclick="togglePassword('password_confirmation')" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #64748b; cursor: pointer; font-size: 18px;">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Button Actions -->
            <div style="display: flex; gap: 16px; padding-top: 24px; margin-top: 16px; margin-bottom: 16px; border-top: 2px solid #e2e8f0;">
                <button type="submit" class="btn btn-primary" style="flex: 1; font-size: 15px; padding: 14px 24px; font-weight: 600; border-radius: 8px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none; transition: all 0.3s ease;">
                    <i class="fas fa-check"></i> Perbarui User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="flex: 1; text-decoration: none; font-size: 15px; padding: 14px 24px; font-weight: 600; border-radius: 8px; background: #6b7280; transition: all 0.3s ease;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>

        <!-- Delete Button -->
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="margin-top: 0;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin ingin menghapus user ini?')" style="font-size: 15px; padding: 12px 24px; font-weight: 600; border-radius: 8px; transition: all 0.3s ease;">
                <i class="fas fa-trash"></i> Hapus User
            </button>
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

        .invalid-feedback {
            color: #ef4444;
            font-size: 13px;
            margin-top: 6px;
        }

        .btn-toggle-password:hover {
            color: #3b82f6;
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
            background: #1e293b;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
            color: #f1f5f9;
        }

        html.dark-mode .form-label {
            color: #cbd5e1 !important;
        }

        html.dark-mode .btn-toggle-password {
            color: #94a3b8 !important;
        }

        html.dark-mode .btn-toggle-password:hover {
            color: #3b82f6 !important;
        }
    </style>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const button = event.target.closest('.btn-toggle-password');
            const icon = button.querySelector('i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
@endsection
