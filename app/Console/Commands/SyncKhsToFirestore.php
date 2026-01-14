<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class SyncKhsToFirestore extends Command
{
    protected $signature = 'khs:sync-firestore';
    protected $description = 'Sync KHS data from database to Firestore';

    public function handle()
    {
        $this->info('📚 Syncing KHS data to Firestore...');

        $users = User::where('role', 'mahasiswa')
            ->has('studentKhs')
            ->get();

        $this->info("Processing " . $users->count() . " users...\n");

        $successCount = 0;
        $failCount = 0;

        foreach ($users as $user) {
            try {
                // Get KHS data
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

                // Try Firestore
                $firestoreService = app(\App\Services\FirestoreRestService::class);
                if ($firestoreService->saveKhs($user->nim, $khsData)) {
                    $this->line("✅ {$user->name} ({$user->nim}) - IP: {$cumulativeGpa}");
                    $successCount++;
                } else {
                    throw new \Exception('Firestore save failed');
                }

            } catch (\Exception $e) {
                $this->line("❌ {$user->name} ({$user->nim}) - " . $e->getMessage());
                $failCount++;
            }
        }

        $this->info("\n=== SYNC SUMMARY ===");
        $this->info("✅ Success: $successCount");
        $this->info("❌ Failed: $failCount");
        $this->info("Total: " . ($successCount + $failCount));

        return Command::SUCCESS;
    }
}
