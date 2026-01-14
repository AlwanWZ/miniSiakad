@extends('layouts.app')

@section('title', 'Detail Jadwal Notifikasi')

@section('content')
<div class="container" style="padding: 24px 20px; max-width: 800px; margin: 0 auto;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 28px; font-weight: 800; color: #1e293b; margin: 0;">Detail Jadwal Notifikasi</h2>
            <p style="color: #64748b; font-size: 13px; margin: 4px 0 0 0;">Informasi lengkap jadwal notifikasi</p>
        </div>
        <a href="{{ route('notifications.schedule.index') }}" style="padding: 12px 24px; background: #f1f5f9; color: #1e293b; text-decoration: none; border-radius: 8px; font-weight: 600; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden;">
        <!-- Schedule Info Card -->
        <div style="padding: 24px; border-bottom: 1px solid #e2e8f0;">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                <div>
                    <h3 style="font-size: 20px; font-weight: 700; color: #1e293b; margin: 0 0 8px 0;">{{ $schedule->title }}</h3>
                    <p style="color: #64748b; font-size: 14px; margin: 0;">{{ $schedule->message }}</p>
                </div>
                <span style="padding: 8px 16px; background: @switch($schedule->type)
                    @case('task') #dbeafe @break
                    @case('schedule') #fef3c7 @break
                    @case('announcement') #fce7f3 @break
                    @default #e2e8f0
                @endswitch; color: @switch($schedule->type)
                    @case('task') #0c4a6e @break
                    @case('schedule') #92400e @break
                    @case('announcement') #831843 @break
                    @default #334155
                @endswitch; border-radius: 6px; font-size: 12px; font-weight: 600;">
                    {{ ucfirst(str_replace('_', ' ', $schedule->type)) }}
                </span>
            </div>

            <!-- Details Grid -->
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <div>
                    <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 4px;">Frekuensi</span>
                    <p style="margin: 0; color: #1e293b; font-weight: 600;">
                        @switch($schedule->frequency)
                            @case('once')
                                Sekali
                                @break
                            @case('daily')
                                Harian
                                @break
                            @case('weekly')
                                Mingguan
                                @break
                            @default
                                {{ ucfirst($schedule->frequency) }}
                        @endswitch
                    </p>
                </div>

                <div>
                    <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 4px;">Jam Kirim</span>
                    <p style="margin: 0; color: #1e293b; font-weight: 600;">{{ $schedule->send_time ? $schedule->send_time->format('H:i') : '-' }}</p>
                </div>

                <div>
                    <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 4px;">Status</span>
                    <p style="margin: 0; display: flex; align-items: center; gap: 6px;">
                        @if($schedule->is_active)
                            <span style="width: 8px; height: 8px; background: #10b981; border-radius: 50%;"></span>
                            <span style="color: #10b981; font-weight: 600;">Aktif</span>
                        @else
                            <span style="width: 8px; height: 8px; background: #ef4444; border-radius: 50%;"></span>
                            <span style="color: #ef4444; font-weight: 600;">Nonaktif</span>
                        @endif
                    </p>
                </div>

                <div>
                    <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 4px;">Target</span>
                    <p style="margin: 0; color: #1e293b; font-weight: 600;">
                        @if($schedule->user_id === null)
                            Semua Mahasiswa
                        @else
                            Individual
                        @endif
                    </p>
                </div>

                @if($schedule->frequency === 'weekly')
                    <div style="grid-column: 1 / -1;">
                        <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 8px;">Hari Pengiriman</span>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            @php
                                $days = $schedule->days ?? [];
                                $dayLabels = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
                            @endphp
                            @foreach($days as $day)
                                <span style="padding: 6px 12px; background: #e0e7ff; color: #3730a3; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                    {{ $dayLabels[$day] ?? $day }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @elseif($schedule->frequency === 'once' && $schedule->send_date)
                    <div>
                        <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 4px;">Tanggal Kirim</span>
                        <p style="margin: 0; color: #1e293b; font-weight: 600;">{{ $schedule->send_date->format('d M Y') }}</p>
                    </div>
                @endif

                @if($schedule->last_sent_at)
                    <div>
                        <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 4px;">Terakhir Dikirim</span>
                        <p style="margin: 0; color: #1e293b; font-weight: 600;">{{ $schedule->last_sent_at->format('d M Y H:i') }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Actions -->
        <div style="padding: 20px; background: #f8fafc; display: flex; gap: 8px; justify-content: flex-end;">
            <a href="{{ route('notifications.schedule.edit', $schedule->id) }}" style="padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 6px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                <i class="fas fa-edit"></i> Edit
            </a>

            <form method="POST" action="{{ route('notifications.schedule.send-now', $schedule->id) }}" style="display: inline;">
                @csrf
                <button type="submit" style="padding: 10px 20px; background: #10b981; color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease;" onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10b981'">
                    <i class="fas fa-paper-plane"></i> Kirim Sekarang
                </button>
            </form>

            <form method="POST" action="{{ route('notifications.schedule.destroy', $schedule->id) }}" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" style="padding: 10px 20px; background: #ef4444; color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease;" onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
