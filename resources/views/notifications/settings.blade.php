@extends('layouts.app')

@section('title', 'Pengaturan Notifikasi')

@section('content')
<div class="container" style="padding: 24px 20px; max-width: 900px; margin: 0 auto;">
    <!-- Header -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 28px 24px; border-radius: 14px; margin-bottom: 20px;">
        <h2 style="font-size: 26px; font-weight: 800; margin-bottom: 6px;">Pengaturan Notifikasi</h2>
        <p style="font-size: 14px; opacity: 0.9;">Pilih jenis notifikasi apa yang ingin Anda terima</p>
    </div>

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <strong>Ada kesalahan:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('notifications.settings.update') }}">
        @csrf

        <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden;">
            <!-- Notification Types Section -->
            <div style="padding: 24px; border-bottom: 1px solid #e2e8f0;">
                <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0 0 20px 0;">
                    <i class="fas fa-bell"></i> Jenis Notifikasi
                </h3>

                <div style="space-y: 16px;">
                    <!-- Task Notifications -->
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px; background: #f8fafc; border-radius: 8px; margin-bottom: 12px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; display: block; margin-bottom: 4px;">
                                <i class="fas fa-tasks"></i> Notifikasi Tugas
                            </label>
                            <p style="font-size: 13px; color: #64748b; margin: 0;">Terima notifikasi untuk tugas baru dan update</p>
                        </div>
                        <input type="checkbox" name="task_notifications" value="1" {{ $settings->task_notifications ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                    </div>

                    <!-- Schedule Notifications -->
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px; background: #f8fafc; border-radius: 8px; margin-bottom: 12px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; display: block; margin-bottom: 4px;">
                                <i class="fas fa-calendar"></i> Notifikasi Jadwal
                            </label>
                            <p style="font-size: 13px; color: #64748b; margin: 0;">Terima notifikasi untuk jadwal kuliah</p>
                        </div>
                        <input type="checkbox" name="schedule_notifications" value="1" {{ $settings->schedule_notifications ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                    </div>

                    <!-- Message Notifications -->
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px; background: #f8fafc; border-radius: 8px; margin-bottom: 12px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; display: block; margin-bottom: 4px;">
                                <i class="fas fa-envelope"></i> Notifikasi Pesan
                            </label>
                            <p style="font-size: 13px; color: #64748b; margin: 0;">Terima notifikasi pesan dari dosen</p>
                        </div>
                        <input type="checkbox" name="message_notifications" value="1" {{ $settings->message_notifications ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                    </div>

                    <!-- Announcement Notifications -->
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px; background: #f8fafc; border-radius: 8px; margin-bottom: 12px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; display: block; margin-bottom: 4px;">
                                <i class="fas fa-megaphone"></i> Notifikasi Pengumuman
                            </label>
                            <p style="font-size: 13px; color: #64748b; margin: 0;">Terima pengumuman dari akademik</p>
                        </div>
                        <input type="checkbox" name="announcement_notifications" value="1" {{ $settings->announcement_notifications ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                    </div>

                    <!-- Email Notifications -->
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px; background: #f8fafc; border-radius: 8px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; display: block; margin-bottom: 4px;">
                                <i class="fas fa-envelope-open"></i> Email Notifikasi
                            </label>
                            <p style="font-size: 13px; color: #64748b; margin: 0;">Terima ringkasan notifikasi via email</p>
                        </div>
                        <input type="checkbox" name="email_notifications" value="1" {{ $settings->email_notifications ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                    </div>
                </div>
            </div>

            <!-- Quiet Hours Section -->
            <div style="padding: 24px; border-bottom: 1px solid #e2e8f0;">
                <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0 0 20px 0;">
                    <i class="fas fa-moon"></i> Jam Senyap (Quiet Hours)
                </h3>
                <p style="font-size: 13px; color: #64748b; margin-bottom: 16px;">Jangan kirim notifikasi dalam rentang waktu ini</p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 6px;">Jam Mulai</label>
                        <input type="time" name="quiet_hours_start" value="{{ $settings->quiet_hours_start ? $settings->quiet_hours_start->format('H:i') : '' }}" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
                    </div>
                    <div>
                        <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 6px;">Jam Selesai</label>
                        <input type="time" name="quiet_hours_end" value="{{ $settings->quiet_hours_end ? $settings->quiet_hours_end->format('H:i') : '' }}" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
                    </div>
                </div>
            </div>

            <!-- Notification Frequency Section -->
            <div style="padding: 24px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0 0 20px 0;">
                    <i class="fas fa-history"></i> Frekuensi Notifikasi
                </h3>

                <div style="space-y: 12px;">
                    <label style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8fafc; border-radius: 8px; cursor: pointer; margin-bottom: 12px;">
                        <input type="radio" name="notification_frequency" value="all" {{ $settings->notification_frequency === 'all' ? 'checked' : '' }} style="cursor: pointer;">
                        <div>
                            <span style="font-weight: 600; color: #1e293b;">Semua Notifikasi</span>
                            <p style="font-size: 12px; color: #64748b; margin: 0; margin-top: 2px;">Terima semua notifikasi secara real-time</p>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8fafc; border-radius: 8px; cursor: pointer; margin-bottom: 12px;">
                        <input type="radio" name="notification_frequency" value="daily_digest" {{ $settings->notification_frequency === 'daily_digest' ? 'checked' : '' }} style="cursor: pointer;">
                        <div>
                            <span style="font-weight: 600; color: #1e293b;">Ringkasan Harian</span>
                            <p style="font-size: 12px; color: #64748b; margin: 0; margin-top: 2px;">Terima ringkasan notifikasi sekali sehari</p>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8fafc; border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="notification_frequency" value="weekly_digest" {{ $settings->notification_frequency === 'weekly_digest' ? 'checked' : '' }} style="cursor: pointer;">
                        <div>
                            <span style="font-weight: 600; color: #1e293b;">Ringkasan Mingguan</span>
                            <p style="font-size: 12px; color: #64748b; margin: 0; margin-top: 2px;">Terima ringkasan notifikasi sekali seminggu</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div style="display: flex; gap: 12px; margin-top: 24px; justify-content: flex-end;">
            <a href="{{ route('notifications.index') }}" style="padding: 12px 24px; background: #f1f5f9; color: #1e293b; text-decoration: none; border-radius: 8px; font-weight: 600; border: 1px solid #e2e8f0; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" style="padding: 12px 24px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
