<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\FirebaseNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncKhsToFirestore implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $studentId;

    public function __construct($studentId)
    {
        $this->studentId = $studentId;
    }

    public function handle(FirebaseNotificationService $firebaseService)
    {
        $student = User::find($this->studentId);
        
        if (!$student) {
            return;
        }

        // Get student's KHS data
        $khsRecords = $student->studentKhs()
            ->groupBy('semester')
            ->get();

        $khsData = [];
        foreach ($khsRecords as $record) {
            $semester = $record->semester;
            $courses = $student->studentKhs()
                ->where('semester', $semester)
                ->get()
                ->map(function ($course) {
                    return [
                        'course_code' => $course->course_code,
                        'course_name' => $course->course_name,
                        'credit' => $course->credit,
                        'grade' => $course->grade,
                        'status' => $course->status,
                    ];
                })
                ->toArray();

            $khsData[$semester] = [
                'courses' => $courses,
                'total_credit' => array_sum(array_column($courses, 'credit')),
                'semester' => $semester,
            ];
        }

        // Save to Firestore
        $firebaseService->saveKhsToFirestore($student->id, [
            'student_id' => $student->id,
            'student_name' => $student->name,
            'nim' => $student->nim,
            'khs_data' => $khsData,
            'last_updated' => now()->toDateTimeString(),
        ]);

        \Log::info("KHS synced to Firestore for student: {$student->nim}");
    }
}
