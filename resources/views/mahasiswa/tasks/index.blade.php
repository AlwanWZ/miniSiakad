@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
    <!-- Page Header with Stats -->
    <div class="page-header" style="margin-bottom: 32px;">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 24px;">
            <div>
                <h1 style="color: #0f172a; margin-bottom: 8px; transition: color 0.3s ease;">Tugas dari Dosen</h1>
                <p style="color: #64748b; font-size: 15px; margin: 0; transition: color 0.3s ease;">Kelola dan lihat tugas yang diberikan oleh dosen Anda</p>
            </div>
        </div>

        <!-- Quick Stats -->
        @php
            $totalTasks = $tasks->count();
            $openTasks = $tasks->where('status', 'open')->count();
            $closedTasks = $tasks->where('status', 'closed')->count();
            $upcomingTasks = $tasks->filter(function($t) { return !$t->deadline->isPast(); })->count();
        @endphp
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <div style="background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(59, 130, 246, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.3)'">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Total Tugas</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $totalTasks }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #10b981, #34d399); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(16, 185, 129, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.3)'">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Tugas Dibuka</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $openTasks }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(245, 158, 11, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(245, 158, 11, 0.3)'">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Akan Datang</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $upcomingTasks }}</div>
            </div>
            <div style="background: linear-gradient(135deg, #8b5cf6, #a78bfa); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3); transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(139, 92, 246, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(139, 92, 246, 0.3)'">
                <div style="font-size: 12px; opacity: 0.9; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Tugas Ditutup</div>
                <div style="font-size: 32px; font-weight: 800;">{{ $closedTasks }}</div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="card" style="margin-bottom: 32px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(34, 197, 94, 0.05)); border: 1px solid rgba(59, 130, 246, 0.2); border-radius: 12px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.08); transition: all 0.3s ease;">
        <div style="padding: 24px; border-bottom: 1px solid rgba(59, 130, 246, 0.15); transition: border-color 0.3s ease;">
            <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 16px 0; display: flex; align-items: center; gap: 10px; transition: color 0.3s ease;"><i class="fas fa-filter" style="color: #3b82f6;"></i> Filter & Pencarian</h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
                <!-- Search Input -->
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #0f172a; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;"><i class="fas fa-search" style="color: #3b82f6;"></i>Cari Tugas</label>
                    <div style="position: relative;">
                        <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #3b82f6;"></i>
                        <input type="text" id="searchInput" placeholder="Ketik judul atau deskripsi..." style="width: 100%; padding: 12px 12px 12px 36px; border: 2px solid #dbeafe; border-radius: 8px; font-size: 14px; background: #f0f9ff; color: #0f172a; transition: all 0.2s ease; font-weight: 500;" onmouseover="this.style.borderColor='#60a5fa'; this.style.background='#eff6ff'" onmouseout="this.style.borderColor='#dbeafe'; this.style.background='#f0f9ff'" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.15)'; this.style.background='#eff6ff'" onblur="this.style.borderColor='#dbeafe'; this.style.boxShadow='none'; this.style.background='#f0f9ff'">
                    </div>
                </div>

                <!-- Course Filter -->
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #0f172a; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;"><i class="fas fa-book" style="color: #10b981;"></i>Mata Kuliah</label>
                    <select id="filterCourse" style="width: 100%; padding: 12px 12px; border: 2px solid #d1fae5; border-radius: 8px; font-size: 14px; background: #f0fdf4; color: #0f172a; cursor: pointer; transition: all 0.2s ease; font-weight: 500;" onmouseover="this.style.borderColor='#6ee7b7'; this.style.background='#ecfdf5'" onmouseout="this.style.borderColor='#d1fae5'; this.style.background='#f0fdf4'" onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 3px rgba(16, 185, 129, 0.15)'; this.style.background='#ecfdf5'" onblur="this.style.borderColor='#d1fae5'; this.style.boxShadow='none'; this.style.background='#f0fdf4'">
                        <option value="">Semua Mata Kuliah ({{ $courses->count() }})</option>
                        @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #0f172a; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;"><i class="fas fa-tag" style="color: #f59e0b;"></i>Status</label>
                    <select id="filterStatus" style="width: 100%; padding: 12px 12px; border: 2px solid #fed7aa; border-radius: 8px; font-size: 14px; background: #fffbeb; color: #0f172a; cursor: pointer; transition: all 0.2s ease; font-weight: 500;" onmouseover="this.style.borderColor='#fcd34d'; this.style.background='#fef3c7'" onmouseout="this.style.borderColor='#fed7aa'; this.style.background='#fffbeb'" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.15)'; this.style.background='#fef3c7'" onblur="this.style.borderColor='#fed7aa'; this.style.boxShadow='none'; this.style.background='#fffbeb'">
                        <option value="">Semua Status</option>
                        <option value="open">Dibuka</option>
                        <option value="closed">Ditutup</option>
                    </select>
                </div>

                <!-- Sort -->
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #0f172a; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;"><i class="fas fa-arrow-down-up" style="color: #8b5cf6;"></i>Urutkan</label>
                    <select id="sortBy" style="width: 100%; padding: 12px 12px; border: 2px solid #e9d5ff; border-radius: 8px; font-size: 14px; background: #faf5ff; color: #0f172a; cursor: pointer; transition: all 0.2s ease; font-weight: 500;" onmouseover="this.style.borderColor='#d8b4fe'; this.style.background='#faf5ff'" onmouseout="this.style.borderColor='#e9d5ff'; this.style.background='#faf5ff'" onfocus="this.style.borderColor='#8b5cf6'; this.style.boxShadow='0 0 0 3px rgba(139, 92, 246, 0.15)'; this.style.background='#faf5ff'" onblur="this.style.borderColor='#e9d5ff'; this.style.boxShadow='none'; this.style.background='#faf5ff'">
                        <option value="newest">Terbaru</option>
                        <option value="oldest">Tertua</option>
                        <option value="deadline-soon">Deadline Terdekat</option>
                        <option value="deadline-far">Deadline Terjauh</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Active Filters Display -->
        <div id="activeFilters" style="padding: 16px 24px; display: none; background: linear-gradient(135deg, #eff6ff, #f0fdf4); border-bottom: 1px solid rgba(59, 130, 246, 0.15); border-radius: 0 0 12px 12px; transition: background 0.3s ease;">
            <span style="font-size: 13px; font-weight: 600; color: #0f172a;">Filter Aktif:</span>
            <span id="filterTags" style="margin-left: 12px;"></span>
        </div>
    </div>

    <!-- Tasks Grid -->
    @if($tasks->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 24px; margin-bottom: 40px;" id="tasksContainer">
            @foreach($tasks as $task)
                @php
                    $daysUntilDeadline = $task->deadline->diffInDays(now());
                    $isPast = $task->deadline->isPast();
                    $isSoon = $daysUntilDeadline <= 3 && !$isPast;
                    $deadlineColor = $isPast ? '#ef4444' : ($isSoon ? '#f59e0b' : '#3b82f6');
                @endphp
                <div class="task-card" data-course="{{ $task->course_id }}" data-status="{{ $task->status }}" data-deadline="{{ $task->deadline->timestamp }}" style="opacity: 1; transform: translateY(0); transition: all 0.3s ease;">
                    <div style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(59, 130, 246, 0.03)); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.2); height: 100%; display: flex; flex-direction: column; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 12px 28px rgba(59, 130, 246, 0.25)'; this.style.transform='translateY(-6px)'; this.style.background='linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(59, 130, 246, 0.08))'" onmouseout="this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.15)'; this.style.transform='translateY(0)'; this.style.background='linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(59, 130, 246, 0.03))'">
                        
                        <!-- Header Color Bar -->
                        <div style="height: 8px; background: linear-gradient(90deg, #3b82f6, #60a5fa, #3b82f6, #1e40af);"></div>

                        <!-- Card Content -->
                        <div style="padding: 24px; flex: 1; display: flex; flex-direction: column;">
                            <!-- Top Section with Badges -->
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px; gap: 8px;">
                                <span class="badge" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1e40af; padding: 8px 14px; border-radius: 8px; font-size: 11px; font-weight: 800; white-space: nowrap; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.3);">{{ $task->course->code }}</span>
                                <div style="display: flex; gap: 8px;">
                                    @if($task->status === 'open')
                        <span class="badge" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46; padding: 8px 14px; border-radius: 8px; font-size: 11px; font-weight: 800; display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.3);">
                            <i class="fas fa-check-circle"></i> Dibuka
                        </span>
                                    @else
                        <span class="badge" style="background: linear-gradient(135deg, #fee2e2, #fca5a5); color: #991b1b; padding: 8px 14px; border-radius: 8px; font-size: 11px; font-weight: 800; display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.3);">
                            <i class="fas fa-lock"></i> Ditutup
                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Title -->
                            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary, #0f172a); margin: 0 0 8px 0; line-height: 1.4; transition: color 0.3s ease;">{{ $task->title }}</h3>

                            <!-- Course Name -->
                            <p style="font-size: 13px; color: var(--text-secondary, #64748b); margin: 0 0 16px 0; transition: color 0.3s ease;">
                                <i class="fas fa-book" style="margin-right: 6px; color: #3b82f6;"></i>{{ $task->course->name }}
                            </p>

                            <!-- Description -->
                            <p style="font-size: 13px; color: var(--text-secondary, #64748b); margin: 0 0 16px 0; line-height: 1.5; flex: 1; transition: color 0.3s ease;">
                                {{ Str::limit($task->description, 80) }}
                            </p>

                            <!-- Deadline Section -->
                            <div style="padding: 14px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.08), rgba(34, 197, 94, 0.08)); border-radius: 10px; margin-bottom: 16px; border-left: 4px solid {{ $deadlineColor }}; transition: all 0.3s ease; border: 1px solid rgba(59, 130, 246, 0.15);" onmouseover="this.style.background='linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(34, 197, 94, 0.15))';" onmouseout="this.style.background='linear-gradient(135deg, rgba(59, 130, 246, 0.08), rgba(34, 197, 94, 0.08));'">
                                <div style="font-size: 11px; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;"><i class="fas fa-calendar" style="color: #3b82f6;"></i>Deadline</div>
                                <div style="font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">{{ $task->deadline->format('d M Y') }}</div>
                                <div style="font-size: 12px; color: {{ $deadlineColor }}; font-weight: 700; display: flex; align-items: center; gap: 4px;">
                                    @if($isPast)
                        <i class="fas fa-exclamation-triangle"></i> <span style="background: linear-gradient(135deg, #fee2e2, #fca5a5); padding: 2px 8px; border-radius: 4px; font-size: 11px;">Terlewat {{ abs($daysUntilDeadline) }} hari lalu</span>
                                    @elseif($isSoon)
                        <i class="fas fa-clock"></i> <span style="background: linear-gradient(135deg, #fef3c7, #fde68a); padding: 2px 8px; border-radius: 4px; font-size: 11px; color: #92400e;">{{ $daysUntilDeadline }} hari lagi</span>
                                    @else
                        <i class="fas fa-hourglass-end"></i> <span style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); padding: 2px 8px; border-radius: 4px; font-size: 11px; color: #1e40af;">{{ $daysUntilDeadline }} hari lagi</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div style="display: flex; gap: 8px; margin-top: auto;">
                                <a href="{{ route('mahasiswa.tasks.show', $task) }}" class="btn btn-primary" style="flex: 1; padding: 12px 16px; font-size: 13px; display: flex; align-items: center; justify-content: center; gap: 6px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; text-decoration: none; cursor: pointer; transition: all 0.3s ease; font-weight: 700; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);" onmouseover="this.style.boxShadow='0 8px 16px rgba(59, 130, 246, 0.5)'; this.style.transform='translateY(-2px)'; this.style.background='linear-gradient(135deg, #60a5fa, #3b82f6)'" onmouseout="this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.3)'; this.style.transform='translateY(0)'; this.style.background='linear-gradient(135deg, #3b82f6, #60a5fa)'">
                                    <i class="fas fa-eye" style="color: white;"></i> Lihat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="card" style="text-align: center; padding: 80px 40px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(34, 197, 94, 0.05)); border: 2px dashed rgba(59, 130, 246, 0.3); border-radius: 12px;">
            <i class="fas fa-inbox" style="font-size: 64px; background: linear-gradient(135deg, #3b82f6, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 24px; display: block;"></i>
            <h3 style="font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 12px;">Belum Ada Tugas</h3>
            <p style="font-size: 15px; color: #64748b; margin-bottom: 32px; max-width: 400px; margin-left: auto; margin-right: auto;">Dosen Anda belum memberikan tugas untuk kursus Anda. Periksa kembali nanti!</p>
        </div>
    @endif

