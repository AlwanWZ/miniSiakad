@extends('layouts.admin')

@section('title', 'Kelas')

@section('content')
    <div class="admin-topbar">
        <h1>Data Akademik</h1>
        <div class="admin-topbar-actions">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.prodi.index') }}" class="btn btn-light">
                    <i class="fas fa-graduation-cap"></i> Prodi
                </a>
                <a href="{{ route('admin.mata-kuliah.index') }}" class="btn btn-light">
                    <i class="fas fa-book"></i> Mata Kuliah
                </a>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-primary">
                    <i class="fas fa-door-open"></i> Kelas
                </a>
                <a href="{{ route('admin.semester.index') }}" class="btn btn-light">
                    <i class="fas fa-calendar"></i> Semester
                </a>
            </div>
            <button class="btn btn-success" onclick="addClass()">
                <i class="fas fa-plus"></i> Tambah Kelas
            </button>
        </div>
    </div>

    <!-- Filter & Search -->
    <div style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Cari Kelas...">
            </div>
            <div class="col-md-3">
                <select class="form-select">
                    <option selected>Semua Prodi</option>
                    <option>Teknik Informatika</option>
                    <option>Sistem Informasi</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select">
                    <option selected>Semua Semester</option>
                    <option>Semester 1</option>
                    <option>Semester 2</option>
                    <option>Semester 3</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Total Kelas</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">48</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Total Mahasiswa</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">1,245</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                        <i class="fas fa-chalkboard"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Rata-rata per Kelas</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">26</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kelas Table -->
    <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <div style="overflow-x: auto;">
            <table class="table table-borderless mb-0">
                <thead style="background: #f1f5f9;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Kode Kelas</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Nama Kelas</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Prodi</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Semester</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Jumlah Mahasiswa</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Wali Kelas</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 12px; color: #1e293b; font-weight: 600;">TI-A1</td>
                        <td style="padding: 12px; color: #1e293b;">Teknik Informatika A - Semester 1</td>
                        <td style="padding: 12px; color: #64748b;">Teknik Informatika</td>
                        <td style="padding: 12px; color: #64748b;">1</td>
                        <td style="padding: 12px;">
                            <span style="background: #dbeafe; color: #0c4a6e; padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 600;">35</span>
                        </td>
                        <td style="padding: 12px; color: #64748b;">Prof. Budi</td>
                        <td style="padding: 12px;">
                            <button class="btn btn-sm btn-outline-primary" onclick="editClass(1)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteClass(1)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 12px; color: #1e293b; font-weight: 600;">TI-B1</td>
                        <td style="padding: 12px; color: #1e293b;">Teknik Informatika B - Semester 1</td>
                        <td style="padding: 12px; color: #64748b;">Teknik Informatika</td>
                        <td style="padding: 12px; color: #64748b;">1</td>
                        <td style="padding: 12px;">
                            <span style="background: #dbeafe; color: #0c4a6e; padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 600;">32</span>
                        </td>
                        <td style="padding: 12px; color: #64748b;">Dr. Ahmad</td>
                        <td style="padding: 12px;">
                            <button class="btn btn-sm btn-outline-primary" onclick="editClass(2)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteClass(2)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 12px; color: #1e293b; font-weight: 600;">SI-A1</td>
                        <td style="padding: 12px; color: #1e293b;">Sistem Informasi A - Semester 1</td>
                        <td style="padding: 12px; color: #64748b;">Sistem Informasi</td>
                        <td style="padding: 12px; color: #64748b;">1</td>
                        <td style="padding: 12px;">
                            <span style="background: #dbeafe; color: #0c4a6e; padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 600;">30</span>
                        </td>
                        <td style="padding: 12px; color: #64748b;">Ir. Citra</td>
                        <td style="padding: 12px;">
                            <button class="btn btn-sm btn-outline-primary" onclick="editClass(3)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteClass(3)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function addClass() {
            alert('Buka form tambah kelas');
        }

        function editClass(id) {
            alert('Edit kelas #' + id);
        }

        function deleteClass(id) {
            if (confirm('Hapus kelas ini?')) {
                alert('Kelas #' + id + ' dihapus');
            }
        }
    </script>
@endsection
