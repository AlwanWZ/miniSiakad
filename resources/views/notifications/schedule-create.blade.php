@extends('layouts.app')

@section('title', 'Buat Jadwal Notifikasi')

@section('content')
<div class="container" style="padding: 24px 20px; max-width: 800px; margin: 0 auto;">
    <!-- Header -->
    <div style="background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%); color: white; padding: 28px 24px; border-radius: 14px; margin-bottom: 24px;">
        <h2 style="font-size: 26px; font-weight: 800; margin-bottom: 6px;">Buat Jadwal Notifikasi</h2>
        <p style="font-size: 14px; opacity: 0.9;">Kirim notifikasi terjadwal ke mahasiswa</p>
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

    <form method="POST" action="{{ route('notifications.schedule.store') }}" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px;">
        @csrf

        <!-- Notification Type -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-tag"></i> Jenis Notifikasi *
            </label>
            <select name="type" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
                <option value="">-- Pilih Jenis --</option>
                <option value="task" {{ old('type') === 'task' ? 'selected' : '' }}>Tugas</option>
                <option value="schedule" {{ old('type') === 'schedule' ? 'selected' : '' }}>Jadwal</option>
                <option value="announcement" {{ old('type') === 'announcement' ? 'selected' : '' }}>Pengumuman</option>
                <option value="message" {{ old('type') === 'message' ? 'selected' : '' }}>Pesan</option>
            </select>
        </div>

        <!-- Title -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-heading"></i> Judul *
            </label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="Masukkan judul notifikasi" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
        </div>

        <!-- Message -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-message"></i> Pesan *
            </label>
            <textarea name="message" required placeholder="Masukkan pesan notifikasi" rows="4" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">{{ old('message') }}</textarea>
        </div>

        <!-- Target Users -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-users"></i> Target Penerima *
            </label>
            <select name="target" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
                <option value="all" selected>Semua Mahasiswa</option>
                <option value="specific">Mahasiswa Spesifik</option>
            </select>
            <p style="font-size: 12px; color: #64748b; margin-top: 4px;">Pilih "Spesifik" untuk mengirim ke mahasiswa tertentu</p>
        </div>

        <!-- Frequency -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-repeat"></i> Frekuensi *
            </label>
            <select name="frequency" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
                <option value="once" {{ old('frequency') === 'once' ? 'selected' : '' }}>Sekali (Jadwal Tertentu)</option>
                <option value="daily" {{ old('frequency') === 'daily' ? 'selected' : '' }}>Harian</option>
                <option value="weekly" {{ old('frequency') === 'weekly' ? 'selected' : '' }}>Mingguan</option>
            </select>
        </div>

        <!-- Send Time -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-clock"></i> Jam Kirim *
            </label>
            <input type="time" name="send_time" value="{{ old('send_time') }}" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
            <p style="font-size: 12px; color: #64748b; margin-top: 4px;">Tentukan jam notifikasi akan dikirim</p>
        </div>

        <!-- Send Date (for once) -->
        <div style="margin-bottom: 20px;" id="sendDateDiv" style="display: none;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-calendar"></i> Tanggal Kirim
            </label>
            <input type="date" name="send_date" value="{{ old('send_date') }}" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
        </div>

        <!-- Days (for weekly/daily) -->
        <div style="margin-bottom: 20px;" id="daysDiv" style="display: none;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-calendar-days"></i> Pilih Hari
            </label>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                @php
                    $days = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
                    $selectedDays = old('days') ? json_decode(old('days'), true) : [];
                @endphp
                @foreach($days as $key => $label)
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px; background: #f8fafc; border-radius: 6px; cursor: pointer;">
                        <input type="checkbox" name="days[]" value="{{ $key }}" {{ in_array($key, $selectedDays) ? 'checked' : '' }} style="width: 16px; height: 16px; cursor: pointer;">
                        <span style="font-size: 13px; font-weight: 500;">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Buttons -->
        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
            <a href="{{ route('notifications.schedule.index') }}" style="padding: 12px 24px; background: #f1f5f9; color: #1e293b; text-decoration: none; border-radius: 8px; font-weight: 600; border: 1px solid #e2e8f0; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" style="padding: 12px 24px; background: linear-gradient(135deg, #f59e0b, #f97316); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-save"></i> Buat Jadwal
            </button>
        </div>
    </form>
</div>

<script>
    const frequencySelect = document.querySelector('select[name="frequency"]');
    const sendDateDiv = document.getElementById('sendDateDiv');
    const daysDiv = document.getElementById('daysDiv');

    function updateFields() {
        const frequency = frequencySelect.value;
        sendDateDiv.style.display = frequency === 'once' ? 'block' : 'none';
        daysDiv.style.display = (frequency === 'daily' || frequency === 'weekly') ? 'block' : 'none';
    }

    frequencySelect.addEventListener('change', updateFields);
    updateFields();
</script>
@endsection
