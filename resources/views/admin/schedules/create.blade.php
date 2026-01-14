@extends('layouts.admin')

@section('title', 'Buat Jadwal Kelas')

@section('content')
    <div class="admin-topbar">
        <h1><i class="fas fa-calendar-alt"></i> Buat Jadwal Kelas</h1>
        <div class="admin-topbar-actions">
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                <i class="fas fa-list"></i> Daftar Jadwal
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
        <form method="POST" action="{{ route('admin.schedules.store') }}">
            @csrf

            <!-- Row 1: Nama & Kode Kursus -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="course_name" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-book"></i> Nama Mata Kuliah
                    </label>
                    <input type="text" name="course_name" id="course_name" class="form-control @error('course_name') is-invalid @enderror" 
                        placeholder="Contoh: Algoritma dan Struktur Data" value="{{ old('course_name') }}" required 
                        style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    @error('course_name')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label for="course_code" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-qrcode"></i> Kode Kursus
                    </label>
                    <input type="text" name="course_code" id="course_code" class="form-control @error('course_code') is-invalid @enderror" 
                        placeholder="Contoh: TI-101" value="{{ old('course_code') }}" required 
                        style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    @error('course_code')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Row 2: Hari & Tipe Kelas -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="day_of_week" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-calendar-day"></i> Hari
                    </label>
                    <select name="day_of_week" id="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror" required style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                        <option value="">-- Pilih Hari --</option>
                        <option value="0" {{ old('day_of_week') == '0' ? 'selected' : '' }}>Senin</option>
                        <option value="1" {{ old('day_of_week') == '1' ? 'selected' : '' }}>Selasa</option>
                        <option value="2" {{ old('day_of_week') == '2' ? 'selected' : '' }}>Rabu</option>
                        <option value="3" {{ old('day_of_week') == '3' ? 'selected' : '' }}>Kamis</option>
                        <option value="4" {{ old('day_of_week') == '4' ? 'selected' : '' }}>Jumat</option>
                        <option value="5" {{ old('day_of_week') == '5' ? 'selected' : '' }}>Sabtu</option>
                        <option value="6" {{ old('day_of_week') == '6' ? 'selected' : '' }}>Minggu</option>
                    </select>
                    @error('day_of_week')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label for="class_type" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-layer-group"></i> Tipe Kelas
                    </label>
                    <select name="class_type" id="class_type" class="form-select @error('class_type') is-invalid @enderror" required style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="R" {{ old('class_type') == 'R' ? 'selected' : '' }}>Regular (R)</option>
                        <option value="NR" {{ old('class_type') == 'NR' ? 'selected' : '' }}>Non-Regular (NR)</option>
                    </select>
                    @error('class_type')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Row 3: Waktu Mulai & Waktu Selesai -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="start_time" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-hourglass-start"></i> Waktu Mulai
                    </label>
                    <input type="time" name="start_time" id="start_time" class="form-control @error('start_time') is-invalid @enderror" 
                        value="{{ old('start_time') }}" required 
                        style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    @error('start_time')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label for="end_time" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-hourglass-end"></i> Waktu Selesai
                    </label>
                    <input type="time" name="end_time" id="end_time" class="form-control @error('end_time') is-invalid @enderror" 
                        value="{{ old('end_time') }}" required 
                        style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    @error('end_time')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Row 4: Ruangan & Semester -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="room" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-door-open"></i> Ruangan
                    </label>
                    <input type="text" name="room" id="room" class="form-control @error('room') is-invalid @enderror" 
                        placeholder="Contoh: Ruang 101" value="{{ old('room') }}" required 
                        style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    @error('room')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label for="semester" class="form-label" style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 10px;">
                        <i class="fas fa-graduation-cap"></i> Semester
                    </label>
                    <select name="semester" id="semester" class="form-select @error('semester') is-invalid @enderror" required style="font-size: 14px; padding: 12px 16px; border-radius: 8px; border: 2px solid #e2e8f0;">
                        <option value="">-- Pilih Semester --</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                        @endfor
                    </select>
                    @error('semester')
                        <div class="invalid-feedback d-block" style="font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div style="display: flex; gap: 16px; padding-top: 24px; margin-top: 16px; border-top: 2px solid #e2e8f0;">
                <button type="submit" class="btn btn-primary" style="flex: 1; font-size: 15px; padding: 14px 24px; font-weight: 600; border-radius: 8px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none; color: white; cursor: pointer; transition: all 0.3s ease;">
                    <i class="fas fa-save"></i> Simpan Jadwal
                </button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary" style="flex: 1; text-decoration: none; font-size: 15px; padding: 14px 24px; font-weight: 600; border-radius: 8px; background: #6b7280; border: none; color: white; cursor: pointer; transition: all 0.3s ease;">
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
