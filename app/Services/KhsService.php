<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

/**
 * KHS Service - handles KHS data from both database and Firestore
 */
class KhsService
{
    protected $firestoreService;

    public function __construct()
    {
        try {
            $this->firestoreService = new FirestoreRestService();
        } catch (\Exception $e) {
            $this->firestoreService = null;
        }
    }

    /**
     * Get KHS for a specific semester
     */
    public function getKhsBySemester($userId, $semester)
    {
        $user = User::find($userId);
        if (!$user) {
            return [
                'semester' => $semester,
                'courses' => [],
                'ip' => 0,
                'total_credits' => 0,
            ];
        }

        // Try Firestore first
        if ($this->firestoreService) {
            $firestoreData = $this->getFromFirestore($user->nim, $semester);
            if ($firestoreData) {
                return $firestoreData;
            }
        }

        // Fallback to database
        return $this->getFromDatabase($user, $semester);
    }

    /**
     * Get all KHS data (for cumulative calculation)
     */
    public function getAllKhs($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            return null;
        }

        // Try Firestore first
        if ($this->firestoreService) {
            $firestoreData = $this->getAllFromFirestore($user->nim);
            if ($firestoreData) {
                return $firestoreData;
            }
        }

        // Fallback to database
        return $this->getAllFromDatabase($user);
    }

    /**
     * Get from Firestore
     */
    private function getFromFirestore($nim, $semester)
    {
        try {
            // This would call Firestore API via FirestoreRestService
            // For now, returns null to fallback to database
            return null;
        } catch (\Exception $e) {
            \Log::warning('Error getting KHS from Firestore: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get all from Firestore
     */
    private function getAllFromFirestore($nim)
    {
        try {
            // This would call Firestore API via FirestoreRestService
            // For now, returns null to fallback to database
            return null;
        } catch (\Exception $e) {
            \Log::warning('Error getting all KHS from Firestore: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get from database
     */
    private function getFromDatabase(User $user, $semester)
    {
        $khs = $user->studentKhs()
            ->where('semester', $semester)
            ->orderBy('course_code')
            ->get();

        $totalCredits = 0;
        $totalGradePoints = 0;

        foreach ($khs as $record) {
            $totalCredits += $record->credit;
            $totalGradePoints += ($record->grade_point * $record->credit);
        }

        $ip = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0.00;

        return [
            'semester' => $semester,
            'courses' => $khs,
            'ip' => $ip,
            'total_credits' => $totalCredits,
        ];
    }

    /**
     * Get all from database
     */
    private function getAllFromDatabase(User $user)
    {
        $allKhs = $user->studentKhs()
            ->orderBy('semester')
            ->orderBy('course_code')
            ->get()
            ->groupBy('semester');

        $totalCredits = 0;
        $totalGradePoints = 0;
        $semesters = [];

        foreach ($allKhs as $semester => $khsRecords) {
            $semesterGradePoints = 0;
            $semesterCredits = 0;

            foreach ($khsRecords as $record) {
                $semesterGradePoints += ($record->grade_point * $record->credit);
                $semesterCredits += $record->credit;
                $totalGradePoints += ($record->grade_point * $record->credit);
                $totalCredits += $record->credit;
            }

            $ip = $semesterCredits > 0 ? round($semesterGradePoints / $semesterCredits, 2) : 0;
            
            $semesters[] = [
                'semester' => (int)$semester,
                'ip' => $ip,
                'credits' => $semesterCredits,
            ];
        }

        $cumulativeGpa = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0;

        return [
            'semesters' => $semesters,
            'cumulative_gpa' => $cumulativeGpa,
            'total_credits' => $totalCredits,
        ];
    }

    /**
     * Sync database KHS to Firestore
     */
    public function syncToFirestore($userId)
    {
        if (!$this->firestoreService) {
            throw new \Exception('Firestore service not available');
        }

        $user = User::find($userId);
        if (!$user) {
            throw new \Exception('User not found');
        }

        $allData = $this->getAllFromDatabase($user);
        
        // Get all courses for complete data
        $khsRecords = $user->studentKhs()
            ->orderBy('semester')
            ->orderBy('course_code')
            ->get()
            ->groupBy('semester');

        $semesterData = [];
        foreach ($khsRecords as $semNum => $courses) {
            $courseList = [];
            foreach ($courses as $course) {
                $courseList[] = [
                    'code' => $course->course_code,
                    'name' => $course->course_name,
                    'credits' => (int)$course->credit,
                    'grade_point' => (float)$course->grade_point,
                    'grade' => $course->grade,
                ];
            }
            
            // Find matching semester data for IP and credits
            $semesterInfo = collect($allData['semesters'])
                ->firstWhere('semester', (int)$semNum);
            
            $semesterData[] = [
                'semester' => (int)$semNum,
                'courses' => $courseList,
                'ip' => $semesterInfo['ip'] ?? 0,
                'credits' => $semesterInfo['credits'] ?? 0,
            ];
        }

        $firestoreData = [
            'nim' => $user->nim,
            'name' => $user->name,
            'cumulative_gpa' => $allData['cumulative_gpa'],
            'total_credits' => $allData['total_credits'],
            'semesters' => $semesterData,
            'last_updated' => now()->toIso8601String(),
        ];

        return $this->firestoreService->saveKhs($user->nim, $firestoreData);
    }
}
