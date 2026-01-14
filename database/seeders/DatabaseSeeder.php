<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AcademicRecord;
use App\Models\Task;
use App\Models\Notification;
use App\Models\Schedule;
use App\Models\Announcement;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call DosenSeeder first
        $this->call(DosenSeeder::class);
        $this->call(AdminUserSeeder::class);
        $this->call(CreateDummyUsersSeeder::class);
        $this->call(ProdiSeeder::class);
        $this->call(MataKuliahSeeder::class);
        $this->call(SemesterSeeder::class);
        $this->call(KelasSeeder::class);
        $this->call(JadwalSeeder::class);
        $this->call(PengumumanSeeder::class);
        $this->call(AnnouncementSeeder::class);
        $this->call(StudentKhsSeeder::class);

        // Create test users
        $user1 = User::firstOrCreate(
            ['email' => 'rizki@example.com'],
            [
                'nim' => '12345678',
                'name' => 'Muhammad Rizki',
                'password' => bcrypt('12345678'),
                'role' => 'mahasiswa',
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'siti@example.com'],
            [
                'nim' => '87654321',
                'name' => 'Siti Nurhaliza',
                'password' => bcrypt('87654321'),
                'role' => 'mahasiswa',
            ]
        );

        // Create academic records for users
        AcademicRecord::create([
            'user_id' => $user1->id,
            'semester' => 5,
            'ip_semester' => 3.65,
            'ipk' => 3.58,
            'total_sks_taken' => 85,
            'total_sks_completed' => 83,
            'prodi' => 'Teknik Informatika',
        ]);

        AcademicRecord::create([
            'user_id' => $user2->id,
            'semester' => 4,
            'ip_semester' => 3.72,
            'ipk' => 3.71,
            'total_sks_taken' => 70,
            'total_sks_completed' => 70,
            'prodi' => 'Teknik Informatika',
        ]);

        // Create tasks for user 1
        Task::create([
            'user_id' => $user1->id,
            'title' => 'Web Development Project',
            'description' => 'Build a responsive e-commerce website using Laravel',
            'course' => 'Web Programming 2',
            'due_date' => now()->addDays(5),
            'status' => 'pending',
            'progress' => 65,
        ]);

        Task::create([
            'user_id' => $user1->id,
            'title' => 'Database Design Assignment',
            'description' => 'Design and normalize database schema for hospital management',
            'course' => 'Database Systems',
            'due_date' => now()->addDays(3),
            'status' => 'pending',
            'progress' => 45,
        ]);

        Task::create([
            'user_id' => $user1->id,
            'title' => 'Algorithm Analysis Report',
            'description' => 'Analyze time complexity of sorting algorithms',
            'course' => 'Algorithms & Data Structures',
            'due_date' => now()->subDays(2),
            'status' => 'completed',
            'progress' => 100,
        ]);

        Task::create([
            'user_id' => $user1->id,
            'title' => 'Mobile App UI Design',
            'description' => 'Create mockups for social media app',
            'course' => 'Mobile Development',
            'due_date' => now()->addDays(10),
            'status' => 'pending',
            'progress' => 30,
        ]);

        // Create tasks for user 2
        Task::create([
            'user_id' => $user2->id,
            'title' => 'Machine Learning Project',
            'description' => 'Implement classification algorithm with TensorFlow',
            'course' => 'Artificial Intelligence',
            'due_date' => now()->addDays(7),
            'status' => 'pending',
            'progress' => 75,
        ]);

        Task::create([
            'user_id' => $user2->id,
            'title' => 'Network Security Analysis',
            'description' => 'Analyze network vulnerabilities and propose solutions',
            'course' => 'Network Security',
            'due_date' => now()->addDays(4),
            'status' => 'pending',
            'progress' => 50,
        ]);

        // Create notifications for user 1
        Notification::create([
            'user_id' => $user1->id,
            'type' => 'task',
            'title' => 'New Task Assigned',
            'message' => 'Dr. Ahmad Sutrisno assigned you a new task: "Web Development Project"',
            'from' => 'Dr. Ahmad Sutrisno',
            'read' => false,
        ]);

        Notification::create([
            'user_id' => $user1->id,
            'type' => 'message',
            'title' => 'Message from Lecturer',
            'message' => 'Dr. Budi Santoso sent you a message regarding the database assignment',
            'from' => 'Dr. Budi Santoso',
            'read' => false,
        ]);

        Notification::create([
            'user_id' => $user1->id,
            'type' => 'attendance',
            'title' => 'Attendance Updated',
            'message' => 'Your attendance for Web Programming 2 has been recorded',
            'from' => 'System',
            'read' => true,
        ]);

        Notification::create([
            'user_id' => $user1->id,
            'type' => 'announcement',
            'title' => 'Faculty Announcement',
            'message' => 'Important: Midterm exams schedule has been released',
            'from' => 'Faculty',
            'read' => true,
        ]);

        // Create notifications for user 2
        Notification::create([
            'user_id' => $user2->id,
            'type' => 'task',
            'title' => 'Task Deadline Reminder',
            'message' => 'Reminder: Your AI project is due in 2 days',
            'from' => 'System',
            'read' => false,
        ]);

        Notification::create([
            'user_id' => $user2->id,
            'type' => 'message',
            'title' => 'Grade Posted',
            'message' => 'Your grade for the previous assignment has been posted',
            'from' => 'System',
            'read' => false,
        ]);

        // Create schedules for user 1
        Schedule::create([
            'user_id' => $user1->id,
            'course_name' => 'Web Programming 2',
            'course_code' => 'TIF-301',
            'lecturer' => 'Dr. Ahmad Sutrisno',
            'day' => 'Monday',
            'start_time' => '08:00:00',
            'end_time' => '10:30:00',
            'room' => 'Lab Komputer A',
            'credits' => 3,
        ]);

        Schedule::create([
            'user_id' => $user1->id,
            'course_name' => 'Database Systems',
            'course_code' => 'TIF-305',
            'lecturer' => 'Dr. Budi Santoso',
            'day' => 'Wednesday',
            'start_time' => '13:00:00',
            'end_time' => '15:30:00',
            'room' => 'Ruang 301',
            'credits' => 3,
        ]);

        Schedule::create([
            'user_id' => $user1->id,
            'course_name' => 'Algorithms & Data Structures',
            'course_code' => 'TIF-201',
            'lecturer' => 'Prof. Dr. Rina Refianti',
            'day' => 'Tuesday',
            'start_time' => '10:45:00',
            'end_time' => '13:15:00',
            'room' => 'Ruang 302',
            'credits' => 3,
        ]);

        Schedule::create([
            'user_id' => $user1->id,
            'course_name' => 'Mobile Development',
            'course_code' => 'TIF-315',
            'lecturer' => 'Ir. Dita Nurlita',
            'day' => 'Thursday',
            'start_time' => '14:00:00',
            'end_time' => '16:30:00',
            'room' => 'Lab Komputer B',
            'credits' => 3,
        ]);

        Schedule::create([
            'user_id' => $user1->id,
            'course_name' => 'Software Engineering',
            'course_code' => 'TIF-411',
            'lecturer' => 'Dr. Yudi Wibisono',
            'day' => 'Friday',
            'start_time' => '09:00:00',
            'end_time' => '11:30:00',
            'room' => 'Ruang 401',
            'credits' => 3,
        ]);

        // Create schedules for user 2
        Schedule::create([
            'user_id' => $user2->id,
            'course_name' => 'Artificial Intelligence',
            'course_code' => 'TIF-407',
            'lecturer' => 'Dr. Mirna Mustakim',
            'day' => 'Monday',
            'start_time' => '09:00:00',
            'end_time' => '11:30:00',
            'room' => 'Lab Komputer A',
            'credits' => 3,
        ]);

        Schedule::create([
            'user_id' => $user2->id,
            'course_name' => 'Network Security',
            'course_code' => 'TIF-421',
            'lecturer' => 'Dr. Aji Suraji',
            'day' => 'Wednesday',
            'start_time' => '10:45:00',
            'end_time' => '13:15:00',
            'room' => 'Ruang 305',
            'credits' => 3,
        ]);

        // Create announcements
        Announcement::create([
            'title' => 'Midterm Examination Schedule',
            'content' => 'Midterm examinations for odd semester 2025/2026 will be held from January 12-23, 2026',
            'category' => 'exam',
            'start_date' => now()->addDays(20),
            'end_date' => now()->addDays(31),
            'is_important' => true,
        ]);

        Announcement::create([
            'title' => 'Faculty of Engineering Research Seminar',
            'content' => 'You are invited to attend the Faculty of Engineering Research Seminar on artificial intelligence and machine learning. Event will be held in the main auditorium.',
            'category' => 'event',
            'start_date' => now()->addDays(15),
            'is_important' => false,
        ]);

        Announcement::create([
            'title' => 'Scholarship Application Period',
            'content' => 'The scholarship application period for the academic year 2026/2027 is now open. Apply through the student portal before December 31, 2025.',
            'category' => 'faculty',
            'start_date' => now()->subDays(5),
            'end_date' => now()->addDays(7),
            'is_important' => true,
        ]);

        Announcement::create([
            'title' => 'Campus Maintenance Schedule',
            'content' => 'The campus network will undergo maintenance on December 26, 2025, from 22:00 to 02:00 (next day). Internet services may be unavailable during this period.',
            'category' => 'faculty',
            'start_date' => now()->addDays(1),
            'is_important' => false,
        ]);
    }
}
