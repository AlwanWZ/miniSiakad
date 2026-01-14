@extends('layouts.app')

@section('title', 'Pengaturan Notifikasi')

@section('styles')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            transition: background-color 0.3s ease;
        }

        html.dark-mode body {
            background: #0f172a;
            color: #e2e8f0;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 24px;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        html.dark-mode .page-title {
            color: #f1f5f9;
        }

        .page-subtitle {
            font-size: 14px;
            color: #64748b;
        }

        html.dark-mode .page-subtitle {
            color: #94a3b8;
        }

        .settings-container {
            display: grid;
            gap: 24px;
        }

        .settings-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        html.dark-mode .settings-card {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .settings-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
        }

        html.dark-mode .settings-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            border-color: #475569;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        html.dark-mode .card-title {
            color: #f1f5f9;
        }

        .card-title i {
            color: #3b82f6;
            font-size: 18px;
        }

        .settings-group {
            display: grid;
            gap: 16px;
        }

        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        html.dark-mode .setting-item {
            background: #0f172a;
            border-color: #334155;
        }

        .setting-item:hover {
            background: #f1f5f9;
        }

        html.dark-mode .setting-item:hover {
            background: #334155;
        }

        .setting-label {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .setting-name {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }

        html.dark-mode .setting-name {
            color: #f1f5f9;
        }

        .setting-description {
            font-size: 12px;
            color: #64748b;
        }

        html.dark-mode .setting-description {
            color: #94a3b8;
        }

        .toggle-switch {
            position: relative;
            width: 48px;
            height: 28px;
            background: #cbd5e1;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            padding: 0;
        }

        .toggle-switch.active {
            background: #3b82f6;
        }

        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 24px;
            height: 24px;
            background: white;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .toggle-switch.active::after {
            left: 22px;
        }

        .time-input-group {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .time-label {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }

        html.dark-mode .time-label {
            color: #94a3b8;
        }

        .time-input {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            color: #1e293b;
            background: white;
            transition: all 0.3s ease;
        }

        html.dark-mode .time-input {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }

        .time-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .frequency-select {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            color: #1e293b;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        html.dark-mode .frequency-select {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }

        .frequency-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .section-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 24px 0;
        }

        html.dark-mode .section-divider {
            background: #334155;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            justify-content: flex-end;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #1e293b;
        }

        html.dark-mode .btn-secondary {
            background: #334155;
            color: #f1f5f9;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        html.dark-mode .btn-secondary:hover {
            background: #475569;
        }

        .success-message {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            background: #10b981;
            color: white;
            padding: 14px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            z-index: 1000;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .loading-spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-right: 8px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .info-box {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            border-left: 4px solid #3b82f6;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        html.dark-mode .info-box {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            border-left-color: #60a5fa;
        }

        .info-box-text {
            font-size: 13px;
            color: #1e40af;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        html.dark-mode .info-box-text {
            color: #bfdbfe;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Pengaturan Notifikasi</h1>
            <p class="page-subtitle">Kelola bagaimana dan kapan Anda menerima notifikasi</p>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <div class="info-box-text">
                <i class="fas fa-info-circle" style="font-size: 14px;"></i>
                <span>Pengaturan ini akan mempengaruhi bagaimana Anda menerima notifikasi tugas, jadwal, dan pengumuman akademik</span>
            </div>
        </div>

        <form id="notificationSettingsForm" method="POST" action="{{ route('notification-settings.update') }}">
            @csrf
            @method('PUT')

            <div class="settings-container">
                <!-- Notification Types Section -->
                <div class="settings-card">
                    <div class="card-title">
                        <i class="fas fa-bell"></i>
                        Jenis Notifikasi
                    </div>
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 16px;">Pilih jenis notifikasi apa yang ingin Anda terima</p>

                    <div class="settings-group">
                        <!-- Task Notifications -->
                        <div class="setting-item">
                            <div class="setting-label">
                                <div class="setting-name">
                                    <i class="fas fa-tasks" style="color: #f59e0b; margin-right: 8px;"></i>
                                    Notifikasi Tugas
                                </div>
                                <div class="setting-description">Dapatkan pemberitahuan tentang tugas baru dan deadline</div>
                            </div>
                            <button type="button" class="toggle-switch {{ $settings->task_notifications ? 'active' : '' }}" 
                                    data-target="task_notifications"
                                    onclick="toggleSwitch(this)"></button>
                            <input type="hidden" name="task_notifications" value="0" id="task_notifications_hidden">
                        </div>

                        <!-- Schedule Notifications -->
                        <div class="setting-item">
                            <div class="setting-label">
                                <div class="setting-name">
                                    <i class="fas fa-calendar-alt" style="color: #3b82f6; margin-right: 8px;"></i>
                                    Notifikasi Jadwal
                                </div>
                                <div class="setting-description">Pemberitahuan tentang jadwal kuliah dan perubahan jadwal</div>
                            </div>
                            <button type="button" class="toggle-switch {{ $settings->schedule_notifications ? 'active' : '' }}"
                                    data-target="schedule_notifications"
                                    onclick="toggleSwitch(this)"></button>
                            <input type="hidden" name="schedule_notifications" value="0" id="schedule_notifications_hidden">
                        </div>

                        <!-- Message Notifications -->
                        <div class="setting-item">
                            <div class="setting-label">
                                <div class="setting-name">
                                    <i class="fas fa-envelope" style="color: #8b5cf6; margin-right: 8px;"></i>
                                    Notifikasi Pesan
                                </div>
                                <div class="setting-description">Pemberitahuan pesan dari dosen dan sistem</div>
                            </div>
                            <button type="button" class="toggle-switch {{ $settings->message_notifications ? 'active' : '' }}"
                                    data-target="message_notifications"
                                    onclick="toggleSwitch(this)"></button>
                            <input type="hidden" name="message_notifications" value="0" id="message_notifications_hidden">
                        </div>

                        <!-- Announcement Notifications -->
                        <div class="setting-item">
                            <div class="setting-label">
                                <div class="setting-name">
                                    <i class="fas fa-bullhorn" style="color: #ec4899; margin-right: 8px;"></i>
                                    Notifikasi Pengumuman
                                </div>
                                <div class="setting-description">Pemberitahuan tentang pengumuman akademik dan kebijakan</div>
                            </div>
                            <button type="button" class="toggle-switch {{ $settings->announcement_notifications ? 'active' : '' }}"
                                    data-target="announcement_notifications"
                                    onclick="toggleSwitch(this)"></button>
                            <input type="hidden" name="announcement_notifications" value="0" id="announcement_notifications_hidden">
                        </div>

                        <!-- Email Notifications -->
                        <div class="setting-item">
                            <div class="setting-label">
                                <div class="setting-name">
                                    <i class="fas fa-at" style="color: #10b981; margin-right: 8px;"></i>
                                    Notifikasi Email
                                </div>
                                <div class="setting-description">Kirim ringkasan notifikasi ke email Anda</div>
                            </div>
                            <button type="button" class="toggle-switch {{ $settings->email_notifications ? 'active' : '' }}"
                                    data-target="email_notifications"
                                    onclick="toggleSwitch(this)"></button>
                            <input type="hidden" name="email_notifications" value="0" id="email_notifications_hidden">
                        </div>
                    </div>
                </div>

                <!-- Quiet Hours Section -->
                <div class="settings-card">
                    <div class="card-title">
                        <i class="fas fa-moon"></i>
                        Jam Tenang
                    </div>
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 16px;">Notifikasi tidak akan dikirim selama jam tenang</p>

                    <div style="background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 6px;">
                                    Mulai Jam Tenang
                                </label>
                                <input type="time" name="quiet_hours_start" class="time-input"
                                       value="{{ $settings->quiet_hours_start }}" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 6px;">
                                    Akhir Jam Tenang
                                </label>
                                <input type="time" name="quiet_hours_end" class="time-input"
                                       value="{{ $settings->quiet_hours_end }}" required>
                            </div>
                        </div>
                        <p style="font-size: 11px; color: #94a3b8; margin-top: 12px;">
                            <i class="fas fa-lightbulb" style="margin-right: 4px;"></i>
                            Contoh: 22:00 - 08:00 (tidak ada notifikasi pukul 10 malam sampai 8 pagi)
                        </p>
                    </div>
                </div>

                <!-- Notification Frequency Section -->
                <div class="settings-card">
                    <div class="card-title">
                        <i class="fas fa-tachometer-alt"></i>
                        Frekuensi Notifikasi
                    </div>
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 16px;">Seberapa sering Anda menerima notifikasi</p>

                    <div style="background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 8px;">
                            Pilih Frekuensi
                        </label>
                        <select name="notification_frequency" class="frequency-select">
                            <option value="immediate" {{ $settings->notification_frequency === 'immediate' ? 'selected' : '' }}>
                                Langsung (Realtime)
                            </option>
                            <option value="daily" {{ $settings->notification_frequency === 'daily' ? 'selected' : '' }}>
                                Harian (Ringkasan setiap hari)
                            </option>
                            <option value="weekly" {{ $settings->notification_frequency === 'weekly' ? 'selected' : '' }}>
                                Mingguan (Ringkasan setiap minggu)
                            </option>
                        </select>
                        <p style="font-size: 11px; color: #94a3b8; margin-top: 8px;">
                            Pengaturan ini hanya berlaku untuk notifikasi yang tidak urgent
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left" style="margin-right: 6px;"></i>
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save" style="margin-right: 6px;"></i>
                        Simpan Pengaturan
                    </button>
                </div>
            </div>
        </form>

        <!-- Success Message -->
        <div class="success-message" id="successMessage">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
            Pengaturan notifikasi berhasil disimpan!
        </div>
    </div>

    <script>
        // Toggle switch functionality
        function toggleSwitch(button) {
            const target = button.getAttribute('data-target');
            const hidden = document.getElementById(target + '_hidden');

            button.classList.toggle('active');
            hidden.value = button.classList.contains('active') ? '1' : '0';

            // Update actual form input
            const formControl = document.createElement('input');
            formControl.type = 'hidden';
            formControl.name = target;
            formControl.value = button.classList.contains('active') ? '1' : '0';

            // Remove old input if exists
            const oldInput = document.querySelector(`input[name="${target}"]:not(#${target}_hidden)`);
            if (oldInput) {
                oldInput.remove();
            }
        }

        // Form submission with AJAX
        document.getElementById('notificationSettingsForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="loading-spinner"></span>Menyimpan...';
            submitBtn.disabled = true;

            // Collect form data
            const formData = new FormData(this);
            
            // Add toggle values
            document.querySelectorAll('.toggle-switch').forEach(button => {
                const target = button.getAttribute('data-target');
                formData.set(target, button.classList.contains('active') ? '1' : '0');
            });

            fetch(this.action, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    const successMsg = document.getElementById('successMessage');
                    successMsg.style.display = 'block';
                    setTimeout(() => {
                        successMsg.style.display = 'none';
                    }, 3000);
                } else {
                    alert('Gagal menyimpan: ' + (data.message || 'Error tidak diketahui'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan. Silakan coba lagi.');
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });

        // Initialize form with proper values on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-switch').forEach(button => {
                const target = button.getAttribute('data-target');
                const hiddenInput = document.getElementById(target + '_hidden');
                
                if (button.classList.contains('active')) {
                    hiddenInput.value = '1';
                } else {
                    hiddenInput.value = '0';
                }
            });
        });
    </script>
@endsection
