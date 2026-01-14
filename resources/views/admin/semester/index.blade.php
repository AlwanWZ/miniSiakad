@extends('layouts.admin')

@section('title', 'Semester')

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
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-light">
                    <i class="fas fa-door-open"></i> Kelas
                </a>
                <a href="{{ route('admin.semester.index') }}" class="btn btn-primary">
                    <i class="fas fa-calendar"></i> Semester
                </a>
            </div>
            <button class="btn btn-success" onclick="addSemester()">
                <i class="fas fa-plus"></i> Tambah Semester
            </button>
        </div>
    </div>

    <!-- Semester Management -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <h3 style="margin-top: 0; font-size: 16px; font-weight: 700; margin-bottom: 20px;">
                    <i class="fas fa-calendar-alt"></i> Daftar Semester
                </h3>
                <div style="overflow-x: auto;">
                    <table class="table table-borderless mb-0">
                        <thead style="background: #f1f5f9;">
                            <tr>
                                <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">No</th>
                                <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Nama Semester</th>
                                <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Tahun Akademik</th>
                                <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Status</th>
                                <th style="padding: 12px; text-align: left; font-weight: 700; color: #475569;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px; color: #1e293b;">1</td>
                                <td style="padding: 12px; color: #1e293b; font-weight: 600;">Semester Ganjil</td>
                                <td style="padding: 12px; color: #64748b;">2024/2025</td>
                                <td style="padding: 12px;">
                                    <span class="badge" style="background: #d1fae5; color: #065f46;">
                                        <i class="fas fa-check"></i> Aktif
                                    </span>
                                </td>
                                <td style="padding: 12px;">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editSemester(1)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteSemester(1)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px; color: #1e293b;">2</td>
                                <td style="padding: 12px; color: #1e293b; font-weight: 600;">Semester Genap</td>
                                <td style="padding: 12px; color: #64748b;">2024/2025</td>
                                <td style="padding: 12px;">
                                    <span class="badge" style="background: #fef3c7; color: #78350f;">
                                        <i class="fas fa-hourglass"></i> Akan Datang
                                    </span>
                                </td>
                                <td style="padding: 12px;">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editSemester(2)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteSemester(2)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 12px; color: #1e293b;">3</td>
                                <td style="padding: 12px; color: #1e293b; font-weight: 600;">Semester Ganjil</td>
                                <td style="padding: 12px; color: #64748b;">2023/2024</td>
                                <td style="padding: 12px;">
                                    <span class="badge" style="background: #e5e7eb; color: #374151;">
                                        <i class="fas fa-times"></i> Selesai
                                    </span>
                                </td>
                                <td style="padding: 12px;">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editSemester(3)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteSemester(3)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <h3 style="margin-top: 0; font-size: 16px; font-weight: 700; margin-bottom: 20px;">
                    <i class="fas fa-info-circle"></i> Informasi Semester Aktif
                </h3>

                <div style="background: #eff6ff; border-left: 4px solid #3b82f6; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
                    <div style="font-size: 12px; color: #0c4a6e; margin-bottom: 4px;">
                        <strong>Semester Aktif:</strong>
                    </div>
                    <div style="font-size: 16px; font-weight: 700; color: #1e293b;">
                        Ganjil 2024/2025
                    </div>
                </div>

                <div style="border-top: 1px solid #e2e8f0; padding-top: 12px;">
                    <div style="margin-bottom: 12px;">
                        <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Mulai Semester</div>
                        <div style="font-size: 14px; font-weight: 600; color: #1e293b;">1 September 2024</div>
                    </div>
                    <div style="margin-bottom: 12px;">
                        <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Akhir Semester</div>
                        <div style="font-size: 14px; font-weight: 600; color: #1e293b;">31 Desember 2024</div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Batas Input Nilai</div>
                        <div style="font-size: 14px; font-weight: 600; color: #1e293b;">15 Januari 2025</div>
                    </div>
                </div>
            </div>

            <div style="background: white; border-radius: 12px; padding: 20px; margin-top: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <h3 style="margin-top: 0; font-size: 16px; font-weight: 700; margin-bottom: 20px;">
                    <i class="fas fa-bar-chart"></i> Statistik
                </h3>

                <div style="margin-bottom: 12px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                        <span style="font-size: 12px; color: #64748b;">Total Semester</span>
                        <span style="font-weight: 700; color: #1e293b;">3</span>
                    </div>
                </div>

                <div style="margin-bottom: 12px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                        <span style="font-size: 12px; color: #64748b;">Aktif</span>
                        <span style="font-weight: 700; color: #10b981;">1</span>
                    </div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="font-size: 12px; color: #64748b;">Akan Datang</span>
                        <span style="font-weight: 700; color: #f59e0b;">1</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function addSemester() {
            alert('Buka form tambah semester');
        }

        function editSemester(id) {
            alert('Edit semester #' + id);
        }

        function deleteSemester(id) {
            if (confirm('Hapus semester ini?')) {
                alert('Semester #' + id + ' dihapus');
            }
        }
    </script>
@endsection
