<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get dosen IDs from database (DosenSeeder creates these)
        // We'll use null for now since we don't know exact IDs
        DB::table('jadwal')->insert([
            // Kelas TI-A1 - Semester 1
            [
                'mata_kuliah_id' => 1, // Pemrograman Dasar
                'kelas_id' => 1, // TI-A1
                'dosen_id' => 2, // First dosen from DosenSeeder
                'semester_id' => 1, // 2024/2025 Ganjil
                'hari' => 'Senin',
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
                'ruangan' => 'Lab 101',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mata_kuliah_id' => 2, // Matematika Diskrit
                'kelas_id' => 1,
                'dosen_id' => 2,
                'semester_id' => 1,
                'hari' => 'Selasa',
                'jam_mulai' => '10:30',
                'jam_selesai' => '12:30',
                'ruangan' => 'Ruang A101',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mata_kuliah_id' => 3, // Sistem Digital
                'kelas_id' => 1,
                'dosen_id' => 2,
                'semester_id' => 1,
                'hari' => 'Rabu',
                'jam_mulai' => '13:00',
                'jam_selesai' => '15:00',
                'ruangan' => 'Lab 102',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Kelas TI-A2 - Semester 2
            [
                'mata_kuliah_id' => 4, // Struktur Data
                'kelas_id' => 4, // TI-A2
                'dosen_id' => 2,
                'semester_id' => 1,
                'hari' => 'Senin',
                'jam_mulai' => '10:30',
                'jam_selesai' => '12:30',
                'ruangan' => 'Lab 101',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mata_kuliah_id' => 5, // Basis Data
                'kelas_id' => 4,
                'dosen_id' => 2,
                'semester_id' => 1,
                'hari' => 'Selasa',
                'jam_mulai' => '13:00',
                'jam_selesai' => '15:00',
                'ruangan' => 'Lab 103',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mata_kuliah_id' => 6, // Pemrograman Web
                'kelas_id' => 4,
                'dosen_id' => 2,
                'semester_id' => 1,
                'hari' => 'Kamis',
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
                'ruangan' => 'Lab 104',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Kelas SI-A1 - Semester 1
            [
                'mata_kuliah_id' => 1, // Pemrograman Dasar
                'kelas_id' => 3, // SI-A1
                'dosen_id' => 2,
                'semester_id' => 1,
                'hari' => 'Senin',
                'jam_mulai' => '13:00',
                'jam_selesai' => '15:00',
                'ruangan' => 'Lab 105',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mata_kuliah_id' => 2, // Matematika Diskrit
                'kelas_id' => 3,
                'dosen_id' => 2,
                'semester_id' => 1,
                'hari' => 'Rabu',
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
                'ruangan' => 'Ruang A102',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mata_kuliah_id' => 3, // Sistem Digital
                'kelas_id' => 3,
                'dosen_id' => 2,
                'semester_id' => 1,
                'hari' => 'Jumat',
                'jam_mulai' => '10:30',
                'jam_selesai' => '12:30',
                'ruangan' => 'Lab 106',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
