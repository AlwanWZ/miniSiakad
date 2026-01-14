@extends('layouts.admin')

@section('title', 'Data Akademik')

@section('content')
    <div class="admin-topbar">
        <h1>Data Akademik</h1>
        <div class="admin-topbar-actions">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.prodi.index') }}" class="btn btn-primary">
                    <i class="fas fa-graduation-cap"></i> Prodi
                </a>
                <a href="{{ route('admin.mata-kuliah.index') }}" class="btn btn-light">
                    <i class="fas fa-book"></i> Mata Kuliah
                </a>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-light">
                    <i class="fas fa-door-open"></i> Kelas
                </a>
                <a href="{{ route('admin.semester.index') }}" class="btn btn-light">
                    <i class="fas fa-calendar"></i> Semester
                </a>
            </div>
        </div>
    </div>

    <!-- Prodi Management -->
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); margin-bottom: 32px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Daftar Program Studi</h3>
            <button class="btn btn-primary btn-sm" onclick="addProdi()">
                <i class="fas fa-plus"></i> Tambah Prodi
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Prodi</th>
                        <th style="text-align: center;">Jenis</th>
                        <th style="text-align: center;">Mahasiswa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>51201</strong></td>
                        <td>Teknik Informatika</td>
                        <td style="text-align: center;">
                            <span class="badge" style="background: #dbeafe; color: #0c4a6e;">S1</span>
                        </td>
                        <td style="text-align: center;"><strong>450</strong></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="editProdi(1)">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteProdi(1)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>51202</strong></td>
                        <td>Sistem Informasi</td>
                        <td style="text-align: center;">
                            <span class="badge" style="background: #dbeafe; color: #0c4a6e;">S1</span>
                        </td>
                        <td style="text-align: center;"><strong>380</strong></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="editProdi(2)">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteProdi(2)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>51301</strong></td>
                        <td>Teknik Informatika (S2)</td>
                        <td style="text-align: center;">
                            <span class="badge" style="background: #dcfce7; color: #065f46;">S2</span>
                        </td>
                        <td style="text-align: center;"><strong>120</strong></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="editProdi(3)">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteProdi(3)">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, #dbeafe, #e0f2fe); color: #3b82f6;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-card-value">3</div>
                <div class="stat-card-label">Total Prodi</div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #10b981;">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-card-value">324</div>
                <div class="stat-card-label">Total Mata Kuliah</div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, #fef08a, #fef3c7); color: #f59e0b;">
                    <i class="fas fa-door-open"></i>
                </div>
                <div class="stat-card-value">48</div>
                <div class="stat-card-label">Total Kelas</div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, #f3e8ff, #e9d5ff); color: #8b5cf6;">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-card-value">2</div>
                <div class="stat-card-label">Semester Aktif</div>
            </div>
        </div>
    </div>

    <script>
        function addProdi() {
            alert('Buka form tambah prodi');
        }

        function editProdi(id) {
            alert('Edit prodi #' + id);
        }

        function deleteProdi(id) {
            if (confirm('Hapus prodi ini?')) {
                alert('Prodi #' + id + ' dihapus');
            }
        }
    </script>
@endsection
