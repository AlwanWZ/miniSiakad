<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengumumanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pengumuman')->insert([
            [
                'judul' => 'Pengumuman Libur Nasional',
                'isi' => 'Kami sampaikan bahwa sistem akan dimaintenance pada tanggal 25-26 Desember 2024. Mohon persiapkan kebutuhan akademik Anda sebelumnya.',
                'user_id' => 1, // Admin
                'target' => 'Semua User',
                'status' => 'Aktif',
                'tanggal_publikasi' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Jadwal Pelaksanaan UAS Genap',
                'isi' => 'UAS Genap akan dilaksanakan mulai 2 Januari sampai 20 Januari 2025. Detail jadwal sudah tersedia di sistem akademik.',
                'user_id' => 1,
                'target' => 'Hanya Mahasiswa',
                'status' => 'Aktif',
                'tanggal_publikasi' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Reminder Input Nilai Semester',
                'isi' => 'Mohon kepada bapak/ibu dosen untuk segera menginputkan nilai akhir semester ganjil. Batas akhir adalah 28 Desember 2024.',
                'user_id' => 1,
                'target' => 'Hanya Dosen',
                'status' => 'Draf',
                'tanggal_publikasi' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Pembaruan Sistem Akademik',
                'isi' => 'Sistem akademik telah diperbarui dengan fitur-fitur baru. Silakan login kembali untuk melihat perubahan.',
                'user_id' => 1,
                'target' => 'Semua User',
                'status' => 'Aktif',
                'tanggal_publikasi' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
