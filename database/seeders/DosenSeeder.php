<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\DosenSchedule;
use App\Models\DosenTask;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Dosen User - skip if already exists
        $dosen = User::firstOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Dr. Budi Santoso',
                'password' => bcrypt('password'),
                'nim' => '0012345678',
                'nidn' => '0012345678',
                'nip' => '198512101234567890',
                'role' => 'dosen',
                'faculty' => 'Teknik Informatika',
                'department' => 'Teknik Informatika',
            ]
        );

        // Create Courses
        $course1 = Course::create([
            'user_id' => $dosen->id,
            'code' => 'TIF-101',
            'name' => 'Dasar Pemrograman',
            'credits' => 3,
            'semester' => '1',
            'student_count' => 30,
            'status' => 'active',
        ]);

        $course2 = Course::create([
            'user_id' => $dosen->id,
            'code' => 'TIF-202',
            'name' => 'Pemrograman Berorientasi Objek',
            'credits' => 4,
            'semester' => '2',
            'student_count' => 25,
            'status' => 'active',
        ]);

        $course3 = Course::create([
            'user_id' => $dosen->id,
            'code' => 'TIF-201',
            'name' => 'Algorithms & Data Structures',
            'credits' => 3,
            'semester' => '2',
            'student_count' => 28,
            'status' => 'active',
        ]);

        $course4 = Course::create([
            'user_id' => $dosen->id,
            'code' => 'TIF-305',
            'name' => 'Database Systems',
            'credits' => 3,
            'semester' => '3',
            'student_count' => 30,
            'status' => 'active',
        ]);

        // Create Schedules
        DosenSchedule::create([
            'user_id' => $dosen->id,
            'course_id' => $course1->id,
            'day' => 'Monday',
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'room' => 'Lab Komputer 1',
            'class_name' => 'Kelas A',
        ]);

        DosenSchedule::create([
            'user_id' => $dosen->id,
            'course_id' => $course1->id,
            'day' => 'Wednesday',
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'room' => 'Lab Komputer 2',
            'class_name' => 'Kelas B',
        ]);

        DosenSchedule::create([
            'user_id' => $dosen->id,
            'course_id' => $course2->id,
            'day' => 'Tuesday',
            'start_time' => '13:00:00',
            'end_time' => '15:00:00',
            'room' => 'Ruang 101',
            'class_name' => 'Kelas A',
        ]);

        DosenSchedule::create([
            'user_id' => $dosen->id,
            'course_id' => $course3->id,
            'day' => 'Tuesday',
            'start_time' => '10:45:00',
            'end_time' => '13:15:00',
            'room' => 'Ruang 302',
            'class_name' => 'Kelas A',
        ]);

        DosenSchedule::create([
            'user_id' => $dosen->id,
            'course_id' => $course4->id,
            'day' => 'Wednesday',
            'start_time' => '13:00:00',
            'end_time' => '15:30:00',
            'room' => 'Ruang 301',
            'class_name' => 'Kelas A',
        ]);

        DosenSchedule::create([
            'user_id' => $dosen->id,
            'course_id' => $course4->id,
            'day' => 'Wednesday',
            'start_time' => '15:45:00',
            'end_time' => '18:15:00',
            'room' => 'Ruang 302',
            'class_name' => 'Kelas B',
        ]);

        // Create Tasks
        DosenTask::create([
            'user_id' => $dosen->id,
            'course_id' => $course1->id,
            'title' => 'Tugas 1: Variabel dan Tipe Data',
            'description' => 'Membuat program sederhana menggunakan variabel dan tipe data yang berbeda',
            'deadline' => now()->addDays(7),
            'status' => 'open',
        ]);

        DosenTask::create([
            'user_id' => $dosen->id,
            'course_id' => $course1->id,
            'title' => 'Tugas 2: Conditional Statements',
            'description' => 'Membuat program dengan if-else dan switch statement',
            'deadline' => now()->addDays(14),
            'status' => 'open',
        ]);

        DosenTask::create([
            'user_id' => $dosen->id,
            'course_id' => $course2->id,
            'title' => 'Project: Sistem Manajemen Perpustakaan',
            'description' => 'Membuat aplikasi manajemen perpustakaan menggunakan OOP',
            'deadline' => now()->addDays(30),
            'status' => 'open',
        ]);

        DosenTask::create([
            'user_id' => $dosen->id,
            'course_id' => $course4->id,
            'title' => 'Tugas 1: Desain Database Normalisasi',
            'description' => 'Membuat desain database yang sudah dinormalisasi untuk sistem akademik',
            'deadline' => now()->addDays(10),
            'status' => 'open',
        ]);

        DosenTask::create([
            'user_id' => $dosen->id,
            'course_id' => $course4->id,
            'title' => 'Tugas 2: SQL Query dan Stored Procedure',
            'description' => 'Membuat berbagai query SQL dan stored procedure untuk aplikasi manajemen perpustakaan',
            'deadline' => now()->addDays(21),
            'status' => 'open',
        ]);

        DosenTask::create([
            'user_id' => $dosen->id,
            'course_id' => $course4->id,
            'title' => 'Project Akhir: Aplikasi Database Terintegrasi',
            'description' => 'Membuat aplikasi lengkap dengan database backend, interface user-friendly, dan dokumentasi teknis',
            'deadline' => now()->addDays(45),
            'status' => 'open',
        ]);
    }
}
