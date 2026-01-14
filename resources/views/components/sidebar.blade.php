<!-- Sidebar Component -->
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('dosen.dashboard') }}" class="sidebar-logo">
            <i class="fas fa-graduation-cap"></i>
            <span>Mini Siakad</span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="{{ route('dosen.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('dosen.tasks.index') }}" class="sidebar-menu-link {{ request()->routeIs('dosen.tasks.*') ? 'active' : '' }}">
                    <i class="fas fa-tasks"></i>
                    <span>Manajemen Tugas</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('dosen.schedules.index') }}" class="sidebar-menu-link {{ request()->routeIs('dosen.schedules.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Jadwal Mengajar</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('dosen.attendance.index') }}" class="sidebar-menu-link {{ request()->routeIs('dosen.attendance.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Presensi</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('dosen.grades.index') }}" class="sidebar-menu-link {{ request()->routeIs('dosen.grades.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Nilai / KHS</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('dosen.students.index') }}" class="sidebar-menu-link {{ request()->routeIs('dosen.students.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Daftar Mahasiswa</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('dosen.messages.index') }}" class="sidebar-menu-link {{ request()->routeIs('dosen.messages.*') ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i>
                    <span>Pesan</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <button data-toggle-theme style="width: 100%; padding: 12px 16px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 14px; margin-bottom: 12px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'" title="Toggle Dark Mode">
            <i class="fas fa-moon"></i>
            <span data-theme-label>Dark Mode</span>
        </button>

        <a href="{{ route('dosen.profile.index') }}" style="text-decoration: none; display: flex; align-items: center; gap: 12px; padding: 12px 0; transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.opacity='0.8'; this.style.transform='translateX(4px)'" onmouseout="this.style.opacity='1'; this.style.transform='translateX(0)'">
            <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #3b82f6, #60a5fa); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; flex-shrink: 0; transition: all 0.3s ease; overflow: hidden;">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                @endif
            </div>
            <div style="flex: 1; min-width: 0;">
                <h4 style="color: #0f172a; margin: 0; font-size: 13px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; transition: color 0.3s ease;">{{ auth()->user()->name }}</h4>
                <p style="color: #94a3b8; font-size: 11px; margin: 4px 0 0 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; transition: color 0.3s ease;">Dosen</p>
            </div>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="margin: 12px 0 0 0;">
            @csrf
            <button type="submit" class="btn btn-secondary" style="width: 100%;">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
