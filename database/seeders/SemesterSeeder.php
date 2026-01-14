<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SemesterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('semester')->insert([
            [
                'nama_semester' => 'Semester Ganjil',
                'tahun_akademik' => '2024/2025',
                'tanggal_mulai' => '2024-09-01',
                'tanggal_akhir' => '2024-12-31',
                'batas_input_nilai' => '2025-01-15',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_semester' => 'Semester Genap',
                'tahun_akademik' => '2024/2025',
                'tanggal_mulai' => '2025-02-01',
                'tanggal_akhir' => '2025-06-30',
                'batas_input_nilai' => '2025-07-15',
                'status' => 'Akan Datang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_semester' => 'Semester Ganjil',
                'tahun_akademik' => '2023/2024',
                'tanggal_mulai' => '2023-09-01',
                'tanggal_akhir' => '2023-12-31',
                'batas_input_nilai' => '2024-01-15',
                'status' => 'Selesai',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
