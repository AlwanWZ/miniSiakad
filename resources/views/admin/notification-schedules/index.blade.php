@extends('layouts.admin')

@section('title', 'Kelola Jadwal Notifikasi')

@section('content')
    <div class="admin-topbar">
        <h1><i class="fas fa-clock"></i> Kelola Jadwal Notifikasi</h1>
        <div class="admin-topbar-actions">
            <a href="{{ route('admin.notification-schedules.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Jadwal Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; border-left: 4px solid #16a34a; padding: 16px; border-radius: 8px; margin-bottom: 20px; color: #166534;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #475569;">Role</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #475569;">Tipe Kelas</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #475569;">Waktu Notifikasi</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #475569;">Status</th>
                        <th style="padding: 12px; text-align: center; font-weight: 600; color: #475569;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $schedule)
                        <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.3s ease;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                            <td style="padding: 12px;">
                                <span style="display: inline-block; padding: 4px 12px; background: #dbeafe; color: #1e40af; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    {{ ucfirst($schedule->role_type) }}
                                </span>
                            </td>
                            <td style="padding: 12px;">
                                <span style="display: inline-block; padding: 4px 12px; background: #fef3c7; color: #92400e; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    {{ $schedule->class_type }}
                                </span>
                            </td>
                            <td style="padding: 12px; font-weight: 500;">{{ $schedule->notification_time }}</td>
                            <td style="padding: 12px;">
                                @if($schedule->is_active)
                                    <span style="display: inline-block; padding: 4px 12px; background: #dcfce7; color: #166534; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        <i class="fas fa-check-circle"></i> Aktif
                                    </span>
                                @else
                                    <span style="display: inline-block; padding: 4px 12px; background: #fee2e2; color: #991b1b; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        <i class="fas fa-times-circle"></i> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                <a href="{{ route('admin.notification-schedules.edit', $schedule->id) }}" class="btn btn-sm btn-info" style="display: inline-block; padding: 6px 12px; background: #3b82f6; color: white; text-decoration: none; border-radius: 6px; font-size: 12px; margin-right: 6px; transition: all 0.3s ease;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('admin.notification-schedules.destroy', $schedule->id) }}" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" style="padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 6px; font-size: 12px; cursor: pointer; transition: all 0.3s ease;">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 24px; text-align: center; color: #6b7280;">
                                <i class="fas fa-inbox"></i> Belum ada jadwal notifikasi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        html.dark-mode table {
            background: #1e293b;
        }

        html.dark-mode thead {
            background: #0f172a !important;
        }

        html.dark-mode tr {
            border-bottom-color: #334155;
        }

        html.dark-mode td {
            color: #cbd5e1;
        }

        html.dark-mode tr:hover {
            background: #0f172a !important;
        }
    </style>
@endsection
