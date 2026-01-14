@extends('layouts.app')

@section('title', 'Jadwal Notifikasi')

@section('content')
<div class="container" style="padding: 24px 20px; max-width: 1200px; margin: 0 auto;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 28px; font-weight: 800; color: #1e293b; margin: 0;">Jadwal Notifikasi</h2>
            <p style="color: #64748b; font-size: 13px; margin: 4px 0 0 0;">Kelola notifikasi terjadwal untuk mahasiswa</p>
        </div>
        <a href="{{ route('notifications.schedule.create') }}" style="padding: 12px 24px; background: linear-gradient(135deg, #10b981, #34d399); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
            <i class="fas fa-plus"></i> Buat Jadwal Baru
        </a>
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

    @if($schedules->count() > 0)
        <div style="display: grid; gap: 16px;">
            @foreach($schedules as $schedule)
                <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; transition: all 0.3s ease; hover: box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    <div style="padding: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                            <div>
                                <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0;">
                                    {{ $schedule->title }}
                                </h3>
                                <p style="color: #64748b; font-size: 13px; margin: 4px 0 0 0;">{{ $schedule->message }}</p>
                            </div>
                            <span style="padding: 6px 12px; background: @switch($schedule->type)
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

                        <!-- Schedule Info -->
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                            <div>
                                <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Frekuensi</span>
                                <p style="margin: 4px 0 0 0; color: #1e293b; font-weight: 600;">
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
                                <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Jam Kirim</span>
                                <p style="margin: 4px 0 0 0; color: #1e293b; font-weight: 600;">{{ $schedule->send_time ? $schedule->send_time->format('H:i') : '-' }}</p>
                            </div>
                            <div>
                                <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Target</span>
                                <p style="margin: 4px 0 0 0; color: #1e293b; font-weight: 600;">
                                    @if($schedule->user_id === null)
                                        Semua
                                    @else
                                        Individual
                                    @endif
                                </p>
                            </div>
                            <div>
                                <span style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Status</span>
                                <p style="margin: 4px 0 0 0; display: flex; align-items: center; gap: 6px;">
                                    @if($schedule->is_active)
                                        <span style="width: 8px; height: 8px; background: #10b981; border-radius: 50%;"></span>
                                        <span style="color: #10b981; font-weight: 600;">Aktif</span>
                                    @else
                                        <span style="width: 8px; height: 8px; background: #ef4444; border-radius: 50%;"></span>
                                        <span style="color: #ef4444; font-weight: 600;">Nonaktif</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Last Sent -->
                        @if($schedule->last_sent_at)
                            <p style="font-size: 12px; color: #64748b; margin-bottom: 12px;">
                                <i class="fas fa-clock"></i> Terakhir dikirim: {{ $schedule->last_sent_at->format('d M Y H:i') }}
                            </p>
                        @endif

                        <!-- Actions -->
                        <div style="display: flex; gap: 8px; justify-content: flex-end;">
                            <form method="POST" action="{{ route('notifications.schedule.send-now', $schedule->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" style="padding: 8px 16px; background: #f1f5f9; color: #3b82f6; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-paper-plane"></i> Kirim Sekarang
                                </button>
                            </form>

                            <a href="{{ route('notifications.schedule.edit', $schedule->id) }}" style="padding: 8px 16px; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease;">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <form method="POST" action="{{ route('notifications.schedule.toggle', $schedule->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" style="padding: 8px 16px; background: {{ $schedule->is_active ? '#fee2e2' : '#dcfce7' }}; color: {{ $schedule->is_active ? '#dc2626' : '#16a34a' }}; border: 1px solid {{ $schedule->is_active ? '#fecaca' : '#86efac' }}; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas {{ $schedule->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                    {{ $schedule->is_active ? 'Pause' : 'Aktifkan' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('notifications.schedule.destroy', $schedule->id) }}" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="padding: 8px 16px; background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 60px 20px; text-align: center;">
            <i class="fas fa-inbox" style="font-size: 48px; color: #cbd5e1; margin-bottom: 16px; display: block;"></i>
            <h3 style="font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">Belum ada jadwal notifikasi</h3>
            <p style="color: #64748b; margin-bottom: 16px;">Mulai buat jadwal notifikasi untuk mengirim pesan ke mahasiswa</p>
            <a href="{{ route('notifications.schedule.create') }}" style="padding: 12px 24px; background: linear-gradient(135deg, #10b981, #34d399); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-plus"></i> Buat Jadwal Baru
            </a>
        </div>
    @endif
</div>
@endsection
