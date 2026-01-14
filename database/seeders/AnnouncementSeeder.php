<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;
use App\Models\User;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();

        $announcements = [
            [
                'title' => 'Libur Nasional - Sistem Maintenance',
                'content' => 'Kami sampaikan bahwa sistem akan dimaintenance pada tanggal 25-26 Desember 2024. Mohon persiapkan kebutuhan akademik Anda sebelumnya. Terima kasih atas pengertiannya.',
                'category' => 'Umum',
                'target_role' => 'all',
                'start_date' => now(),
                'end_date' => now()->addDays(30),
                'is_important' => true,
            ],
            [
                'title' => 'Jadwal Pelaksanaan UAS Genap',
                'content' => 'UAS Genap akan dilaksanakan mulai 2 Januari sampai 20 Januari 2025. Detail jadwal sudah tersedia di sistem akademik. Silakan cek jadwal Anda di menu Jadwal Kuliah.',
                'category' => 'Akademik',
                'target_role' => 'mahasiswa',
                'start_date' => now(),
                'end_date' => now()->addDays(45),
                'is_important' => true,
            ],
            [
                'title' => 'Reminder Input Nilai Semester',
                'content' => 'Mohon kepada bapak/ibu dosen untuk segera menginputkan nilai akhir semester ganjil. Batas akhir input nilai adalah 28 Desember 2024. Terima kasih atas perhatian Anda.',
                'category' => 'Akademik',
                'target_role' => 'dosen',
                'start_date' => now(),
                'end_date' => now()->addDays(10),
                'is_important' => true,
            ],
            [
                'title' => 'Update Sistem Akademik Versi 2.0',
                'content' => 'Sistem akademik telah diupdate ke versi 2.0 dengan fitur-fitur baru termasuk: Kalender akademik terintegrasi, Notifikasi push real-time, dan Manajemen tugas yang lebih baik. Harap refresh browser Anda untuk mendapatkan versi terbaru.',
                'category' => 'Umum',
                'target_role' => 'all',
                'start_date' => now()->subDays(5),
                'end_date' => now()->addDays(20),
                'is_important' => false,
            ],
            [
                'title' => 'Pendaftaran Beasiswa Akademik Dibuka',
                'content' => 'Pendaftaran beasiswa akademik tahun ajaran 2025 telah dibuka. Mahasiswa yang memenuhi kriteria dapat mendaftar melalui portal akademik. Batas waktu pendaftaran adalah 15 Januari 2025.',
                'category' => 'Akademik',
                'target_role' => 'mahasiswa',
                'start_date' => now()->subDays(2),
                'end_date' => now()->addDays(12),
                'is_important' => false,
            ],
            [
                'title' => 'Seminar Teknologi Terkini',
                'content' => 'Kami mengundang Anda untuk menghadiri seminar tentang teknologi cloud computing dan artificial intelligence. Acara akan diadakan pada 20 Januari 2025 pukul 13:00 di Aula Utama. Daftar sekarang dengan kapasitas terbatas.',
                'category' => 'Umum',
                'target_role' => 'all',
                'start_date' => now(),
                'end_date' => now()->addDays(20),
                'is_important' => false,
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::firstOrCreate(
                ['title' => $announcement['title']],
                $announcement
            );
        }
    }
}
