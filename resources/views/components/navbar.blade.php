<header style="background: white; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); position: sticky; top: 0; z-index: 100; transition: all 0.3s ease;" class="main-navbar">
    <style>
        html.dark-mode .main-navbar {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
        }

        html.dark-mode a {
            color: inherit;
        }

        html.dark-mode .navbar-logo {
            color: #60a5fa;
        }

        html.dark-mode .navbar-menu-link {
            color: #cbd5e1;
        }

        html.dark-mode .navbar-menu-link:hover {
            background: rgba(96, 165, 250, 0.15) !important;
            color: #93c5fd !important;
        }

        html.dark-mode .quick-stats-divider {
            border-color: #334155;
        }

        html.dark-mode .quick-stats-label {
            color: #94a3b8;
        }

        html.dark-mode .task-dosen-badge {
            background: #b45309 !important;
            color: white !important;
        }

        html.dark-mode .task-subtitle {
            color: #fb923c !important;
        }

        html.dark-mode .theme-toggle-navbar {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
        }

        html.dark-mode .theme-toggle-navbar:hover {
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4) !important;
        }

        html.dark-mode .notification-icon {
            color: #cbd5e1;
        }

        html.dark-mode .notification-icon:hover {
            color: #60a5fa !important;
        }

        html.dark-mode .user-info-text {
            color: #e2e8f0 !important;
        }

        html.dark-mode .user-info-nim {
            color: #94a3b8 !important;
        }

        .navbar-menu-link.active {
            color: #3b82f6 !important;
            background: #f0f9ff !important;
            border-bottom: 3px solid #3b82f6;
        }

        html.dark-mode .navbar-menu-link.active {
            color: #60a5fa !important;
            background: rgba(96, 165, 250, 0.15) !important;
            border-bottom: 3px solid #60a5fa;
        }
    </style>
    <div style="width: 100%; margin: 0 auto; padding: 0px;">
        <!-- Top Bar -->
        <div style="display: flex; justify-content: space-between; align-items: center;zz padding: 12px 0; flex-wrap: wrap; gap: 12px;">
            <a href="{{ route('dashboard') }}" style="font-size: 20px; font-weight: 700; background: linear-gradient(135deg, #3b82f6, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; display: flex; align-items: center; gap: 8px; text-decoration: none; white-space: nowrap;" class="navbar-logo">
                <i class="fas fa-graduation-cap"></i> Mini Siakad
            </a>

            <!-- Main Navigation Menu -->
            <nav style="display: flex; gap: 8px; align-items: center;">
                <a href="{{ route('dashboard') }}" style="padding: 8px 14px; color: #3b82f6; text-decoration: none; font-weight: 600; font-size: 13px; border-radius: 6px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; border-bottom: 3px solid transparent;" class="navbar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" onmouseover="this.style.background='#f0f9ff'" onmouseout="this.style.background='{{ request()->routeIs('dashboard') ? '#f0f9ff' : 'transparent' }}'">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                @if (Route::has('tasks'))
                <a href="{{ route('tasks') }}" style="padding: 8px 14px; color: #64748b; text-decoration: none; font-weight: 600; font-size: 13px; border-radius: 6px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; border-bottom: 3px solid transparent;" class="navbar-menu-link {{ request()->routeIs('tasks') ? 'active' : '' }}" onmouseover="this.style.background='#fef3c7'; this.style.color='#b45309'" onmouseout="this.style.background='{{ request()->routeIs('tasks') ? '#fef3c7' : 'transparent' }}'; this.style.color='{{ request()->routeIs('tasks') ? '#b45309' : '#64748b' }}'">
                    <i class="fas fa-tasks"></i> Tugas
                </a>
                @endif
                @if (Route::has('schedules'))
                <a href="{{ route('schedules') }}" style="padding: 8px 14px; color: #64748b; text-decoration: none; font-weight: 600; font-size: 13px; border-radius: 6px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; border-bottom: 3px solid transparent;" class="navbar-menu-link {{ request()->routeIs('schedules') ? 'active' : '' }}" onmouseover="this.style.background='#ede9fe'; this.style.color='#5b21b6'" onmouseout="this.style.background='{{ request()->routeIs('schedules') ? '#ede9fe' : 'transparent' }}'; this.style.color='{{ request()->routeIs('schedules') ? '#5b21b6' : '#64748b' }}'">
                    <i class="fas fa-calendar"></i> Jadwal
                </a>
                @endif
                <!-- <a href="{{ route('notifications.index') }}" style="padding: 8px 14px; color: #64748b; text-decoration: none; font-weight: 600; font-size: 13px; border-radius: 6px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; border-bottom: 3px solid transparent;" class="navbar-menu-link {{ request()->routeIs('notifications') ? 'active' : '' }}" onmouseover="this.style.background='#fce7f3'; this.style.color='#be185d'" onmouseout="this.style.background='{{ request()->routeIs('notifications') ? '#fce7f3' : 'transparent' }}'; this.style.color='{{ request()->routeIs('notifications') ? '#be185d' : '#64748b' }}'">
                    <i class="fas fa-bell"></i> Notif
                </a> -->
                @if (Route::has('announcements'))
                <a href="{{ route('announcements') }}" style="padding: 8px 14px; color: #64748b; text-decoration: none; font-weight: 600; font-size: 13px; border-radius: 6px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; border-bottom: 3px solid transparent;" class="navbar-menu-link {{ request()->routeIs('announcements') ? 'active' : '' }}" onmouseover="this.style.background='#d1fae5'; this.style.color='#065f46'" onmouseout="this.style.background='{{ request()->routeIs('announcements') ? '#d1fae5' : 'transparent' }}'; this.style.color='{{ request()->routeIs('announcements') ? '#065f46' : '#64748b' }}'">
                    <i class="fas fa-bullhorn"></i> Berita
                </a>
                @endif
                @if (Route::has('khs'))
                <a href="{{ route('khs') }}" style="padding: 8px 14px; color: #64748b; text-decoration: none; font-weight: 600; font-size: 13px; border-radius: 6px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; border-bottom: 3px solid transparent;" class="navbar-menu-link {{ request()->routeIs('khs') ? 'active' : '' }}" onmouseover="this.style.background='#e0e7ff'; this.style.color='#3730a3'" onmouseout="this.style.background='{{ request()->routeIs('khs') ? '#e0e7ff' : 'transparent' }}'; this.style.color='{{ request()->routeIs('khs') ? '#3730a3' : '#64748b' }}'">
                    <i class="fas fa-book"></i> KHS
                </a>
                @endif
                @if (Route::has('calendar'))
                <a href="{{ route('calendar') }}" style="padding: 8px 14px; color: #64748b; text-decoration: none; font-weight: 600; font-size: 13px; border-radius: 6px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; border-bottom: 3px solid transparent;" class="navbar-menu-link {{ request()->routeIs('calendar') ? 'active' : '' }}" onmouseover="this.style.background='#fcd34d'; this.style.color='#92400e'" onmouseout="this.style.background='{{ request()->routeIs('calendar') ? '#fcd34d' : 'transparent' }}'; this.style.color='{{ request()->routeIs('calendar') ? '#92400e' : '#64748b' }}'">
                    <i class="fas fa-calendar-alt"></i> Schedule
                </a>
                @endif
                <!-- <a href="{{ route('profile') }}" style="padding: 8px 14px; color: #64748b; text-decoration: none; font-weight: 600; font-size: 13px; border-radius: 6px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; border-bottom: 3px solid transparent;" class="navbar-menu-link {{ request()->routeIs('profile') ? 'active' : '' }}" onmouseover="this.style.background='#dbeafe'; this.style.color='#1e40af'" onmouseout="this.style.background='{{ request()->routeIs('profile') ? '#dbeafe' : 'transparent' }}'; this.style.color='{{ request()->routeIs('profile') ? '#1e40af' : '#64748b' }}'">
                    <i class="fas fa-user"></i> Profil
                </a> -->
            </nav>

            <div style="display: flex; align-items: center; gap: 20px;">
                <!-- Theme Toggle Button -->
                <button type="button" id="theme-toggle-btn" onclick="toggleTheme(event)" style="width: 40px; height: 40px; border-radius: 8px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 18px; transition: all 0.3s ease;" class="theme-toggle-navbar" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.4)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'" title="Toggle Dark Mode">
                    <i class="fas fa-moon"></i>
                </button>

                <!-- Notification Dropdown (NEW) -->
                @include('components.notification-dropdown')

                <a href="{{ route('profile') }}" style="display: flex; align-items: center; gap: 12px; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; border: 2px solid #3b82f6;">
                    @else
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6, #60a5fa); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 18px;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div style="display: flex; flex-direction: column; gap: 2px;">
                        <div style="font-weight: 600; font-size: 14px; color: #1e293b;" class="user-info-text">{{ auth()->user()->name }}</div>
                        <div style="font-size: 12px; color: #64748b;" class="user-info-nim">{{ auth()->user()->nim }}</div>
                    </div>
                </a>

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" style="padding: 8px 14px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px;" onmouseover="this.style.background='#dc2626'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#ef4444'; this.style.transform='translateY(0)'">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Quick Stats Bar -->
        <div style="display: flex; justify-content: center; gap: 40px; padding: 12px 0; border-top: 1px solid #e2e8f0; flex-wrap: wrap; transition: border-color 0.3s ease;" class="quick-stats-bar">
            @php
                $academicRecord = auth()->user()->academicRecord;
                
                // Get dosen tasks assigned to this student
                $dosenTasks = auth()->user()->assignedDosenTasks();
                $totalDosenTasks = $dosenTasks->count();
                
                // Count graded (submitted) dosen tasks
                $gradedDosenTasks = 0;
                foreach ($dosenTasks as $task) {
                    if ($task->getStudentSubmission(auth()->id())) {
                        $gradedDosenTasks++;
                    }
                }
                
                // Personal tasks (existing)
                $totalTasks = auth()->user()->tasks()->count();
                $completedTasks = auth()->user()->tasks()->where('status', 'completed')->count();
                
                // Combined task count (dosen tasks + personal tasks)
                $totalCombined = $totalDosenTasks + $totalTasks;
                $completedCombined = $gradedDosenTasks + $completedTasks;
            @endphp
            
            <div style="display: flex; align-items: center; gap: 20px;">
                <!-- IPK -->
                <div style="text-align: center;">
                    <div style="font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;" class="quick-stats-label">IPK</div>
                    <div style="font-size: 22px; font-weight: 800; background: linear-gradient(135deg, #3b82f6, #0ea5e9); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $academicRecord->ipk ?? '3.58' }}</div>
                </div>

                <!-- Divider -->
                <div style="width: 1px; height: 40px; background: #e2e8f0; transition: background 0.3s ease;" class="quick-stats-divider"></div>

                <!-- Tasks (Dosen + Personal) -->
                <div style="text-align: center; cursor: pointer; transition: all 0.3s ease;" onclick="window.location.href='{{ route('tasks') }}'" title="Click untuk lihat semua tugas">
                    <div style="font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; transition: color 0.3s ease;" class="quick-stats-label">Tugas
                        @if($totalDosenTasks > 0)
                            <span style="background: #f59e0b; color: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; margin-left: 4px; font-weight: 700; transition: all 0.3s ease;" class="task-dosen-badge">{{ $totalDosenTasks }}</span>
                        @endif
                    </div>
                    <div style="font-size: 22px; font-weight: 800; color: #f59e0b; transition: color 0.3s ease;">{{ $completedCombined }}/{{ $totalCombined }}</div>
                    @if($totalDosenTasks > 0)
                        <div style="font-size: 11px; color: #ea580c; margin-top: 4px; font-weight: 600; transition: color 0.3s ease;" class="task-subtitle">{{ $totalDosenTasks }} dari dosen</div>
                    @endif
                </div>

                <!-- Divider -->
                <div style="width: 1px; height: 40px; background: #e2e8f0;"></div>

                <!-- SKS -->
                <div style="text-align: center;">
                    <div style="font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">SKS</div>
                    <div style="font-size: 22px; font-weight: 800; color: #10b981;">{{ $academicRecord->total_sks_completed ?? '83' }} / 144</div>
                </div>

                <!-- Divider -->
                <div style="width: 1px; height: 40px; background: #e2e8f0;"></div>

                <!-- Calendar Button -->
                <button onclick="event.stopPropagation(); event.preventDefault(); openCalendarModal();" style="padding: 10px 16px; background: linear-gradient(135deg, #10b981, #34d399); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; font-size: 14px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Kalender</span>
                </button>
            </div>
        </div>
    </div>
</header>

<script>
    // Update theme icon based on current mode
    function updateThemeIcon() {
        const btn = document.getElementById('theme-toggle-btn');
        const isDark = document.documentElement.classList.contains('dark-mode');
        if (btn) {
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
            }
        }
    }
    
    // Update icon on page load
    document.addEventListener('DOMContentLoaded', updateThemeIcon);
    
    // Create observer for theme changes
    const originalToggleTheme = window.toggleTheme;
    window.toggleTheme = function(event) {
        originalToggleTheme(event);
        updateThemeIcon();
    };
</script>
