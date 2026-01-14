@extends('layouts.dosen')

@section('title', 'Dashboard')

@section('content')
    <!-- Page Header -->
    <div class="page-header" style="margin-bottom: 16px;">
        <h1 style="margin-bottom: 4px; font-size: 28px;">Dashboard Dosen</h1>
        <p style="font-size: 13px;">Kelola mata kuliah, tugas, dan interaksi dengan mahasiswa</p>
    </div>

    <!-- Profile Card -->
    <div class="card" style="margin-bottom: 12px; padding: 14px;">
        <div class="card-title" style="margin-bottom: 10px; font-size: 15px;">
            <i class="fas fa-user-circle"></i>
            <span>Identitas Dosen</span>
        </div>
        <div class="profile-grid" style="gap: 12px;">
            @if($dosen->avatar)
                <img src="{{ asset('storage/' . $dosen->avatar) }}" alt="{{ $dosen->name }}" style="width: 60px; height: 60px; border-radius: 8px; object-fit: cover; border: 2px solid #e2e8f0;">
            @else
                <div class="profile-avatar" style="width: 60px; height: 60px; font-size: 24px;">{{ strtoupper(substr($dosen->name, 0, 1)) }}</div>
            @endif
            <div class="profile-info">
                <h2 style="font-size: 15px; margin: 0 0 6px 0;">{{ $dosen->name }}</h2>
                <div class="profile-details" style="gap: 12px; display: flex; flex-wrap: wrap;">
                    <div class="profile-detail-item" style="flex: 1; min-width: 130px;">
                        <label style="font-size: 10px; margin: 0; display: block;">NIDN / NIP</label>
                        <p style="font-size: 12px; margin: 2px 0 0 0;">{{ $dosen->nidn ?? $dosen->nip ?? '-' }}</p>
                    </div>
                    <div class="profile-detail-item" style="flex: 1; min-width: 130px;">
                        <label style="font-size: 10px; margin: 0; display: block;">Fakultas</label>
                        <p style="font-size: 12px; margin: 2px 0 0 0;">{{ $dosen->faculty ?? '-' }}</p>
                    </div>
                    <div class="profile-detail-item" style="flex: 1; min-width: 130px;">
                        <label style="font-size: 10px; margin: 0; display: block;">Program Studi</label>
                        <p style="font-size: 12px; margin: 2px 0 0 0;">{{ $dosen->department ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid" style="margin-bottom: 12px; display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px;">
        <div class="stat-card" style="padding: 12px;">
            <h4 style="font-size: 11px; margin: 0 0 4px 0;">Mata Kuliah Diampu</h4>
            <div class="value" style="font-size: 22px;">{{ $totalMataKuliah }}</div>
        </div>
        <div class="stat-card" style="padding: 12px;">
            <h4 style="font-size: 11px; margin: 0 0 4px 0;">Total Kelas</h4>
            <div class="value" style="font-size: 22px;">{{ $totalKelas }}</div>
        </div>
        <div class="stat-card" style="padding: 12px;">
            <h4 style="font-size: 11px; margin: 0 0 4px 0;">Total Mahasiswa</h4>
            <div class="value" style="font-size: 22px;">{{ $totalMahasiswa }}</div>
        </div>
        <div class="stat-card" style="padding: 12px;">
            <h4 style="font-size: 11px; margin: 0 0 4px 0;">Tugas Aktif</h4>
            <div class="value" style="font-size: 22px;">{{ $activeTasks }}</div>
        </div>
    </div>

    <!-- ANNOUNCEMENTS SECTION - PADAT & RAPIH (Top Position) -->
    <div style="margin-top: 0; margin-bottom: 12px; background: white; border-radius: 12px; padding: 12px 16px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap;">
            <h4 style="margin: 0; font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: flex; align-items: center; gap: 6px;">
                <i class="fas fa-bullhorn" style="color: #f59e0b; font-size: 13px;"></i>
                Pengumuman
            </h4>
            <a href="/notifications" style="font-size: 11px; color: #3b82f6; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 4px; transition: all 0.2s ease;" onmouseover="this.style.color='#2563eb'" onmouseout="this.style.color='#3b82f6'">
                Lihat Semua <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
            </a>
        </div>

        @if(count($announcements) > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 8px;">
                @foreach($announcements as $announcement)
                    <div onclick="showAnnouncementModal({{ $announcement->id }}, '{{ addslashes($announcement->title) }}', '{{ addslashes($announcement->content) }}', '{{ $announcement->start_date->format('d M Y') }}', '{{ optional($announcement->end_date)->format('d M Y') ?? 'Berlaku terus' }}', '{{ $announcement->category }}', '{{ $announcement->target_role }}', {{ $announcement->is_important ? 'true' : 'false' }})" style="background: white; border: 1px solid #e2e8f0; border-left: 3px solid {{ $announcement->is_important ? '#ef4444' : '#f59e0b' }}; border-radius: 8px; padding: 10px; cursor: pointer; transition: all 0.2s ease; min-height: 90px; display: flex; flex-direction: column; justify-content: space-between;" onmouseover="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'; this.style.transform='translateY(-2px)';" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)';">
                        <div>
                            <h5 style="margin: 0; font-size: 11px; font-weight: 700; color: #1e293b; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                @if($announcement->is_important)
                                    <span style="color: #ef4444; margin-right: 2px;">★</span>
                                @endif
                                {{ $announcement->title }}
                            </h5>
                            <span style="font-size: 9px; color: white; background: #f59e0b; padding: 2px 6px; border-radius: 3px; display: inline-block; margin-top: 4px;">
                                {{ substr($announcement->category, 0, 8) }}
                            </span>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 4px;">
                            <span style="font-size: 8px; color: #64748b;">
                                {{ $announcement->start_date->format('d M') }}
                            </span>
                            <span style="background: {{ $announcement->target_role === 'all' ? '#dbeafe' : '#fce7f3' }}; padding: 1px 4px; border-radius: 3px; font-size: 8px; font-weight: 600; color: {{ $announcement->target_role === 'all' ? '#1e40af' : '#831843' }};">
                                {{ $announcement->target_role === 'all' ? 'Semua' : 'Dosen' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p style="margin: 0; font-size: 11px; color: #94a3b8; text-align: center; padding: 8px;">
                <i class="fas fa-bell-slash" style="margin-right: 4px;"></i> Belum ada pengumuman
            </p>
        @endif
    </div>

    <!-- Announcement Detail Modal -->
    <div id="announcementModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 999; align-items: center; justify-content: center;" onclick="if(event.target === this) closeAnnouncementModal();">
        <div style="background: white; border-radius: 12px; width: 90%; max-width: 450px; max-height: 80vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
            <div style="padding: 16px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: start; gap: 12px;">
                <div style="flex: 1;">
                    <h3 id="modalTitle" style="margin: 0; font-size: 16px; font-weight: 700; color: #1e293b;"></h3>
                    <span id="modalCategory" style="font-size: 10px; color: white; background: #f59e0b; padding: 2px 6px; border-radius: 3px; display: inline-block; margin-top: 6px;"></span>
                </div>
                <button onclick="closeAnnouncementModal()" style="background: none; border: none; font-size: 20px; color: #64748b; cursor: pointer; padding: 0; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;" onmouseover="this.style.background='#f1f5f9'; this.style.borderRadius='6px';" onmouseout="this.style.background='none';">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div style="padding: 16px;">
                <div style="display: grid; gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 10px; font-size: 12px; color: #64748b;">
                        <i class="fas fa-calendar" style="color: #f59e0b; width: 16px;"></i>
                        <span id="modalDates"></span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; font-size: 12px;">
                        <i class="fas fa-users" style="color: #3b82f6; width: 16px;"></i>
                        <span id="modalRole" style="background: #dbeafe; color: #1e40af; padding: 4px 8px; border-radius: 4px; font-weight: 600; font-size: 11px;"></span>
                    </div>
                    <div style="padding: 12px; background: #f8fafc; border-radius: 8px; border-left: 3px solid #3b82f6;">
                        <p id="modalContent" style="margin: 0; font-size: 13px; color: #475569; line-height: 1.6;"></p>
                    </div>
                </div>
            </div>
            <div style="padding: 12px 16px; border-top: 1px solid #e2e8f0; display: flex; gap: 8px;">
                <button onclick="closeAnnouncementModal()" style="flex: 1; padding: 8px; background: #e2e8f0; color: #1e293b; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='#cbd5e1'" onmouseout="this.style.background='#e2e8f0';">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card" style="margin-bottom: 12px; padding: 12px;">
        <div class="card-title" style="margin-bottom: 8px; font-size: 14px;">
            <i class="fas fa-bolt"></i>
            <span>Quick Actions</span>
        </div>
        <div class="actions-grid" style="gap: 8px;">
            <a href="{{ route('dosen.tasks.create') }}" class="btn btn-primary" style="padding: 8px 12px; font-size: 12px; color: #ffffff; font-weight: 600;">
                <i class="fas fa-plus-circle" style="color: #ffffff; margin-right: 6px;"></i>
                <span>Tambah Tugas</span>
            </a>
            <a href="{{ route('dosen.messages.create') }}" class="btn btn-info" style="padding: 8px 12px; font-size: 12px; color: #ffffff; font-weight: 600;">
                <i class="fas fa-envelope" style="color: #ffffff; margin-right: 6px;"></i>
                <span>Kirim Pengumuman</span>
            </a>
            <a href="{{ route('dosen.notifications.create') }}" class="btn btn-warning" style="padding: 8px 12px; font-size: 12px; color: #ffffff; font-weight: 600;">
                <i class="fas fa-bell" style="color: #ffffff; margin-right: 6px;"></i>
                <span>Kirim Notifikasi</span>
            </a>
        </div>
    </div>

    <!-- Kalender Penanda -->
    <div class="card" style="margin-bottom: 12px; padding: 12px;">
        <div class="card-title" style="margin-bottom: 12px; font-size: 14px;">
            <i class="fas fa-calendar-alt"></i>
            <span>Kalender Kegiatan</span>
        </div>
        <button onclick="openDosenCalendarModal()" style="padding: 8px 14px; background: linear-gradient(135deg, #10b981, #34d399); color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 12px; display: flex; align-items: center; gap: 6px; margin-bottom: 12px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
            <i class="fas fa-plus"></i>
            Tambah Penanda
        </button>
        <div id="dosenCalendarContainer"></div>
    </div>

    <!-- Mata Kuliah -->
    <div class="card" style="margin-bottom: 12px; padding: 12px;">
        <div class="card-title" style="margin-bottom: 8px; font-size: 14px;">
            <i class="fas fa-book"></i>
            <span>Mata Kuliah Yang Diajar</span>
        </div>
        @if($courses->count() > 0)
            <div class="table-container">
                <table style="font-size: 12px;">
                    <thead>
                        <tr style="font-size: 11px;">
                            <th>Kode</th>
                            <th>Nama Mata Kuliah</th>
                            <th style="text-align: center;">Kelas</th>
                            <th style="text-align: center;">Mahasiswa</th>
                            <th style="text-align: center;">SKS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                            <tr style="padding: 8px;">
                                <td style="padding: 8px;"><strong style="color: #3b82f6;">{{ $course->code }}</strong></td>
                                <td style="padding: 8px;">{{ $course->name }}</td>
                                <td style="text-align: center; padding: 8px;"><span class="badge badge-blue">{{ $course->class_type ?? 'R' }}</span></td>
                                <td style="text-align: center; padding: 8px;">{{ $course->student_count ?? 0 }}</td>
                                <td style="text-align: center; padding: 8px;">{{ $course->credits }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state" style="padding: 20px; text-align: center;">
                <i class="fas fa-book"></i>
                <p>Belum ada mata kuliah yang diampu</p>
            </div>
        @endif
    </div>

    <!-- Jadwal Hari Ini -->
    <div class="card" style="margin-bottom: 12px; padding: 12px;">
        <div class="card-title" style="margin-bottom: 8px; font-size: 14px;">
            <i class="fas fa-calendar-day"></i>
            <span>Jadwal Mengajar Hari Ini</span>
        </div>
        @if($todaySchedules->count() > 0)
            @foreach($todaySchedules as $schedule)
                @php
                    $now = \Carbon\Carbon::now();
                    $startTime = \Carbon\Carbon::createFromFormat('H:i:s', $schedule->start_time);
                    $endTime = \Carbon\Carbon::createFromFormat('H:i:s', $schedule->end_time);
                    $status = $now < $startTime ? 'Akan berjalan' : ($now > $endTime ? 'Selesai' : 'Sedang berjalan');
                    $statusColor = $now < $startTime ? '#fbbf24' : ($now > $endTime ? '#86efac' : '#f87171');
                @endphp
                <div class="item-box" style="border-left-color: {{ $statusColor }}; margin-bottom: 8px; padding: 10px;">
                    <div class="item-header" style="gap: 12px;">
                        <div style="flex: 1;">
                            <div class="item-title" style="font-size: 13px; margin: 0 0 2px 0;">{{ $schedule->course->name }}</div>
                            <div class="item-subtitle" style="font-size: 11px; margin: 0;">{{ $schedule->course->code }} - {{ $schedule->class_name }}</div>
                        </div>
                        <div style="display: flex; gap: 6px; flex-shrink: 0;">
                            <span class="badge badge-blue" style="font-size: 10px; padding: 4px 6px;">{{ $schedule->class_name }}</span>
                            <span class="badge" style="background: {{ $statusColor }}20; color: {{ $statusColor }}; font-size: 10px; padding: 4px 6px;">{{ $status }}</span>
                        </div>
                    </div>
                    <div class="item-meta" style="font-size: 11px; gap: 12px; margin-top: 4px;">
                        <span><i class="fas fa-clock"></i>{{ $schedule->start_time }} - {{ $schedule->end_time }}</span>
                        <span><i class="fas fa-door-open"></i>{{ $schedule->room }}</span>
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-state" style="padding: 20px; text-align: center;">
                <i class="fas fa-calendar-check"></i>
                <p>Tidak ada jadwal mengajar hari ini</p>
            </div>
        @endif
    </div>

    <!-- Tugas -->
    <div class="card" style="margin-bottom: 12px; padding: 12px;">
        <div class="card-header" style="margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
            <div class="card-title" style="font-size: 14px; margin: 0;">
                <i class="fas fa-tasks"></i>
                <span>Tugas & Penugasan</span>
            </div>
            <a href="{{ route('dosen.tasks.create') }}" class="btn btn-primary btn-sm" style="padding: 6px 10px; font-size: 11px; color: #ffffff; font-weight: 600;">
                <i class="fas fa-plus" style="color: #ffffff; margin-right: 4px;"></i>
                <span>Tambah</span>
            </a>
        </div>
        @if($recentTasks->count() > 0)
            @foreach($recentTasks as $task)
                <div class="item-box" style="border-left-color: #f59e0b; margin-bottom: 8px; padding: 10px;">
                    <div class="item-header" style="gap: 12px;">
                        <div style="flex: 1;">
                            <div class="item-title" style="font-size: 13px; margin: 0 0 2px 0;">{{ $task->title }}</div>
                            <div class="item-subtitle" style="font-size: 11px; margin: 0;">{{ $task->course->name }}</div>
                            <div class="item-meta" style="margin-top: 3px; font-size: 10px;">
                                <span><i class="fas fa-calendar"></i>Deadline: {{ $task->deadline->format('d M Y') }}</span>
                            </div>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-end; flex-shrink: 0;">
                            <span class="badge badge-yellow" style="font-size: 10px;">{{ $task->status }}</span>
                            <div style="display: flex; gap: 4px;">
                                <a href="{{ route('dosen.tasks.edit', $task->id) }}" class="btn btn-primary btn-sm" style="padding: 4px 6px; font-size: 10px; color: #ffffff; font-weight: 600;">
                                    <i class="fas fa-edit" style="color: #ffffff;"></i>
                                </a>
                                <form action="{{ route('dosen.tasks.destroy', $task->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin menghapus tugas ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 6px; font-size: 10px; color: #ffffff; font-weight: 600;">
                                        <i class="fas fa-trash" style="color: #ffffff;"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-state" style="padding: 20px; text-align: center;">
                <i class="fas fa-inbox"></i>
                <p>Belum ada tugas</p>
            </div>
        @endif
    </div>

    <!-- Pesan -->
    <div class="card" style="margin-bottom: 12px; padding: 12px;">
        <div class="card-header" style="margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
            <div class="card-title" style="font-size: 14px; margin: 0;">
                <i class="fas fa-envelope"></i>
                <span>Pesan dari Mahasiswa</span>
            </div>
            <a href="{{ route('dosen.messages.create') }}" class="btn btn-primary btn-sm" style="padding: 6px 10px; font-size: 11px; color: #ffffff; font-weight: 600;">
                <i class="fas fa-paper-plane" style="color: #ffffff; margin-right: 4px;"></i>
                <span>Kirim</span>
            </a>
        </div>
        @if($messages->count() > 0)
            @foreach($messages as $msg)
                <div class="item-box" style="border-left-color: #8b5cf6; margin-bottom: 8px; padding: 10px;">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 12px;">
                        <div style="flex: 1;">
                            <div style="font-size: 12px; font-weight: 600; color: #0f172a; margin-bottom: 2px; transition: color 0.3s ease;">
                                {{ $msg->recipient_id ?? 'Pengumuman' }}
                            </div>
                            <div style="font-size: 12px; color: #475569; line-height: 1.4; transition: color 0.3s ease;">
                                {{ Str::limit($msg->message, 100) }}
                            </div>
                        </div>
                        <span style="font-size: 10px; color: #94a3b8; transition: color 0.3s ease; white-space: nowrap;">{{ $msg->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-state" style="padding: 20px; text-align: center;">
                <i class="fas fa-comments"></i>
                <p>Belum ada pesan</p>
            </div>
        @endif
    </div>

    <!-- Notifikasi -->
    <div class="card" style="margin-bottom: 12px; padding: 12px;">
        <div class="card-header" style="margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
            <div class="card-title" style="font-size: 14px; margin: 0;">
                <i class="fas fa-bell"></i>
                <span>Notifikasi & Pengumuman</span>
            </div>
            <a href="{{ route('dosen.notifications.create') }}" class="btn btn-warning btn-sm" style="padding: 6px 10px; font-size: 11px; color: #ffffff; font-weight: 600;">
                <i class="fas fa-plus" style="color: #ffffff; margin-right: 4px;"></i>
                <span>Buat</span>
            </a>
        </div>
        @if($notifications->count() > 0)
            @foreach($notifications as $notif)
                <div class="item-box" style="border-left-color: #3b82f6; margin-bottom: 8px; padding: 10px;">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 12px;">
                        <div style="flex: 1;">
                            <div style="font-size: 12px; font-weight: 600; color: #0f172a; margin-bottom: 4px; transition: color 0.3s ease;">
                                {{ $notif->content }}
                            </div>
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px; flex-shrink: 0;">
                            <span class="badge badge-blue" style="font-size: 10px;">{{ $notif->sent_count }} Terkirim</span>
                            <span style="font-size: 10px; color: #94a3b8; transition: color 0.3s ease;">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-state" style="padding: 20px; text-align: center;">
                <i class="fas fa-bell"></i>
                <p>Belum ada notifikasi</p>
            </div>
        @endif
    </div>



    <!-- Statistik -->
    <div class="card" style="margin-bottom: 12px; padding: 12px;">
        <div class="card-title" style="margin-bottom: 8px; font-size: 14px;">
            <i class="fas fa-chart-line"></i>
            <span>Statistik Mengajar</span>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; margin-bottom: 12px;">
            <div style="text-align: center; padding: 12px; background: linear-gradient(135deg, #f0f9ff, #e0f2fe); border-radius: 8px;">
                <h3 style="font-size: 22px; color: #3b82f6; font-weight: 800; margin: 0 0 2px 0;">{{ $totalKelas }}</h3>
                <p style="color: #64748b; font-weight: 600; margin: 0; font-size: 11px;">Kelas</p>
            </div>
            <div style="text-align: center; padding: 12px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 8px;">
                <h3 style="font-size: 22px; color: #f59e0b; font-weight: 800; margin: 0 0 2px 0;">{{ $totalMahasiswa }}</h3>
                <p style="color: #64748b; font-weight: 600; margin: 0; font-size: 11px;">Mahasiswa</p>
            </div>
        </div>

        <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
            <h4 style="font-size: 13px; font-weight: 700; color: #0f172a; margin: 0 0 10px 0;">
                Grafik Kehadiran (8 Minggu)
            </h4>
            <canvas id="attendanceChart" style="max-height: 200px;"></canvas>
        </div>
    </div>

    <!-- Footer Info -->
    <div style="text-align: center; padding: 12px 0; color: #94a3b8; font-size: 11px;">
        <p style="margin: 0;">© 2025 Mini Siakad - Sistem Informasi Akademik</p>
        <p style="margin: 2px 0 0 0;">Universitas Contoh Indonesia</p>
    </div>

    <!-- Include Calendar Event Modal -->
    @include('components.calendar-event-modal')

    <!-- Dosen Calendar Modal -->
    <div class="modal-overlay" id="dosenCalendarModal" style="display: none !important; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 999; align-items: center; justify-content: center;">
        <div class="modal-content" style="background: white; border-radius: 12px; width: 90%; max-width: 500px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); padding: 0; animation: slideUp 0.3s ease;">
            <div style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 8px; justify-content: space-between; width: 100%;">
                    <button class="calendar-nav-btn" onclick="previousDosenMonth()" style="background: none; border: none; color: #3b82f6; cursor: pointer; font-size: 18px; padding: 8px 12px; border-radius: 6px; transition: all 0.2s ease;">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <h3 id="dosenMonthYear" style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0; flex: 1; text-align: center;"></h3>
                    <button class="calendar-nav-btn" onclick="nextDosenMonth()" style="background: none; border: none; color: #3b82f6; cursor: pointer; font-size: 18px; padding: 8px 12px; border-radius: 6px; transition: all 0.2s ease;">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                <button class="modal-close" onclick="closeDosenCalendarModal()" style="background: none; border: none; font-size: 20px; color: #64748b; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div id="dosenCalendarGrid"></div>

            <div style="padding: 12px 20px; border-top: 1px solid #e2e8f0; max-height: 150px; overflow-y: auto;">
                <div id="dosenMarkedDatesList"></div>
            </div>

            <div style="padding: 14px 20px; border-top: 1px solid #e2e8f0;">
                <h4 style="margin: 0 0 10px 0; font-size: 13px; color: #1e293b; font-weight: 600;">Tambah Penanda</h4>
                
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <input type="date" id="dosenMarkDate" style="padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px; font-family: 'Inter', sans-serif; font-size: 12px;">
                    
                    <input type="text" id="dosenMarkTitle" placeholder="Judul penanda" style="padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px; font-family: 'Inter', sans-serif; font-size: 12px;">
                    
                    <textarea id="dosenMarkDesc" placeholder="Deskripsi (opsional)" style="padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px; font-family: 'Inter', sans-serif; font-size: 12px; resize: vertical; min-height: 50px;"></textarea>
                    
                    <select id="dosenMarkType" style="padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px; font-family: 'Inter', sans-serif; font-size: 12px;">
                        <option value="assignment">Tugas</option>
                        <option value="exam">Ujian</option>
                        <option value="meeting">Pertemuan</option>
                        <option value="deadline">Deadline</option>
                        <option value="other">Lainnya</option>
                    </select>

                    <div style="display: flex; gap: 6px;">
                        <button class="dosen-color-option selected" onclick="selectDosenColor(this, '#3b82f6')" style="width: 28px; height: 28px; background: #3b82f6; border: 2px solid transparent; border-radius: 4px; cursor: pointer; transition: all 0.2s ease; flex-shrink: 0;"></button>
                        <button class="dosen-color-option" onclick="selectDosenColor(this, '#ef4444')" style="width: 28px; height: 28px; background: #ef4444; border: 2px solid transparent; border-radius: 4px; cursor: pointer; transition: all 0.2s ease; flex-shrink: 0;"></button>
                        <button class="dosen-color-option" onclick="selectDosenColor(this, '#10b981')" style="width: 28px; height: 28px; background: #10b981; border: 2px solid transparent; border-radius: 4px; cursor: pointer; transition: all 0.2s ease; flex-shrink: 0;"></button>
                        <button class="dosen-color-option" onclick="selectDosenColor(this, '#f59e0b')" style="width: 28px; height: 28px; background: #f59e0b; border: 2px solid transparent; border-radius: 4px; cursor: pointer; transition: all 0.2s ease; flex-shrink: 0;"></button>
                        <button class="dosen-color-option" onclick="selectDosenColor(this, '#8b5cf6')" style="width: 28px; height: 28px; background: #8b5cf6; border: 2px solid transparent; border-radius: 4px; cursor: pointer; transition: all 0.2s ease; flex-shrink: 0;"></button>
                    </div>

                    <button onclick="saveDosenMark()" style="padding: 8px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 12px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">Simpan Penanda</button>
                </div>
            </div>
        </div>
    </div>



    @push('scripts')
        <script>
            // Announcement Modal Functions
            function showAnnouncementModal(id, title, content, startDate, endDate, category, role, isImportant) {
                const modal = document.getElementById('announcementModal');
                document.getElementById('modalTitle').textContent = title;
                document.getElementById('modalCategory').textContent = category;
                document.getElementById('modalContent').textContent = content;
                document.getElementById('modalDates').textContent = startDate + (endDate !== 'Berlaku terus' ? ' sampai ' + endDate : ' (Berlaku terus)');
                document.getElementById('modalRole').textContent = role === 'all' ? '👥 Untuk Semua' : '👨‍🏫 Untuk Dosen';
                modal.style.display = 'flex';
            }

            function closeAnnouncementModal() {
                const modal = document.getElementById('announcementModal');
                modal.style.display = 'none';
            }

            // Close modal on ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeAnnouncementModal();
            });

            // Chart.js Configuration
            const ctx = document.getElementById('attendanceChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4', 'Minggu 5', 'Minggu 6', 'Minggu 7', 'Minggu 8'],
                        datasets: [{
                            label: 'Rata-rata Kehadiran (%)',
                            data: [95, 92, 94, 91, 93, 96, 94, 95],
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 5,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 7,
                            pointHoverBackgroundColor: '#3b82f6',
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 13,
                                        weight: '600'
                                    },
                                    color: '#475569',
                                    padding: 16,
                                    usePointStyle: true,
                                    pointStyle: 'circle'
                                }
                            },
                            tooltip: {
                                backgroundColor: '#1e293b',
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                padding: 12,
                                cornerRadius: 8,
                                displayColors: false,
                                callbacks: {
                                    label: function(context) {
                                        return 'Kehadiran: ' + context.parsed.y + '%';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    font: {
                                        size: 12,
                                        weight: '500'
                                    },
                                    color: '#64748b',
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                },
                                grid: {
                                    color: '#e2e8f0',
                                    drawBorder: false
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        size: 12,
                                        weight: '500'
                                    },
                                    color: '#64748b'
                                },
                                grid: {
                                    display: false,
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            }

            // Dosen Calendar Modal
            let dosenCurrentDate = new Date();
            let dosenSelectedColor = '#3b82f6';
            let dosenMarkedDates = [];

            function openDosenCalendarModal() {
                console.log('Opening dosen calendar modal, loading marked dates...');
                dosenMarkedDates = [];
                loadDosenMarkedDates().then((data) => {
                    console.log('Dosen marked dates loaded:', dosenMarkedDates);
                    renderDosenCalendar();
                    renderDosenMarkedDatesList();
                    const modal = document.getElementById('dosenCalendarModal');
                    modal.style.setProperty('display', 'flex', 'important');
                }).catch(error => {
                    console.error('Error loading marked dates in modal:', error);
                    alert('Terjadi kesalahan saat memuat penanda. Cek browser console.');
                    const modal = document.getElementById('dosenCalendarModal');
                    modal.style.setProperty('display', 'flex', 'important');
                });
            }

            function closeDosenCalendarModal() {
                const modal = document.getElementById('dosenCalendarModal');
                modal.style.setProperty('display', 'none', 'important');
            }

            function previousDosenMonth() {
                dosenCurrentDate.setMonth(dosenCurrentDate.getMonth() - 1);
                renderDosenCalendar();
            }

            function nextDosenMonth() {
                dosenCurrentDate.setMonth(dosenCurrentDate.getMonth() + 1);
                renderDosenCalendar();
            }

            function renderDosenCalendar() {
                const year = dosenCurrentDate.getFullYear();
                const month = dosenCurrentDate.getMonth();
                
                document.getElementById('dosenMonthYear').textContent = 
                    new Date(year, month).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });

                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);
                const daysInMonth = lastDay.getDate();
                const startingDayOfWeek = firstDay.getDay();

                let calendarHtml = '<div class="calendar-grid" style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; padding: 12px;">';
                
                const days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
                days.forEach(day => {
                    calendarHtml += `<div style="text-align: center; font-weight: 600; color: #64748b; padding: 8px; font-size: 11px;">${day}</div>`;
                });

                for (let i = startingDayOfWeek - 1; i >= 0; i--) {
                    const prevDate = new Date(year, month, -i);
                    calendarHtml += `<div style="text-align: center; padding: 8px; color: #cbd5e1; font-size: 12px;">${prevDate.getDate()}</div>`;
                }

                const today = new Date();
                for (let day = 1; day <= daysInMonth; day++) {
                    const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                    const isToday = today.getFullYear() === year && today.getMonth() === month && today.getDate() === day;
                    const markedEvents = dosenMarkedDates.filter(md => md.date === dateStr);
                    
                    if (markedEvents.length > 0) {
                        const primaryEvent = markedEvents[0];
                        let dotIndicator = '';
                        if (markedEvents.length > 1) {
                            dotIndicator = `<div style="font-size: 10px; letter-spacing: 2px;">•••</div>`;
                        }
                        calendarHtml += `
                            <div onclick="selectDosenDate('${dateStr}')" style="
                                text-align: center; 
                                padding: 8px; 
                                border-radius: 6px; 
                                cursor: pointer;
                                font-weight: 600; 
                                font-size: 12px;
                                background-color: ${primaryEvent.color};
                                color: white;
                                border: 2px solid ${primaryEvent.color};
                                transition: all 0.2s ease;
                            " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                ${day}
                                ${dotIndicator}
                            </div>`;
                    } else if (isToday) {
                        calendarHtml += `
                            <div onclick="selectDosenDate('${dateStr}')" style="
                                text-align: center; 
                                padding: 8px; 
                                border-radius: 6px; 
                                cursor: pointer;
                                font-weight: 600; 
                                font-size: 12px;
                                background: linear-gradient(135deg, #3b82f6, #60a5fa);
                                color: white;
                                border: 2px solid #3b82f6;
                                transition: all 0.2s ease;
                            " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                ${day}
                            </div>`;
                    } else {
                        calendarHtml += `
                            <div onclick="selectDosenDate('${dateStr}')" style="
                                text-align: center; 
                                padding: 8px; 
                                border-radius: 6px; 
                                cursor: pointer;
                                font-size: 12px;
                                border: 1px solid #e2e8f0;
                                background: white;
                                transition: all 0.2s ease;
                            " onmouseover="this.style.background='#f1f5f9'; this.style.borderColor='#3b82f6'" onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'">
                                ${day}
                            </div>`;
                    }
                }

                const remainingDays = 42 - (startingDayOfWeek - 1 + daysInMonth);
                for (let day = 1; day <= remainingDays; day++) {
                    calendarHtml += `<div style="text-align: center; padding: 8px; color: #cbd5e1; font-size: 12px;">${day}</div>`;
                }

                calendarHtml += '</div>';
                document.getElementById('dosenCalendarGrid').innerHTML = calendarHtml;
            }

            function selectDosenDate(dateStr) {
                document.getElementById('dosenMarkDate').value = dateStr;
            }

            function selectDosenColor(element, color) {
                document.querySelectorAll('.dosen-color-option').forEach(el => {
                    el.classList.remove('selected');
                });
                element.classList.add('selected');
                dosenSelectedColor = color;
            }

            function saveDosenMark() {
                const date = document.getElementById('dosenMarkDate').value;
                const title = document.getElementById('dosenMarkTitle').value;
                const description = document.getElementById('dosenMarkDesc').value;
                const type = document.getElementById('dosenMarkType').value;

                console.log('Saving mark:', { date, title, description, type, color: dosenSelectedColor });

                if (!date || !title) {
                    alert('Tanggal dan judul harus diisi!');
                    return;
                }

                const eventData = {
                    id: 'event_' + Date.now(),
                    title: title,
                    description: description,
                    date: date,
                    time: '00:00',
                    type: type,
                    color: dosenSelectedColor,
                    createdBy: 'dosen',
                    timestamp: new Date().toISOString()
                };

                saveDosenEventToFirestore(eventData)
                    .then(result => {
                        console.log('Mark saved successfully:', result);
                        alert('Penanda berhasil ditambahkan!');
                        document.getElementById('dosenMarkDate').value = '';
                        document.getElementById('dosenMarkTitle').value = '';
                        document.getElementById('dosenMarkDesc').value = '';
                        dosenSelectedColor = '#3b82f6';
                        loadDosenMarkedDates().then(() => {
                            renderDosenCalendar();
                            renderDosenMarkedDatesList();
                        });
                    })
                    .catch(error => {
                        console.error('Error saving mark:', error);
                        alert('Gagal menyimpan penanda: ' + error.message);
                    });
            }

            function saveDosenEventToFirestore(eventData) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                
                if (!csrfToken) {
                    throw new Error('CSRF token not found');
                }

                console.log('Sending to API:', eventData);

                return fetch('/api/calendar/events', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(eventData),
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('API Response:', response);
                    if (!response.ok) {
                        throw new Error(`HTTP Error: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('API Data:', data);
                    if (data.success) {
                        return data.data;
                    } else {
                        throw new Error(data.message || 'Failed to save event');
                    }
                });
            }

            function loadDosenMarkedDates() {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                
                console.log('loadDosenMarkedDates called - fetching /api/calendar/events from Firestore');
                
                return fetch('/api/calendar/events', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || '',
                        'Accept': 'application/json'
                    },
                    credentials: 'include'
                })
                .then(response => {
                    console.log('Response from /api/calendar:', response.status, response.statusText);
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('✓ Firestore API Response data:', data);
                    if (data.success && data.data) {
                        console.log('Found data.data (success format):', data.data);
                        dosenMarkedDates = Array.isArray(data.data) ? data.data : [];
                    } else if (Array.isArray(data)) {
                        console.log('Direct array response:', data);
                        dosenMarkedDates = data;
                    } else if (data.data && Array.isArray(data.data)) {
                        console.log('Found nested data.data:', data.data);
                        dosenMarkedDates = data.data;
                    } else {
                        console.warn('Unexpected response format:', data);
                        dosenMarkedDates = [];
                    }
                    console.log('✓ Marked dates loaded from Firestore. Total:', dosenMarkedDates.length);
                    return dosenMarkedDates;
                })
                .catch(error => {
                    console.error('✗ Error loading from Firestore:', error);
                    dosenMarkedDates = [];
                    return [];
                });
            }

            function renderDosenMarkedDatesList() {
                const year = dosenCurrentDate.getFullYear();
                const month = dosenCurrentDate.getMonth();
                const monthMarked = dosenMarkedDates.filter(md => {
                    const mdDate = new Date(md.date);
                    return mdDate.getFullYear() === year && mdDate.getMonth() === month;
                });

                let html = '';
                if (monthMarked.length === 0) {
                    html = '<p style="text-align: center; color: #cbd5e1; font-size: 12px; margin: 12px 0;">Tidak ada penanda bulan ini</p>';
                } else {
                    monthMarked.forEach(md => {
                        html += `
                            <div style="
                                padding: 10px;
                                background: #f8fafc;
                                border-radius: 6px;
                                margin-bottom: 6px;
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                                border-left: 4px solid ${md.color};
                            ">
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; font-size: 12px; color: #1e293b;">${md.title}</div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">${new Date(md.date).toLocaleDateString('id-ID')}</div>
                                </div>
                                <button onclick="deleteDosenMark('${md.id}')" style="
                                    background: none;
                                    border: none;
                                    color: #ef4444;
                                    cursor: pointer;
                                    padding: 4px 8px;
                                    font-size: 12px;
                                    transition: all 0.2s ease;
                                " onmouseover="this.style.background='#fee2e2'; this.style.borderRadius='4px'" onmouseout="this.style.background='none'">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        `;
                    });
                }
                document.getElementById('dosenMarkedDatesList').innerHTML = html;
            }

            function deleteDosenMark(id) {
                if (confirm('Hapus penanda ini?')) {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                    console.log('🗑️ Deleting dosen mark with id:', id);
                    console.log('CSRF Token:', csrfToken ? 'Present' : 'Missing');
                    
                    fetch(`/api/calendar/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken || '',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        credentials: 'include'
                    })
                    .then(response => {
                        console.log('📨 Delete response status:', response.status, response.statusText);
                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('✅ Delete response data:', data);
                        if (data.success) {
                            console.log('✓ Penanda berhasil dihapus dari Firestore');
                            loadDosenMarkedDates().then(() => {
                                console.log('✓ Dosen marked dates reloaded after delete');
                                renderDosenCalendar();
                                renderDosenMarkedDatesList();
                            });
                            alert('Penanda berhasil dihapus');
                        } else {
                            throw new Error(data.message || 'Delete returned success=false');
                        }
                    })
                    .catch(error => {
                        console.error('❌ Delete error:', error.message);
                        console.error('Full error:', error);
                        alert('❌ Terjadi kesalahan: ' + error.message);
                    });
                }
            }

            document.getElementById('dosenCalendarModal')?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeDosenCalendarModal();
                }
            });

            window.addEventListener('load', function() {
                // Initialize calendar when page loads
            });
        </script>

        <style>
            /* Announcement Modal Dark Mode */
            html.dark-mode #announcementModal {
                background: rgba(0, 0, 0, 0.7) !important;
            }

            html.dark-mode #announcementModal > div {
                background: #1e293b !important;
            }

            html.dark-mode #announcementModal h3 {
                color: #f1f5f9 !important;
            }

            html.dark-mode #announcementModal p {
                color: #cbd5e1 !important;
            }

            html.dark-mode #announcementModal div[style*="border-bottom"] {
                border-bottom-color: #334155 !important;
            }

            html.dark-mode #announcementModal div[style*="border-top"] {
                border-top-color: #334155 !important;
            }

            html.dark-mode #announcementModal div[style*="background: #f8fafc"] {
                background: #0f172a !important;
            }

            html.dark-mode #announcementModal button[style*="background: #e2e8f0"] {
                background: #334155 !important;
                color: #f1f5f9 !important;
            }

            html.dark-mode #announcementModal button[style*="background: #e2e8f0"]:hover {
                background: #475569 !important;
            }

            /* Announcements Section Dark Mode */
            html.dark-mode div[style*="margin-top: 0; margin-bottom: 12px; background: white"] {
                background: #1e293b !important;
                border-color: #334155 !important;
            }

            html.dark-mode div[style*="margin-top: 0; margin-bottom: 12px; background: white"] h4 {
                color: #cbd5e1 !important;
            }

            html.dark-mode div[style*="margin-top: 0; margin-bottom: 12px; background: white"] div[style*="border: 1px solid #e2e8f0"] {
                background: #0f172a !important;
                border-color: #334155 !important;
            }

            html.dark-mode div[style*="margin-top: 0; margin-bottom: 12px; background: white"] h5 {
                color: #f1f5f9 !important;
            }

            html.dark-mode div[style*="margin-top: 0; margin-bottom: 12px; background: white"] span[style*="color: #64748b"] {
                color: #94a3b8 !important;
            }

            html.dark-mode div[style*="margin-top: 0; margin-bottom: 12px; background: white"] p {
                color: #cbd5e1 !important;
            }

            /* ===== DARK MODE SUPPORT FOR DASHBOARD ===== */
            html.dark-mode {
                --text-primary: #f1f5f9;
                --text-secondary: #cbd5e1;
                --bg-card: #1e293b;
                --border-color: #334155;
                --bg-input: #0f172a;
            }

            html.dark-mode .page-header h1,
            html.dark-mode h1 {
                color: #f1f5f9 !important;
            }

            html.dark-mode .page-header p,
            html.dark-mode > div > p {
                color: #cbd5e1 !important;
            }

            html.dark-mode .card {
                background: #1e293b !important;
                border-color: #334155 !important;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
            }

            html.dark-mode .card-title {
                color: #f1f5f9 !important;
                border-bottom-color: #334155 !important;
            }

            html.dark-mode .card-title i {
                color: #60a5fa !important;
            }

            html.dark-mode .stat-card:nth-child(1) {
                background: linear-gradient(135deg, #2563eb, #3b82f6, #60a5fa) !important;
                box-shadow: 0 8px 24px rgba(59, 130, 246, 0.8), inset 0 1px 0 rgba(147, 197, 253, 0.6) !important;
                border: 1px solid rgba(96, 165, 250, 0.5) !important;
            }

            html.dark-mode .stat-card:nth-child(2) {
                background: linear-gradient(135deg, #059669, #10b981, #34d399) !important;
                box-shadow: 0 8px 24px rgba(16, 185, 129, 0.8), inset 0 1px 0 rgba(167, 243, 208, 0.6) !important;
                border: 1px solid rgba(52, 211, 153, 0.5) !important;
            }

            html.dark-mode .stat-card:nth-child(3) {
                background: linear-gradient(135deg, #d97706, #f59e0b, #fbbf24) !important;
                box-shadow: 0 8px 24px rgba(245, 158, 11, 0.8), inset 0 1px 0 rgba(253, 191, 36, 0.6) !important;
                border: 1px solid rgba(251, 191, 36, 0.5) !important;
            }

            html.dark-mode .stat-card:nth-child(4) {
                background: linear-gradient(135deg, #7c3aed, #8b5cf6, #a78bfa) !important;
                box-shadow: 0 8px 24px rgba(139, 92, 246, 0.8), inset 0 1px 0 rgba(196, 181, 253, 0.6) !important;
                border: 1px solid rgba(167, 139, 250, 0.5) !important;
            }

            html.dark-mode .stat-card h4,
            html.dark-mode .stat-card .value {
                color: #ffffff !important;
                text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
            }

            html.dark-mode .badge {
                background: var(--badge-bg, rgba(59, 130, 246, 0.3)) !important;
                color: var(--badge-color, #93c5fd) !important;
            }

            html.dark-mode .item-box {
                background: #0f172a !important;
                border-bottom-color: #334155 !important;
            }

            html.dark-mode .item-title,
            html.dark-mode .item-header > div > div:first-child {
                color: #f1f5f9 !important;
            }

            html.dark-mode .item-meta {
                color: #cbd5e1 !important;
            }

            html.dark-mode table thead {
                background: #0f172a !important;
            }

            html.dark-mode table thead th {
                color: #cbd5e1 !important;
            }

            html.dark-mode table tbody td {
                color: #f1f5f9 !important;
            }

            html.dark-mode .btn-primary {
                background: linear-gradient(135deg, #3b82f6, #60a5fa) !important;
                color: white !important;
            }

            html.dark-mode .profile-avatar {
                background: linear-gradient(135deg, #667eea, #764ba2) !important;
                color: white !important;
            }
        </style>
    @endpush
@endsection
