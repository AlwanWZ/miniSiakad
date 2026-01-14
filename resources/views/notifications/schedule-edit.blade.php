@extends('layouts.app')

@section('title', 'Edit Jadwal Notifikasi')

@section('content')
<div class="container" style="padding: 24px 20px; max-width: 800px; margin: 0 auto;">
    <!-- Header -->
    <div style="background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%); color: white; padding: 28px 24px; border-radius: 14px; margin-bottom: 24px;">
        <h2 style="font-size: 26px; font-weight: 800; margin-bottom: 6px;">Edit Jadwal Notifikasi</h2>
        <p style="font-size: 14px; opacity: 0.9;">Update jadwal notifikasi untuk mahasiswa</p>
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

    <form method="POST" action="{{ route('notifications.schedule.update', $schedule->id) }}" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px;">
        @csrf
        @method('PUT')

        <!-- Notification Type -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-tag"></i> Jenis Notifikasi *
            </label>
            <select name="type" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
                <option value="task" {{ $schedule->type === 'task' ? 'selected' : '' }}>Tugas</option>
                <option value="schedule" {{ $schedule->type === 'schedule' ? 'selected' : '' }}>Jadwal</option>
                <option value="announcement" {{ $schedule->type === 'announcement' ? 'selected' : '' }}>Pengumuman</option>
                <option value="message" {{ $schedule->type === 'message' ? 'selected' : '' }}>Pesan</option>
            </select>
        </div>

        <!-- Title -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-heading"></i> Judul *
            </label>
            <input type="text" name="title" value="{{ old('title', $schedule->title) }}" required placeholder="Masukkan judul notifikasi" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
        </div>

        <!-- Message -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-message"></i> Pesan *
            </label>
            <textarea name="message" required placeholder="Masukkan pesan notifikasi" rows="4" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">{{ old('message', $schedule->message) }}</textarea>
        </div>

        <!-- Frequency -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-repeat"></i> Frekuensi *
            </label>
            <select name="frequency" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
                <option value="once" {{ $schedule->frequency === 'once' ? 'selected' : '' }}>Sekali (Jadwal Tertentu)</option>
                <option value="daily" {{ $schedule->frequency === 'daily' ? 'selected' : '' }}>Harian</option>
                <option value="weekly" {{ $schedule->frequency === 'weekly' ? 'selected' : '' }}>Mingguan</option>
            </select>
        </div>

        <!-- Send Time -->
        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-clock"></i> Jam Kirim *
            </label>
            <input type="time" name="send_time" value="{{ old('send_time', $schedule->send_time ? $schedule->send_time->format('H:i') : '') }}" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
            <p style="font-size: 12px; color: #64748b; margin-top: 4px;">Tentukan jam notifikasi akan dikirim</p>
        </div>

        <!-- Send Date (for once) -->
        <div style="margin-bottom: 20px;" id="sendDateDiv">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-calendar"></i> Tanggal Kirim
            </label>
            <input type="date" name="send_date" value="{{ old('send_date', $schedule->send_date ? $schedule->send_date->format('Y-m-d') : '') }}" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
        </div>

        <!-- Days (for weekly/daily) -->
        <div style="margin-bottom: 20px;" id="daysDiv">
            <label style="font-weight: 600; color: #475569; display: block; margin-bottom: 8px;">
                <i class="fas fa-calendar-days"></i> Pilih Hari
            </label>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                @php
                    $days = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
                    $selectedDays = $schedule->days ?? [];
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
            <button type="submit" style="padding: 12px 24px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-save"></i> Simpan Perubahan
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
