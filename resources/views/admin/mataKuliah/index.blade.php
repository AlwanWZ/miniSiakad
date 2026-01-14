@extends('layouts.admin')

@section('title', 'Mata Kuliah')

@section('content')
    <div class="admin-topbar">
        <h1>Data Akademik</h1>
        <div class="admin-topbar-actions">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.prodi.index') }}" class="btn btn-light">
                    <i class="fas fa-graduation-cap"></i> Prodi
                </a>
                <a href="{{ route('admin.mata-kuliah.index') }}" class="btn btn-primary">
                    <i class="fas fa-book"></i> Mata Kuliah
                </a>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-light">
                    <i class="fas fa-door-open"></i> Kelas
                </a>
                <a href="{{ route('admin.semester.index') }}" class="btn btn-light">
                    <i class="fas fa-calendar"></i> Semester
                </a>
            </div>
            <button class="btn btn-success" onclick="addMataKuliah()">
                <i class="fas fa-plus"></i> Tambah MK
            </button>
        </div>
    </div>

    <!-- Filter & Search -->
    <div style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Cari Mata Kuliah...">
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
                    <option>Semester 4</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                        <i class="fas fa-book"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Total MK</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">324</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                        <i class="fas fa-star"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Total SKS</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">1,248</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Wajib</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">245</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #94a3b8;">Pilihan</div>
                        <div style="font-size: 20px; font-weight: 700; color: #1e293b;">79</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mata Kuliah Table -->
    <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <div style="overflow-x: auto;">
            <table class="table table-borderless mb-0">
                <thead style="background: #f1f5f9;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Kode MK</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Nama Mata Kuliah</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">SKS</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Jenis</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Prodi</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Semester</th>
                        <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 12px; color: #1e293b; font-weight: 600;">IF101</td>
                        <td style="padding: 12px; color: #1e293b;">Pemrograman Dasar</td>
                        <td style="padding: 12px; color: #64748b;">3</td>
                        <td style="padding: 12px;">
                            <span class="badge" style="background: #d1fae5; color: #065f46;">Wajib</span>
                        </td>
                        <td style="padding: 12px; color: #64748b;">Teknik Informatika</td>
                        <td style="padding: 12px; color: #64748b;">1</td>
                        <td style="padding: 12px;">
                            <button class="btn btn-sm btn-outline-primary" onclick="editMataKuliah(1)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteMataKuliah(1)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 12px; color: #1e293b; font-weight: 600;">IF201</td>
                        <td style="padding: 12px; color: #1e293b;">Struktur Data</td>
                        <td style="padding: 12px; color: #64748b;">3</td>
                        <td style="padding: 12px;">
                            <span class="badge" style="background: #d1fae5; color: #065f46;">Wajib</span>
                        </td>
                        <td style="padding: 12px; color: #64748b;">Teknik Informatika</td>
                        <td style="padding: 12px; color: #64748b;">2</td>
                        <td style="padding: 12px;">
                            <button class="btn btn-sm btn-outline-primary" onclick="editMataKuliah(2)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteMataKuliah(2)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 12px; color: #1e293b; font-weight: 600;">IF301</td>
                        <td style="padding: 12px; color: #1e293b;">Basis Data</td>
                        <td style="padding: 12px; color: #64748b;">4</td>
                        <td style="padding: 12px;">
                            <span class="badge" style="background: #fef3c7; color: #78350f;">Pilihan</span>
                        </td>
                        <td style="padding: 12px; color: #64748b;">Teknik Informatika</td>
                        <td style="padding: 12px; color: #64748b;">3</td>
                        <td style="padding: 12px;">
                            <button class="btn btn-sm btn-outline-primary" onclick="editMataKuliah(3)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteMataKuliah(3)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function addMataKuliah() {
            alert('Buka form tambah mata kuliah');
        }

        function editMataKuliah(id) {
            alert('Edit mata kuliah #' + id);
        }

        function deleteMataKuliah(id) {
            if (confirm('Hapus mata kuliah ini?')) {
                alert('Mata kuliah #' + id + ' dihapus');
            }
        }
    </script>
@endsection
