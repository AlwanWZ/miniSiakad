@extends('layouts.dosen')

@section('title', 'Buat Notifikasi')

@section('content')
<div class="container" style="padding-top: 40px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="font-size: 28px; font-weight: 700; color: #1e293b;">Kirim Notifikasi</h1>
        <a href="{{ route('dosen.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; border-left: 4px solid #10b981; padding: 16px; border-radius: 8px; margin-bottom: 24px; color: #065f46;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; border-left: 4px solid #dc2626; padding: 16px; border-radius: 8px; margin-bottom: 24px; color: #991b1b;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('dosen.notifications.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1e293b;">Jenis Notifikasi</label>
                <select name="type" class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <option value="">-- Pilih Jenis Notifikasi --</option>
                    <option value="announcement">Pengumuman</option>
                    <option value="alert">Peringatan</option>
                    <option value="reminder">Pengingat</option>
                </select>
                @error('type')
                    <span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1e293b;">Isi Notifikasi</label>
                <textarea name="content" class="form-control" rows="6" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-family: 'Inter', sans-serif; resize: vertical;"></textarea>
                @error('content')
                    <span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>
                @enderror
                <p style="font-size: 12px; color: #64748b; margin-top: 4px;">Maksimal 500 karakter</p>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Kirim Notifikasi
                </button>
                <a href="{{ route('dosen.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <style>
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 24px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e2e8f0;
        }

        .btn {
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .form-control {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== DARK MODE SUPPORT ===== */
        html.dark-mode {
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --bg-card: #1e293b;
            --border-color: #334155;
            --bg-input: #0f172a;
        }

        /* Page Title Dark Mode */
        html.dark-mode h1 {
            color: #f1f5f9 !important;
        }

        /* Alert Dark Mode */
        html.dark-mode [style*="background: #d1fae5"] {
            background: rgba(16, 185, 129, 0.2) !important;
            border-left-color: rgba(16, 185, 129, 0.8) !important;
            color: #86efac !important;
        }

        html.dark-mode [style*="background: #fee2e2"] {
            background: rgba(239, 68, 68, 0.2) !important;
            border-left-color: rgba(239, 68, 68, 0.8) !important;
            color: #fca5a5 !important;
        }

        html.dark-mode [style*="color: #065f46"] {
            color: #86efac !important;
        }

        html.dark-mode [style*="color: #991b1b"] {
            color: #fca5a5 !important;
        }

        /* Card Dark Mode */
        html.dark-mode .card {
            background: #1e293b !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
        }

        /* Card Title Dark Mode */
        html.dark-mode .card-title {
            color: #f1f5f9 !important;
            border-bottom-color: #334155 !important;
        }

        /* Form Label Dark Mode */
        html.dark-mode label {
            color: #f1f5f9 !important;
        }

        /* Form Input Dark Mode */
        html.dark-mode .form-control {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        html.dark-mode .form-control:hover {
            border-color: #475569 !important;
        }

        html.dark-mode .form-control:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3) !important;
        }

        html.dark-mode select.form-control,
        html.dark-mode textarea.form-control {
            background: #0f172a !important;
            color: #f1f5f9 !important;
        }

        /* Form Buttons Dark Mode */
        html.dark-mode .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #60a5fa) !important;
            color: white !important;
        }

        html.dark-mode .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb, #3b82f6) !important;
        }

        html.dark-mode .btn-secondary {
            background: #334155 !important;
            color: #f1f5f9 !important;
        }

        html.dark-mode .btn-secondary:hover {
            background: #475569 !important;
        }

        /* Back Button Link Dark Mode */
        html.dark-mode a.btn {
            background: linear-gradient(135deg, #3b82f6, #60a5fa) !important;
            color: white !important;
            text-decoration: none;
        }

        html.dark-mode a.btn:hover {
            background: linear-gradient(135deg, #2563eb, #3b82f6) !important;
        }

        /* Helper Text Dark Mode */
        html.dark-mode p[style*="font-size: 12px; color: #64748b"] {
            color: #cbd5e1 !important;
        }

        /* Error Styling Dark Mode */
        html.dark-mode span[style*="color: #dc2626"] {
            color: #fca5a5 !important;
        }
    </style>
</div>
@endsection
