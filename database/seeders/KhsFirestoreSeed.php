<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentKhs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class KhsFirestoreSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌱 Seeding KHS Firestore data...');

        $users = User::where('role', 'mahasiswa')->has('studentKhs')->get();

        $this->command->info("Found {$users->count()} users with KHS data\n");

        $firestoreData = [];

        foreach ($users as $user) {
            $khsRecords = $user->studentKhs()
                ->orderBy('semester')
                ->orderBy('course_code')
                ->get()
                ->groupBy('semester');

            $totalCredits = 0;
            $totalGradePoints = 0;
            $semesterData = [];

            foreach ($khsRecords as $semNum => $courses) {
                $courseList = [];
                $semesterGradePoints = 0;
                $semesterCredits = 0;

                foreach ($courses as $course) {
                    $courseList[] = [
                        'code' => $course->course_code,
                        'name' => $course->course_name,
                        'credits' => (int)$course->credit,
                        'grade_point' => (float)$course->grade_point,
                        'grade' => $course->grade,
                    ];

                    $semesterGradePoints += ($course->grade_point * $course->credit);
                    $semesterCredits += $course->credit;
                    $totalGradePoints += ($course->grade_point * $course->credit);
                    $totalCredits += $course->credit;
                }

                $ip = $semesterCredits > 0 ? round($semesterGradePoints / $semesterCredits, 2) : 0;

                $semesterData[] = [
                    'semester' => (int)$semNum,
                    'courses' => $courseList,
                    'ip' => $ip,
                    'credits' => $semesterCredits,
                ];
            }

            $cumulativeGpa = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0;

            $khsData = [
                'nim' => $user->nim,
                'name' => $user->name,
                'cumulative_gpa' => $cumulativeGpa,
                'total_credits' => $totalCredits,
                'semesters' => $semesterData,
                'last_updated' => now()->toIso8601String(),
            ];

            $firestoreData[$user->nim] = $khsData;

            $this->command->info("✅ {$user->name} - IP: {$cumulativeGpa}, SKS: {$totalCredits}");
        }

        // Save as Firestore-like JSON for development
        Storage::disk('local')->makeDirectory('firestore-backup', 0755, true);
        Storage::disk('local')->put(
            'firestore-backup/khs-data.json',
            json_encode($firestoreData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        $this->command->info("\n✅ Seeding complete!");
        $this->command->info("Data saved to: storage/firestore-backup/khs-data.json");
        $this->command->info("\nTo sync to real Firestore:");
        $this->command->info("1. Add firebase-credentials.json to storage/app/firebase/");
        $this->command->info("2. Run: php artisan khs:sync-firestore");
    }
}
