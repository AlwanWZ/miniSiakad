@extends('layouts.admin')

@section('title', 'Role & Akses')

@section('content')
    <div class="admin-topbar">
        <h1>Role & Akses</h1>
        <div class="admin-topbar-actions">
            <a href="#" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Tambah Role
            </a>
        </div>
    </div>

    <!-- Role Cards -->
    <div class="row">
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="stat-card">
                <div style="display: flex; align-items: start; justify-content: space-between;">
                    <div>
                        <div style="font-size: 18px; font-weight: 700; margin-bottom: 12px;">
                            <i class="fas fa-shield-alt" style="color: #667eea;"></i> Admin
                        </div>
                        <div style="color: #94a3b8; font-size: 12px; margin-bottom: 12px;">
                            Pengelola sistem & data master
                        </div>
                        <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 16px;">
                            <span class="badge" style="background: #dbeafe; color: #0c4a6e; font-size: 10px;">Users</span>
                            <span class="badge" style="background: #dbeafe; color: #0c4a6e; font-size: 10px;">Settings</span>
                            <span class="badge" style="background: #dbeafe; color: #0c4a6e; font-size: 10px;">Monitoring</span>
                        </div>
                    </div>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button class="btn btn-sm btn-outline-primary w-100">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="stat-card">
                <div style="display: flex; align-items: start; justify-content: space-between;">
                    <div>
                        <div style="font-size: 18px; font-weight: 700; margin-bottom: 12px;">
                            <i class="fas fa-chalkboard-user" style="color: #10b981;"></i> Dosen
                        </div>
                        <div style="color: #94a3b8; font-size: 12px; margin-bottom: 12px;">
                            Mengajar & input nilai
                        </div>
                        <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 16px;">
                            <span class="badge" style="background: #dcfce7; color: #065f46; font-size: 10px;">Grades</span>
                            <span class="badge" style="background: #dcfce7; color: #065f46; font-size: 10px;">Jadwal</span>
                            <span class="badge" style="background: #dcfce7; color: #065f46; font-size: 10px;">Profile</span>
                        </div>
                    </div>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button class="btn btn-sm btn-outline-primary w-100">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="stat-card">
                <div style="display: flex; align-items: start; justify-content: space-between;">
                    <div>
                        <div style="font-size: 18px; font-weight: 700; margin-bottom: 12px;">
                            <i class="fas fa-graduation-cap" style="color: #f59e0b;"></i> Mahasiswa
                        </div>
                        <div style="color: #94a3b8; font-size: 12px; margin-bottom: 12px;">
                            Akses akademik & nilai
                        </div>
                        <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 16px;">
                            <span class="badge" style="background: #fef3c7; color: #78350f; font-size: 10px;">KHS</span>
                            <span class="badge" style="background: #fef3c7; color: #78350f; font-size: 10px;">Jadwal</span>
                            <span class="badge" style="background: #fef3c7; color: #78350f; font-size: 10px;">Profile</span>
                        </div>
                    </div>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button class="btn btn-sm btn-outline-primary w-100">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Role Distribution -->
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); margin-top: 32px;">
        <h3 style="margin: 0 0 24px 0; font-size: 18px; font-weight: 700;">Distribusi User Per Role</h3>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th style="text-align: center;">Jumlah User</th>
                        <th style="text-align: center;">Persentase</th>
                        <th style="text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <i class="fas fa-shield-alt"></i> Admin
                        </td>
                        <td style="text-align: center;">
                            <strong>5</strong>
                        </td>
                        <td style="text-align: center;">
                            <div style="background: #dbeafe; border-radius: 12px; padding: 8px 12px; display: inline-block; font-size: 12px;">
                                <div style="background: linear-gradient(to right, #3b82f6 15%, transparent); color: #0c4a6e; font-weight: 600;">
                                    15%
                                </div>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge" style="background: #d1fae5; color: #065f46;">Aktif</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <i class="fas fa-chalkboard-user"></i> Dosen
                        </td>
                        <td style="text-align: center;">
                            <strong>156</strong>
                        </td>
                        <td style="text-align: center;">
                            <div style="background: #dcfce7; border-radius: 12px; padding: 8px 12px; display: inline-block; font-size: 12px;">
                                <div style="background: linear-gradient(to right, #10b981 35%, transparent); color: #065f46; font-weight: 600;">
                                    35%
                                </div>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge" style="background: #d1fae5; color: #065f46;">Aktif</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <i class="fas fa-graduation-cap"></i> Mahasiswa
                        </td>
                        <td style="text-align: center;">
                            <strong>1,245</strong>
                        </td>
                        <td style="text-align: center;">
                            <div style="background: #fef3c7; border-radius: 12px; padding: 8px 12px; display: inline-block; font-size: 12px;">
                                <div style="background: linear-gradient(to right, #f59e0b 50%, transparent); color: #78350f; font-weight: 600;">
                                    50%
                                </div>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge" style="background: #d1fae5; color: #065f46;">Aktif</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
