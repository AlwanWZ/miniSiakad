<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get Prodi TI (ID 1)
        DB::table('mata_kuliah')->insert([
            [
                'kode_mk' => 'IF101',
                'nama_mk' => 'Pemrograman Dasar',
                'sks' => 3,
                'semester' => 1,
                'jenis' => 'Wajib',
                'prodi_id' => 1,
                'deskripsi' => 'Pengenalan programming dengan bahasa pemrograman',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF102',
                'nama_mk' => 'Matematika Diskrit',
                'sks' => 4,
                'semester' => 1,
                'jenis' => 'Wajib',
                'prodi_id' => 1,
                'deskripsi' => 'Dasar matematika untuk ilmu komputer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF103',
                'nama_mk' => 'Sistem Digital',
                'sks' => 3,
                'semester' => 1,
                'jenis' => 'Wajib',
                'prodi_id' => 1,
                'deskripsi' => 'Pengenalan sistem digital dan logika digital',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF201',
                'nama_mk' => 'Struktur Data',
                'sks' => 3,
                'semester' => 2,
                'jenis' => 'Wajib',
                'prodi_id' => 1,
                'deskripsi' => 'Pembelajaran struktur data seperti array, linked list, tree, dan graph',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF202',
                'nama_mk' => 'Basis Data',
                'sks' => 4,
                'semester' => 2,
                'jenis' => 'Wajib',
                'prodi_id' => 1,
                'deskripsi' => 'Desain dan implementasi basis data relasional',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF203',
                'nama_mk' => 'Pemrograman Web',
                'sks' => 3,
                'semester' => 2,
                'jenis' => 'Wajib',
                'prodi_id' => 1,
                'deskripsi' => 'Pengembangan aplikasi web dengan HTML, CSS, JavaScript',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF301',
                'nama_mk' => 'Basis Data Lanjut',
                'sks' => 3,
                'semester' => 3,
                'jenis' => 'Pilihan',
                'prodi_id' => 1,
                'deskripsi' => 'Advanced database topics dan optimization',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF302',
                'nama_mk' => 'Jaringan Komputer',
                'sks' => 3,
                'semester' => 3,
                'jenis' => 'Wajib',
                'prodi_id' => 1,
                'deskripsi' => 'Prinsip dasar jaringan komputer dan protokol',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
