<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('prodi')->insert([
            [
                'kode_prodi' => 'TI',
                'nama_prodi' => 'Teknik Informatika',
                'jenis' => 'S1',
                'deskripsi' => 'Program Studi Teknik Informatika mengajarkan desain, pengembangan, dan penerapan sistem informasi dan perangkat lunak',
                'durasi_studi' => 8,
                'total_sks' => 144,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_prodi' => 'SI',
                'nama_prodi' => 'Sistem Informasi',
                'jenis' => 'S1',
                'deskripsi' => 'Program Studi Sistem Informasi fokus pada manajemen dan implementasi teknologi informasi di organisasi',
                'durasi_studi' => 8,
                'total_sks' => 144,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_prodi' => 'KA',
                'nama_prodi' => 'Keamanan Informasi',
                'jenis' => 'S1',
                'deskripsi' => 'Program Studi Keamanan Informasi mengajarkan prinsip dan praktik keamanan sistem informasi',
                'durasi_studi' => 8,
                'total_sks' => 144,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
