@extends('layouts.admin')

@section('title', 'Monitoring Sistem')

@section('content')
    <div class="admin-topbar">
        <h1>Monitoring Sistem</h1>
        <div class="admin-topbar-actions">
            <button class="btn btn-outline-secondary" onclick="refreshMonitoring()">
                <i class="fas fa-sync"></i> Refresh
            </button>
        </div>
    </div>

    <!-- System Status Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                        <i class="fas fa-server"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Status Server</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">
                            <span style="color: {{ $systemMetrics['server_status'] === 'Online' ? '#10b981' : '#ef4444' }};">{{ $systemMetrics['server_status'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                        <i class="fas fa-database"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Database</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">
                            <span style="color: {{ $systemMetrics['database_status'] === 'Connected' ? '#10b981' : '#ef4444' }};">{{ $systemMetrics['database_status'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                        <i class="fas fa-memory"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Memory Usage</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">
                            <span>{{ is_numeric($systemMetrics['memory_usage']) ? $systemMetrics['memory_usage'] . '%' : $systemMetrics['memory_usage'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                        <i class="fas fa-hdd"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Disk Space</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">
                            <span>{{ is_numeric($systemMetrics['disk_usage']) ? $systemMetrics['disk_usage'] . '%' : $systemMetrics['disk_usage'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Statistics Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); text-align: center;">
                <div style="font-size: 32px; font-weight: 700; color: #667eea; margin-bottom: 8px;">{{ $userStats['total_users'] }}</div>
                <div style="font-size: 14px; color: #94a3b8;">Total Pengguna</div>
            </div>
        </div>
        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); text-align: center;">
                <div style="font-size: 32px; font-weight: 700; color: #10b981; margin-bottom: 8px;">{{ $userStats['total_mahasiswa'] }}</div>
                <div style="font-size: 14px; color: #94a3b8;">Mahasiswa</div>
            </div>
        </div>
        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); text-align: center;">
                <div style="font-size: 32px; font-weight: 700; color: #f59e0b; margin-bottom: 8px;">{{ $userStats['total_dosen'] }}</div>
                <div style="font-size: 14px; color: #94a3b8;">Dosen</div>
            </div>
        </div>
        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); text-align: center;">
                <div style="font-size: 32px; font-weight: 700; color: #8b5cf6; margin-bottom: 8px;">{{ $userStats['total_admin'] }}</div>
                <div style="font-size: 14px; color: #94a3b8;">Admin</div>
            </div>
        </div>
    </div>

    <!-- Online Users -->
    <div style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; margin-bottom: 20px;">
            <i class="fas fa-users"></i> Pengguna Terakhir ({{ $onlineCount }})
        </h3>
        <div style="overflow-x: auto;">
            <table class="table table-borderless mb-0">
                <thead style="background: #f1f5f9;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Nama</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Role</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Aktivitas Terakhir</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($onlineUsers as $user)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px; color: #1e293b;">
                                <i class="fas fa-circle" style="color: #10b981; margin-right: 8px;"></i>
                                {{ $user->name }}
                            </td>
                            <td style="padding: 12px; color: #1e293b;">
                                <span style="background: 
                                    @if($user->role === 'admin') #dbeafe
                                    @elseif($user->role === 'dosen') #fef3c7
                                    @else #dcfce7
                                    @endif
                                ; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td style="padding: 12px; color: #64748b;">{{ $user->last_activity_at ? $user->last_activity_at->diffForHumans() : 'Belum tercatat' }}</td>
                            <td style="padding: 12px;">
                                <span class="badge" style="background: #d1fae5; color: #065f46;">Online</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding: 12px; text-align: center; color: #94a3b8;">
                                Tidak ada pengguna yang tercatat
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Active Classes -->
    <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; margin-bottom: 20px;">
            <i class="fas fa-chalkboard"></i> Jadwal Kelas Hari Ini
        </h3>
        <div style="overflow-x: auto;">
            <table class="table table-borderless mb-0">
                <thead style="background: #f1f5f9;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Mata Kuliah</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Dosen</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Waktu</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Ruangan</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeSchedules as $schedule)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px; color: #1e293b; font-weight: 600;">{{ $schedule->course_name ?? 'N/A' }}</td>
                            <td style="padding: 12px; color: #64748b;">{{ $schedule->user->name ?? $schedule->lecturer ?? 'N/A' }}</td>
                            <td style="padding: 12px; color: #64748b;">{{ $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') : 'N/A' }} - {{ $schedule->end_time ? \Carbon\Carbon::parse($schedule->end_time)->format('H:i') : 'N/A' }}</td>
                            <td style="padding: 12px; color: #1e293b;">{{ $schedule->room ?? 'Online' }}</td>
                            <td style="padding: 12px;">
                                <span style="background: #d1fae5; color: #065f46; padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 600;">Berlangsung</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 12px; text-align: center; color: #94a3b8;">
                                Tidak ada jadwal kelas hari ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Course Statistics -->
        <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e2e8f0; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <div>
                <div style="font-size: 24px; font-weight: 700; color: #3b82f6;">{{ $courseStats['total_courses'] }}</div>
                <div style="font-size: 13px; color: #94a3b8;">Total Mata Kuliah</div>
            </div>
            <div>
                <div style="font-size: 24px; font-weight: 700; color: #10b981;">{{ $courseStats['active_courses'] }}</div>
                <div style="font-size: 13px; color: #94a3b8;">Mata Kuliah Aktif</div>
            </div>
            <div>
                <div style="font-size: 24px; font-weight: 700; color: #f59e0b;">{{ $courseStats['total_schedules'] }}</div>
                <div style="font-size: 13px; color: #94a3b8;">Total Jadwal</div>
            </div>
        </div>
    </div>

    <script>
        function refreshMonitoring() {
            alert('Memperbarui data monitoring...');
        }
    </script>
@endsection
