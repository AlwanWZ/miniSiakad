<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\StudentKhs;

class StudentKhsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Course data for different semesters
        $courses = [
            // Semester 1
            1 => [
                ['code' => 'TIF-101', 'name' => 'Pengantar Pemrograman', 'credit' => 3],
                ['code' => 'TIF-102', 'name' => 'Matematika Diskrit', 'credit' => 3],
                ['code' => 'TIF-103', 'name' => 'Logika Matematika', 'credit' => 2],
                ['code' => 'TIF-104', 'name' => 'Dasar Sistem Informasi', 'credit' => 3],
                ['code' => 'TIF-105', 'name' => 'Bahasa Inggris I', 'credit' => 2],
            ],
            // Semester 2
            2 => [
                ['code' => 'TIF-201', 'name' => 'Pemrograman Berorientasi Objek', 'credit' => 3],
                ['code' => 'TIF-202', 'name' => 'Struktur Data', 'credit' => 3],
                ['code' => 'TIF-203', 'name' => 'Basis Data', 'credit' => 3],
                ['code' => 'TIF-204', 'name' => 'Web Programming Dasar', 'credit' => 3],
                ['code' => 'TIF-205', 'name' => 'Algoritma dan Pemrograman II', 'credit' => 3],
            ],
            // Semester 3
            3 => [
                ['code' => 'TIF-301', 'name' => 'Analisis dan Desain Sistem Informasi', 'credit' => 3],
                ['code' => 'TIF-302', 'name' => 'Teori Bahasa dan Automata', 'credit' => 3],
                ['code' => 'TIF-303', 'name' => 'Jaringan Komputer', 'credit' => 3],
                ['code' => 'TIF-304', 'name' => 'Web Programming Lanjut', 'credit' => 3],
                ['code' => 'TIF-305', 'name' => 'Kecerdasan Buatan', 'credit' => 3],
            ],
            // Semester 4
            4 => [
                ['code' => 'TIF-401', 'name' => 'Basis Data Lanjut', 'credit' => 3],
                ['code' => 'TIF-402', 'name' => 'Sistem Operasi', 'credit' => 3],
                ['code' => 'TIF-403', 'name' => 'Keamanan Sistem Informasi', 'credit' => 3],
                ['code' => 'TIF-404', 'name' => 'Rekayasa Perangkat Lunak', 'credit' => 3],
                ['code' => 'TIF-405', 'name' => 'Machine Learning', 'credit' => 3],
            ],
            // Semester 5
            5 => [
                ['code' => 'TIF-501', 'name' => 'Pengolahan Citra Digital', 'credit' => 3],
                ['code' => 'TIF-502', 'name' => 'Sistem Terdistribusi', 'credit' => 3],
                ['code' => 'TIF-503', 'name' => 'Cloud Computing', 'credit' => 3],
                ['code' => 'TIF-504', 'name' => 'Aplikasi Mobile', 'credit' => 3],
                ['code' => 'TIF-505', 'name' => 'Data Science', 'credit' => 3],
            ],
        ];

        // Get lecturers (users with role 'dosen')
        $lecturers = User::where('role', 'dosen')->get();
        
        if ($lecturers->isEmpty()) {
            $this->command->warn('No lecturers found. Please create lecturers first.');
            return;
        }

        // Get students (users with role 'mahasiswa')
        $students = User::where('role', 'mahasiswa')->limit(5)->get();
        
        if ($students->isEmpty()) {
            $this->command->warn('No students found. Please create students first.');
            return;
        }

        // Grades data (realistic grades)
        $grades = ['A+', 'A', 'B+', 'B', 'C+', 'C', 'D'];
        $gradePoints = [
            'A+' => 4.00,
            'A' => 3.75,
            'B+' => 3.50,
            'B' => 3.00,
            'C+' => 2.50,
            'C' => 2.00,
            'D' => 1.00,
        ];

        // Create KHS records for each student
        foreach ($students as $student) {
            foreach ($courses as $semester => $courseList) {
                foreach ($courseList as $course) {
                    // Randomly assign a lecturer
                    $lecturer = $lecturers->random();
                    
                    // Randomly select a grade (biased towards better grades)
                    $gradeIndex = rand(0, 6);
                    if (rand(1, 100) <= 70) {
                        // 70% chance of good grades (A+ to B)
                        $gradeIndex = rand(0, 3);
                    }
                    $grade = $grades[$gradeIndex];
                    
                    // Calculate score from grade
                    $scoreRanges = [
                        'A+' => [92, 100],
                        'A' => [85, 91],
                        'B+' => [78, 84],
                        'B' => [70, 77],
                        'C+' => [63, 69],
                        'C' => [56, 62],
                        'D' => [50, 55],
                    ];
                    
                    $scoreRange = $scoreRanges[$grade] ?? [50, 55];
                    $score = rand($scoreRange[0], $scoreRange[1]);
                    
                    StudentKhs::create([
                        'student_id' => $student->id,
                        'lecturer_id' => $lecturer->id,
                        'semester' => $semester,
                        'course_code' => $course['code'],
                        'course_name' => $course['name'],
                        'credit' => $course['credit'],
                        'grade' => $grade,
                        'score' => $score,
                        'grade_point' => $gradePoints[$grade],
                        'status' => in_array($grade, ['A+', 'A', 'B+', 'B', 'C+', 'C', 'D']) ? 'passed' : 'failed',
                        'notes' => null,
                    ]);
                }
                
                $this->command->info("Created KHS for {$student->name} - Semester {$semester}");
            }
        }

        $this->command->info('StudentKhs seeder completed successfully!');
    }
}
