@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
    <style>
        .users-filter-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        html.dark-mode .users-filter-card {
            background: #1e293b;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            border: 1px solid #334155;
        }

        .users-table-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        html.dark-mode .users-table-card {
            background: #1e293b;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            border: 1px solid #334155;
        }

        html.dark-mode .table {
            background: #1e293b !important;
            border-color: #334155;
        }

        html.dark-mode .table th {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        html.dark-mode .table td {
            border-color: #334155 !important;
            color: #f1f5f9 !important;
            background: #1e293b !important;
        }

        html.dark-mode .table tbody tr {
            background: #1e293b !important;
        }

        html.dark-mode .table tbody tr:hover {
            background: #334155 !important;
        }

        .user-name-text {
            font-weight: 600;
            color: #1e293b;
        }

        html.dark-mode .user-name-text {
            color: #f1f5f9 !important;
        }

        .user-email-text {
            color: #94a3b8;
            font-size: 12px;
        }

        html.dark-mode .user-email-text {
            color: #cbd5e1 !important;
        }

        .user-date-text {
            color: #94a3b8;
            font-size: 12px;
        }

        html.dark-mode .user-date-text {
            color: #cbd5e1 !important;
        }

        html.dark-mode .form-control,
        html.dark-mode .form-select {
            background: #0f172a !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        html.dark-mode .form-control::placeholder {
            color: #94a3b8 !important;
        }

        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus {
            background: #0f172a !important;
            border-color: #3b82f6 !important;
            color: #f1f5f9 !important;
        }

        .badge-admin {
            background: linear-gradient(135deg, #3b82f6, #60a5fa) !important;
            color: white !important;
        }

        .badge-dosen {
            background: #1e3a8a !important;
            color: #93c5fd !important;
        }

        .badge-mahasiswa {
            background: #064e3b !important;
            color: #86efac !important;
        }

        .badge-aktif {
            background: #065f46 !important;
            color: #d1fae5 !important;
        }

        .badge-nonaktif {
            background: #7f1d1d !important;
            color: #fca5a5 !important;
        }
    </style>

    <div class="admin-topbar">
        <h1>User Management</h1>
        <div class="admin-topbar-actions">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Tambah User
            </a>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="users-filter-card">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Cari nama atau email user...">
            </div>
            <div class="col-md-3">
                <select class="form-select">
                    <option selected>Semua Role</option>
                    <option>Admin</option>
                    <option>Dosen</option>
                    <option>Mahasiswa</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select">
                    <option selected>Semua Status</option>
                    <option>Aktif</option>
                    <option>Nonaktif</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="users-table-card">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 30%;">Nama & Email</th>
                    <th style="width: 20%;">Role</th>
                    <th style="width: 20%;">Status</th>
                    <th style="width: 15%;">Terdaftar</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="user-name-text">{{ $user->name }}</div>
                            <div class="user-email-text">{{ $user->email }}</div>
                        </td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge badge-admin">
                                    <i class="fas fa-shield-alt"></i> Admin
                                </span>
                            @elseif($user->role === 'dosen')
                                <span class="badge badge-dosen">
                                    <i class="fas fa-chalkboard-user"></i> Dosen
                                </span>
                            @else
                                <span class="badge badge-mahasiswa">
                                    <i class="fas fa-graduation-cap"></i> Mahasiswa
                                </span>
                            @endif
                        </td>
                        <td>
                            @if(($user->status ?? 'active') === 'active')
                                <span class="badge badge-aktif">
                                    <i class="fas fa-check-circle"></i> Aktif
                                </span>
                            @else
                                <span class="badge badge-nonaktif">
                                    <i class="fas fa-times-circle"></i> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td style="font-size: 12px;" class="user-date-text">{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px;" class="user-email-text">
                            <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: 16px; display: block;"></i>
                            Tidak ada data user
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="display: flex; justify-content: center; margin-top: 24px; gap: 8px;">
        @if ($users->count() > 0)
            <p style="text-align: center; width: 100%;" class="user-email-text">
                Total {{ $users->count() }} user
            </p>
        @endif
    </div>
@endsection
