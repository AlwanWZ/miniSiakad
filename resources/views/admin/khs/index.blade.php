@extends('layouts.admin')

@section('title', 'KHS / Nilai')

@section('content')
    <div class="admin-topbar">
        <h1>KHS / Nilai Mahasiswa</h1>
        <div class="admin-topbar-actions">
            <button class="btn btn-primary" onclick="openSettingsModal()">
                <i class="fas fa-lock"></i> Buka/Tutup Input Nilai
            </button>
        </div>
    </div>

    <!-- Filter -->
    <div style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Cari NIM atau nama mahasiswa...">
            </div>
            <div class="col-md-3">
                <select class="form-select">
                    <option selected>Semua Semester</option>
                    <option>Ganjil 2024/2025</option>
                    <option>Genap 2023/2024</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select">
                    <option selected>Semua Status</option>
                    <option>Lulus (≥60)</option>
                    <option>Gagal (<60)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Grade Status Cards -->
    <div class="row mb-32" style="margin-bottom: 32px;">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, #d1fae5, #bbf7d0); color: #10b981;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-card-value">950</div>
                <div class="stat-card-label">Sudah Selesai</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, #fef08a, #fef3c7); color: #f59e0b;">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="stat-card-value">200</div>
                <div class="stat-card-label">Dalam Proses</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, #fee2e2, #fca5a5); color: #ef4444;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-card-value">95</div>
                <div class="stat-card-label">Belum Input</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #3b82f6;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-card-value">1,245</div>
                <div class="stat-card-label">Total Mahasiswa</div>
            </div>
        </div>
    </div>

    <!-- KHS Table -->
    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th style="text-align: center;">IPK</th>
                    <th style="text-align: center;">SKS</th>
                    <th style="text-align: center;">Status Nilai</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>21001001</strong></td>
                    <td>Beni Rachman</td>
                    <td style="text-align: center; font-weight: 600;">3.68</td>
                    <td style="text-align: center;">96</td>
                    <td style="text-align: center;">
                        <span class="badge" style="background: #d1fae5; color: #065f46;">
                            <i class="fas fa-check"></i> Selesai
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <button class="btn btn-sm btn-outline-primary" onclick="viewKHS(1)">
                            <i class="fas fa-eye"></i> Lihat
                        </button>
                    </td>
                </tr>

                <tr>
                    <td><strong>21001002</strong></td>
                    <td>Siti Nurhaliza</td>
                    <td style="text-align: center; font-weight: 600;">3.45</td>
                    <td style="text-align: center;">96</td>
                    <td style="text-align: center;">
                        <span class="badge" style="background: #fef3c7; color: #78350f;">
                            <i class="fas fa-hourglass-half"></i> Proses
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <button class="btn btn-sm btn-outline-primary" onclick="viewKHS(2)">
                            <i class="fas fa-eye"></i> Lihat
                        </button>
                    </td>
                </tr>

                <tr>
                    <td><strong>21001003</strong></td>
                    <td>Reza Firmansyah</td>
                    <td style="text-align: center; font-weight: 600;">3.21</td>
                    <td style="text-align: center;">88</td>
                    <td style="text-align: center;">
                        <span class="badge" style="background: #fee2e2; color: #991b1b;">
                            <i class="fas fa-times"></i> Belum
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <button class="btn btn-sm btn-outline-primary" onclick="viewKHS(3)">
                            <i class="fas fa-eye"></i> Lihat
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        function openSettingsModal() {
            alert('Buka modal untuk mengatur pembukaan/penutupan input nilai');
        }

        function viewKHS(id) {
            alert('Lihat detail KHS mahasiswa #' + id);
        }
    </script>
@endsection