<style>
    .badge {
        display: inline-block;
    }

    .task-card {
        animation: slideIn 0.4s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .task-card.hidden {
        display: none;
    }

    /* Smooth transitions for filter changes */
    .task-card {
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    /* ===== DARK MODE SUPPORT ===== */
    html.dark-mode {
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --bg-card: #1e293b;
        --border-color: #334155;
        --bg-input: #0f172a;
        --bg-deadline: #0f172a;
        --bg-filter-active: #1e293b;
    }

    /* Page Header Dark Mode */
    html.dark-mode .page-header h1 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .page-header p {
        color: #cbd5e1 !important;
    }

    /* Filter Card Dark Mode */
    html.dark-mode .card {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.5)) !important;
        border-color: #334155 !important;
    }

    /* Filter Header */
    html.dark-mode .card > div:first-child > h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .card > div:first-child > h3 i {
        color: #60a5fa !important;
    }

    /* Filter Labels */
    html.dark-mode .card label {
        color: #f1f5f9 !important;
    }

    html.dark-mode .card label i {
        color: #60a5fa !important;
    }

    /* Active Filters */
    html.dark-mode #activeFilters {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.9)) !important;
        border-color: #334155 !important;
    }

    html.dark-mode #activeFilters > span:first-child {
        color: #f1f5f9 !important;
    }

    /* Input Fields Dark Mode */
    html.dark-mode #searchInput,
    html.dark-mode #filterCourse,
    html.dark-mode #filterStatus,
    html.dark-mode #sortBy {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode #searchInput:hover,
    html.dark-mode #filterCourse:hover,
    html.dark-mode #filterStatus:hover,
    html.dark-mode #sortBy:hover {
        background: #1e293b !important;
        border-color: #475569 !important;
    }

    html.dark-mode #searchInput::placeholder,
    html.dark-mode #filterCourse::placeholder,
    html.dark-mode #filterStatus::placeholder,
    html.dark-mode #sortBy::placeholder {
        color: #94a3b8;
    }

    html.dark-mode #searchInput:focus,
    html.dark-mode #filterCourse:focus,
    html.dark-mode #filterStatus:focus,
    html.dark-mode #sortBy:focus {
        background: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3) !important;
    }

    /* Task Card Dark Mode */
    html.dark-mode .task-card > div {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.9)) !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5) !important;
        border-color: #334155 !important;
    }

    html.dark-mode .task-card > div:hover {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.98), rgba(59, 130, 246, 0.1)) !important;
        box-shadow: 0 12px 28px rgba(59, 130, 246, 0.35) !important;
    }

    html.dark-mode .task-card h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .task-card > div p {
        color: #cbd5e1 !important;
    }

    /* Task Card Icons */
    html.dark-mode .task-card i {
        color: #60a5fa !important;
    }

    /* Badges Dark Mode */
    html.dark-mode .badge {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4) !important;
    }

    /* Course Badge Dark Mode */
    html.dark-mode .badge[style*="background: linear-gradient(135deg, #dbeafe"] {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.3), rgba(96, 165, 250, 0.3)) !important;
        color: #93c5fd !important;
        border-color: rgba(59, 130, 246, 0.5) !important;
    }

    /* Open Status Badge Dark Mode */
    html.dark-mode .badge[style*="background: linear-gradient(135deg, #d1fae5"] {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.3), rgba(167, 243, 208, 0.3)) !important;
        color: #86efac !important;
        border-color: rgba(16, 185, 129, 0.5) !important;
    }

    /* Closed Status Badge Dark Mode */
    html.dark-mode .badge[style*="background: linear-gradient(135deg, #fee2e2"] {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.3), rgba(248, 113, 113, 0.3)) !important;
        color: #fca5a5 !important;
        border-color: rgba(239, 68, 68, 0.5) !important;
    }

    /* Deadline Section Dark Mode */
    html.dark-mode [style*="padding: 14px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.08)"] {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(34, 197, 94, 0.12)) !important;
        border-color: #334155 !important;
    }

    html.dark-mode [style*="padding: 14px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.08)"] > div:first-child {
        color: #f1f5f9 !important;
    }

    html.dark-mode [style*="padding: 14px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.08)"] > div:nth-child(2) {
        color: #f1f5f9 !important;
    }

    html.dark-mode [style*="padding: 14px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.08)"] > div:nth-child(3) {
        color: #93c5fd !important;
    }

    /* Status Indicator Badges in Deadline - Passed */
    html.dark-mode span[style*="background: linear-gradient(135deg, #fee2e2, #fca5a5)"] {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.25), rgba(248, 113, 113, 0.25)) !important;
        color: #fca5a5 !important;
    }

    /* Status Indicator Badges in Deadline - Soon */
    html.dark-mode span[style*="background: linear-gradient(135deg, #fef3c7, #fde68a)"] {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.25), rgba(253, 230, 138, 0.25)) !important;
        color: #fbbf24 !important;
    }

    /* Status Indicator Badges in Deadline - Upcoming */
    html.dark-mode span[style*="background: linear-gradient(135deg, #dbeafe, #bfdbfe)"] {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.25), rgba(191, 219, 254, 0.25)) !important;
        color: #93c5fd !important;
    }

    /* Empty State Dark Mode */
    html.dark-mode .card[style*="text-align: center"] {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(34, 197, 94, 0.1)) !important;
        border-color: rgba(59, 130, 246, 0.4) !important;
    }

    html.dark-mode .card[style*="text-align: center"] h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .card[style*="text-align: center"] p {
        color: #cbd5e1 !important;
    }

    /* Stat Cards Dark Mode - Keep Original Colors Like Dashboard */
    html.dark-mode [style*="background: linear-gradient(135deg, #3b82f6"] {
        background: linear-gradient(135deg, #2563eb, #3b82f6, #60a5fa) !important;
        box-shadow: 0 8px 24px rgba(59, 130, 246, 0.8), inset 0 1px 0 rgba(147, 197, 253, 0.6) !important;
        border: 1px solid rgba(96, 165, 250, 0.5) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #10b981"] {
        background: linear-gradient(135deg, #059669, #10b981, #34d399) !important;
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.8), inset 0 1px 0 rgba(167, 243, 208, 0.6) !important;
        border: 1px solid rgba(52, 211, 153, 0.5) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] {
        background: linear-gradient(135deg, #d97706, #f59e0b, #fbbf24) !important;
        box-shadow: 0 8px 24px rgba(245, 158, 11, 0.8), inset 0 1px 0 rgba(253, 191, 36, 0.6) !important;
        border: 1px solid rgba(251, 191, 36, 0.5) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #8b5cf6"] {
        background: linear-gradient(135deg, #7c3aed, #8b5cf6, #a78bfa) !important;
        box-shadow: 0 8px 24px rgba(139, 92, 246, 0.8), inset 0 1px 0 rgba(196, 181, 253, 0.6) !important;
        border: 1px solid rgba(167, 139, 250, 0.5) !important;
    }

    /* Stat Card Text Dark Mode */
    html.dark-mode [style*="background: linear-gradient(135deg, #3b82f6"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #3b82f6"] > div:nth-child(2) {
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #10b981"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #10b981"] > div:nth-child(2) {
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #f59e0b"] > div:nth-child(2) {
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #8b5cf6"] > div:first-child,
    html.dark-mode [style*="background: linear-gradient(135deg, #8b5cf6"] > div:nth-child(2) {
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterCourse = document.getElementById('filterCourse');
    const filterStatus = document.getElementById('filterStatus');
    const sortBy = document.getElementById('sortBy');
    const taskCards = document.querySelectorAll('.task-card');
    const activeFiltersDiv = document.getElementById('activeFilters');
    const filterTagsSpan = document.getElementById('filterTags');

    function updateActiveFilters() {
        const filters = [];
        if (searchInput.value) filters.push(`<span style="background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; display: inline-block; margin-right: 8px;"><i class="fas fa-search"></i> "${searchInput.value}"</span>`);
        if (filterCourse.value) filters.push(`<span style="background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; display: inline-block; margin-right: 8px;"><i class="fas fa-book"></i> ${filterCourse.options[filterCourse.selectedIndex].text}</span>`);
        if (filterStatus.value) filters.push(`<span style="background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; display: inline-block; margin-right: 8px;"><i class="fas fa-tag"></i> ${filterStatus.options[filterStatus.selectedIndex].text}</span>`);
        
        if (filters.length > 0) {
            filterTagsSpan.innerHTML = filters.join('');
            activeFiltersDiv.style.display = 'block';
        } else {
            activeFiltersDiv.style.display = 'none';
        }
    }

    function sortTasks(cards) {
        const sortValue = sortBy.value;
        const cardsArray = Array.from(cards);

        cardsArray.sort((a, b) => {
            const deadlineA = parseInt(a.dataset.deadline);
            const deadlineB = parseInt(b.dataset.deadline);

            switch(sortValue) {
                case 'deadline-soon':
                    return deadlineA - deadlineB;
                case 'deadline-far':
                    return deadlineB - deadlineA;
                default:
                    return 0;
            }
        });

        return cardsArray;
    }

    function filterTasks() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCourse = filterCourse.value;
        const selectedStatus = filterStatus.value;
        let visibleCount = 0;

        taskCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const description = card.textContent.toLowerCase();
            const course = card.dataset.course;
            const status = card.dataset.status;

            const matchSearch = title.includes(searchTerm) || description.includes(searchTerm);
            const matchCourse = !selectedCourse || course === selectedCourse;
            const matchStatus = !selectedStatus || status === selectedStatus;

            if (matchSearch && matchCourse && matchStatus) {
                card.classList.remove('hidden');
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
                visibleCount++;
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(10px)';
                setTimeout(() => card.classList.add('hidden'), 300);
            }
        });

        updateActiveFilters();
        return visibleCount;
    }

    searchInput.addEventListener('input', filterTasks);
    filterCourse.addEventListener('change', filterTasks);
    filterStatus.addEventListener('change', filterTasks);
    sortBy.addEventListener('change', function() {
        const container = document.getElementById('tasksContainer');
        const sortedCards = sortTasks(document.querySelectorAll('.task-card:not(.hidden)'));
        // Reorder DOM
        sortedCards.forEach(card => {
            container.appendChild(card.cloneNode(true));
        });
    });

    // Initial filter update
    updateActiveFilters();
});
</script>

@endsection
