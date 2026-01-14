<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kelas')->insert([
            [
                'kode_kelas' => 'TI-A1',
                'nama_kelas' => 'Teknik Informatika A - Semester 1',
                'prodi_id' => 1,
                'semester' => 1,
                'kapasitas' => 40,
                'jumlah_mahasiswa' => 35,
                'wali_kelas_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kelas' => 'TI-B1',
                'nama_kelas' => 'Teknik Informatika B - Semester 1',
                'prodi_id' => 1,
                'semester' => 1,
                'kapasitas' => 40,
                'jumlah_mahasiswa' => 32,
                'wali_kelas_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kelas' => 'SI-A1',
                'nama_kelas' => 'Sistem Informasi A - Semester 1',
                'prodi_id' => 2,
                'semester' => 1,
                'kapasitas' => 40,
                'jumlah_mahasiswa' => 30,
                'wali_kelas_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kelas' => 'TI-A2',
                'nama_kelas' => 'Teknik Informatika A - Semester 2',
                'prodi_id' => 1,
                'semester' => 2,
                'kapasitas' => 40,
                'jumlah_mahasiswa' => 34,
                'wali_kelas_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kelas' => 'TI-B2',
                'nama_kelas' => 'Teknik Informatika B - Semester 2',
                'prodi_id' => 1,
                'semester' => 2,
                'kapasitas' => 40,
                'jumlah_mahasiswa' => 31,
                'wali_kelas_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kelas' => 'SI-A2',
                'nama_kelas' => 'Sistem Informasi A - Semester 2',
                'prodi_id' => 2,
                'semester' => 2,
                'kapasitas' => 40,
                'jumlah_mahasiswa' => 29,
                'wali_kelas_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
