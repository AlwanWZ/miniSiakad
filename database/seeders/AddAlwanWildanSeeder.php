<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentKhs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AddAlwanWildanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create user Alwan Wildan
        $user = User::firstOrCreate(
            ['nim' => '232505013'],
            [
                'nim' => '232505013',
                'name' => 'Alwan Wildan',
                'email' => 'alwan.wildan@student.ac.id',
                'password' => Hash::make('Allx123BH>'),
                'role' => 'mahasiswa',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Sistem Informasi',
                'phone' => '081234567890',
                'address' => 'Jl. Pendidikan No. 123',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        // Create KHS for semester 5 with subjects and their lecturers
        $semester5Courses = [
            [
                'course_code' => 'TIF-301',
                'course_name' => 'Web Programming 2',
                'credits' => 3,
                'grade' => 'A',
                'lecturer' => 'Dr. Ahmad Wijaya, S.Kom., M.Eng.'
            ],
            [
                'course_code' => 'TIF-305',
                'course_name' => 'Database Systems',
                'credits' => 3,
                'grade' => 'B+',
                'lecturer' => 'Ir. Dwi Retno Sari, M.IT.'
            ],
            [
                'course_code' => 'TIF-311',
                'course_name' => 'Software Architecture',
                'credits' => 3,
                'grade' => 'A',
                'lecturer' => 'Dr. Ahmad Wijaya, S.Kom., M.Eng.'
            ],
            [
                'course_code' => 'TIF-313',
                'course_name' => 'System Security',
                'credits' => 3,
                'grade' => 'B+',
                'lecturer' => 'Ir. Dwi Retno Sari, M.IT.'
            ],
            [
                'course_code' => 'TIF-315',
                'course_name' => 'Web Services & API',
                'credits' => 2,
                'grade' => 'A-',
                'lecturer' => 'Dr. Ahmad Wijaya, S.Kom., M.Eng.'
            ],
            [
                'course_code' => 'TIF-320',
                'course_name' => 'Professional Practice',
                'credits' => 2,
                'grade' => 'A',
                'lecturer' => 'Ir. Dwi Retno Sari, M.IT.'
            ],
        ];

        // Create StudentKhs records
        foreach ($semester5Courses as $course) {
            StudentKhs::firstOrCreate(
                [
                    'student_id' => $user->id,
                    'semester' => 5,
                    'course_code' => $course['course_code'],
                ],
                [
                    'student_id' => $user->id,
                    'semester' => 5,
                    'course_code' => $course['course_code'],
                    'course_name' => $course['course_name'],
                    'credit' => $course['credits'],
                    'grade' => $course['grade'],
                    'status' => 'passed',
                ]
            );
        }

        $this->command->info('✅ Alwan Wildan user created successfully!');
        $this->command->info('');
        $this->command->info('👨‍🎓 USER CREDENTIALS:');
        $this->command->info('  NIM: 232505013');
        $this->command->info('  Password: Allx123BH>');
        $this->command->info('  Nama: Alwan Wildan');
        $this->command->info('  Semester: 5');
        $this->command->info('  Departemen: Sistem Informasi');
        $this->command->info('');
        $this->command->info('📚 COURSES IN SEMESTER 5:');
        $this->command->info('  1. TIF-301 - Web Programming 2 (3 SKS) - Dr. Ahmad Wijaya');
        $this->command->info('  2. TIF-305 - Database Systems (3 SKS) - Ir. Dwi Retno Sari');
        $this->command->info('  3. TIF-311 - Software Architecture (3 SKS) - Dr. Ahmad Wijaya');
        $this->command->info('  4. TIF-313 - System Security (3 SKS) - Ir. Dwi Retno Sari');
        $this->command->info('  5. TIF-315 - Web Services & API (2 SKS) - Dr. Ahmad Wijaya');
        $this->command->info('  6. TIF-320 - Professional Practice (2 SKS) - Ir. Dwi Retno Sari');
        $this->command->info('');
        $this->command->info('✅ Total: 16 SKS');
    }
}
