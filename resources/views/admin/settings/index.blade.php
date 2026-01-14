@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
    <style>
        /* Settings Page Dark Mode */
        .settings-label {
            font-weight: 600;
            color: #1e293b;
        }

        html.dark-mode .settings-label {
            color: #f1f5f9 !important;
        }

        .settings-text {
            color: #64748b;
        }

        html.dark-mode .settings-text {
            color: #cbd5e1 !important;
        }

        .settings-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        html.dark-mode .settings-row {
            border-bottom-color: #334155 !important;
        }

        .settings-card {
            background: #f1f5f9;
            padding: 16px;
            border-radius: 8px;
        }

        html.dark-mode .settings-card {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
        }

        /* Main settings containers dark mode */
        .settings-container {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        html.dark-mode .settings-container {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border: 1px solid #334155 !important;
        }

        html.dark-mode .settings-container input,
        html.dark-mode .settings-container select,
        html.dark-mode .settings-container textarea {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        html.dark-mode .settings-container input::placeholder,
        html.dark-mode .settings-container textarea::placeholder {
            color: #64748b !important;
        }

        html.dark-mode .settings-container input:focus,
        html.dark-mode .settings-container select:focus,
        html.dark-mode .settings-container textarea:focus {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
        }

        html.dark-mode .settings-container .form-control:focus,
        html.dark-mode .settings-container .form-select:focus {
            background: #1e293b !important;
            color: #f1f5f9 !important;
        }
    </style>

    <div class="admin-topbar">
        <h1>Pengaturan Sistem</h1>
        <div class="admin-topbar-actions">
            <button class="btn btn-success" onclick="saveSettings()">
                <i class="fas fa-save"></i> Simpan Pengaturan
            </button>
        </div>
    </div>

    <!-- Tahun Akademik & Semester Settings -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="settings-container">
                <h3 style="margin-top: 0; font-size: 16px; font-weight: 700; margin-bottom: 20px;">
                    <i class="fas fa-calendar-alt"></i> Tahun Akademik & Semester
                </h3>

                <div class="mb-3">
                    <label for="tahun_akademik" style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Tahun Akademik</label>
                    <input type="text" id="tahun_akademik" class="form-control" value="2024/2025" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                </div>

                <div class="mb-3">
                    <label for="semester_aktif" style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Semester Aktif</label>
                    <select id="semester_aktif" class="form-select" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                        <option selected>Ganjil</option>
                        <option>Genap</option>
                    </select>
                </div>

                <div style="background: #eff6ff; border-left: 4px solid #3b82f6; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
                    <div style="font-size: 12px; color: #0c4a6e; font-weight: 600;">
                        <i class="fas fa-info-circle"></i> Status Semester Ganjil 2024/2025 Aktif
                    </div>
                </div>

                <div style="border-top: 1px solid #e2e8f0; padding-top: 16px;">
                    <h4 style="margin: 0 0 12px 0; font-size: 13px; font-weight: 700;" class="settings-text">Tanggal Penting</h4>
                    <div class="mb-2">
                        <label style="font-size: 12px; margin-bottom: 4px; display: block;" class="settings-text">Mulai Semester</label>
                        <input type="date" class="form-control" value="2024-09-01" style="font-size: 13px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    </div>
                    <div class="mb-2">
                        <label style="font-size: 12px; margin-bottom: 4px; display: block;" class="settings-text">Akhir Semester</label>
                        <input type="date" class="form-control" value="2024-12-31" style="font-size: 13px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    </div>
                    <div class="mb-2">
                        <label style="font-size: 12px; margin-bottom: 4px; display: block;" class="settings-text">Batas Input Nilai</label>
                        <input type="date" class="form-control" value="2025-01-15" style="font-size: 13px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="settings-container">
                <h3 style="margin-top: 0; font-size: 16px; font-weight: 700; margin-bottom: 20px;">
                    <i class="fas fa-sliders-h"></i> Status Sistem & Fitur
                </h3>

                <div class="settings-row">
                    <div class="settings-label">Sistem Akademik</div>
                    <label class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" checked style="width: 40px; height: 24px;">
                    </label>
                </div>

                <div class="settings-row">
                    <div class="settings-label">Portal Mahasiswa</div>
                    <label class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" checked style="width: 40px; height: 24px;">
                    </label>
                </div>

                <div class="settings-row">
                    <div class="settings-label">Input Nilai Online</div>
                    <label class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" checked style="width: 40px; height: 24px;">
                    </label>
                </div>

                <div class="settings-row">
                    <div class="settings-label">Pengumuman</div>
                    <label class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" checked style="width: 40px; height: 24px;">
                    </label>
                </div>

                <div class="settings-row">
                    <div class="settings-label">Forum Diskusi</div>
                    <label class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" style="width: 40px; height: 24px;">
                    </label>
                </div>

                <div class="settings-row">
                    <div class="settings-label">Mode Maintenance</div>
                    <label class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" style="width: 40px; height: 24px;">
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- General Settings -->
    <div class="settings-container" style="margin-top: 24px;">
        <h3 style="margin-top: 0; font-size: 16px; font-weight: 700; margin-bottom: 20px;">
            <i class="fas fa-cogs"></i> Pengaturan Umum
        </h3>

        <div class="row g-3">
            <div class="col-md-6">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Nama Institusi</label>
                <input type="text" class="form-control" value="Universitas Teknik Indonesia" style="border-radius: 8px; border: 1px solid #e2e8f0;">
            </div>

            <div class="col-md-6">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Email Sistem</label>
                <input type="email" class="form-control" value="admin@universitas.edu" style="border-radius: 8px; border: 1px solid #e2e8f0;">
            </div>

            <div class="col-md-6">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Telepon</label>
                <input type="tel" class="form-control" value="+62-274-1234567" style="border-radius: 8px; border: 1px solid #e2e8f0;">
            </div>

            <div class="col-md-6">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Website</label>
                <input type="url" class="form-control" value="https://universitas.edu" style="border-radius: 8px; border: 1px solid #e2e8f0;">
            </div>

            <div class="col-md-12">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Alamat Institusi</label>
                <textarea class="form-control" rows="3" style="border-radius: 8px; border: 1px solid #e2e8f0;">Jl. Teknik No. 123, Yogyakarta 55281, Indonesia</textarea>
            </div>

            <div class="col-md-6">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Zona Waktu</label>
                <select class="form-select" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                    <option selected>Asia/Jakarta (UTC+7)</option>
                    <option>Asia/Bandung (UTC+7)</option>
                    <option>Asia/Makassar (UTC+8)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Bahasa Default</label>
                <select class="form-select" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                    <option selected>Bahasa Indonesia</option>
                    <option>English</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Database & Backup -->
    <div class="settings-container" style="margin-top: 24px;">
        <h3 style="margin-top: 0; font-size: 16px; font-weight: 700; margin-bottom: 20px;">
            <i class="fas fa-database"></i> Database & Backup
        </h3>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="settings-card">
                    <div style="font-size: 12px; margin-bottom: 8px;" class="settings-text">Backup Terakhir</div>
                    <div style="font-size: 16px; font-weight: 700; margin-bottom: 12px;" class="settings-label">20 Desember 2024 - 02:15 AM</div>
                    <button class="btn btn-sm btn-outline-primary" onclick="downloadBackup()">
                        <i class="fas fa-download"></i> Download Backup
                    </button>
                </div>
            </div>

            <div class="col-md-6">
                <div class="settings-card">
                    <div style="font-size: 12px; margin-bottom: 8px;" class="settings-text">Ukuran Database</div>
                    <div style="font-size: 16px; font-weight: 700; margin-bottom: 12px;" class="settings-label">245 MB</div>
                    <button class="btn btn-sm btn-outline-danger" onclick="optimizeDatabase()">
                        <i class="fas fa-broom"></i> Optimasi Database
                    </button>
                </div>
            </div>
        </div>

        <div style="border-top: 1px solid #e2e8f0; margin-top: 16px; padding-top: 16px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;" class="settings-label">Jadwal Backup Otomatis</label>
            <div style="display: flex; gap: 12px; margin-bottom: 12px;">
                <select class="form-select" style="flex: 1; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <option selected>Setiap Hari</option>
                    <option>Setiap 3 Hari</option>
                    <option>Setiap Minggu</option>
                </select>
                <select class="form-select" style="width: 120px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <option selected>02:00</option>
                    <option>03:00</option>
                    <option>04:00</option>
                    <option>05:00</option>
                </select>
            </div>
            <button class="btn btn-sm btn-primary" onclick="backupNow()">
                <i class="fas fa-sync"></i> Backup Sekarang
            </button>
        </div>
    </div>

    <script>
        function saveSettings() {
            alert('Pengaturan berhasil disimpan!');
        }

        function downloadBackup() {
            alert('Mengunduh file backup...');
        }

        function optimizeDatabase() {
            alert('Mengoptimalkan database... (Proses ini membutuhkan waktu beberapa menit)');
        }

        function backupNow() {
            alert('Membuat backup database sekarang...');
        }
    </script>
@endsection
