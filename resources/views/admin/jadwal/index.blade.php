@extends('layouts.admin')

@section('title', 'Jadwal Perkuliahan')

@section('content')
    <div class="admin-topbar">
        <h1>Jadwal Perkuliahan</h1>
        <div class="admin-topbar-actions">
            <a href="#" class="btn btn-primary" onclick="addSchedule()">
                <i class="fas fa-calendar-plus"></i> Tambah Jadwal
            </a>
        </div>
    </div>

    <!-- Filter -->
    <div style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <div class="row g-3">
            <div class="col-md-4">
                <select class="form-select">
                    <option selected>Semua Prodi</option>
                    <option>Teknik Informatika</option>
                    <option>Sistem Informasi</option>
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select">
                    <option selected>Semua Semester</option>
                    <option>Ganjil 2024/2025</option>
                    <option>Genap 2023/2024</option>
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select">
                    <option selected>Semua Hari</option>
                    <option>Senin</option>
                    <option>Selasa</option>
                    <option>Rabu</option>
                    <option>Kamis</option>
                    <option>Jumat</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Schedule Table -->
    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>Kelas</th>
                    <th style="text-align: center;">Hari & Jam</th>
                    <th style="text-align: center;">Ruangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div style="font-weight: 600;">Algoritma & Pemrograman</div>
                        <div style="font-size: 12px; color: #94a3b8;">3 SKS</div>
                    </td>
                    <td>Prof. Ahmad Hasan</td>
                    <td>
                        <span class="badge" style="background: #dbeafe; color: #0c4a6e;">A</span>
                    </td>
                    <td style="text-align: center;">
                        <div style="font-weight: 600;">Senin, 08:00</div>
                        <div style="font-size: 12px; color: #94a3b8;">s/d 10:00</div>
                    </td>
                    <td style="text-align: center;">Lab 1</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="editSchedule(1)">Edit</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteSchedule(1)">Hapus</button>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div style="font-weight: 600;">Database Systems</div>
                        <div style="font-size: 12px; color: #94a3b8;">4 SKS</div>
                    </td>
                    <td>Dr. Siti Nurhaliza</td>
                    <td>
                        <span class="badge" style="background: #dcfce7; color: #065f46;">B</span>
                    </td>
                    <td style="text-align: center;">
                        <div style="font-weight: 600;">Selasa, 09:30</div>
                        <div style="font-size: 12px; color: #94a3b8;">s/d 11:30</div>
                    </td>
                    <td style="text-align: center;">Ruang 201</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="editSchedule(2)">Edit</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteSchedule(2)">Hapus</button>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div style="font-weight: 600;">Web Development</div>
                        <div style="font-size: 12px; color: #94a3b8;">3 SKS</div>
                    </td>
                    <td>Beni Rachman</td>
                    <td>
                        <span class="badge" style="background: #fef3c7; color: #78350f;">C</span>
                    </td>
                    <td style="text-align: center;">
                        <div style="font-weight: 600;">Rabu, 13:00</div>
                        <div style="font-size: 12px; color: #94a3b8;">s/d 15:00</div>
                    </td>
                    <td style="text-align: center;">Lab 2</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="editSchedule(3)">Edit</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteSchedule(3)">Hapus</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        function addSchedule() {
            alert('Buka form tambah jadwal');
        }

        function editSchedule(id) {
            alert('Edit jadwal #' + id);
        }

        function deleteSchedule(id) {
            if (confirm('Hapus jadwal ini?')) {
                alert('Jadwal #' + id + ' dihapus');
            }
        }
    </script>
@endsection
