<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $nim
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string|null $avatar
 * @property string $role
 * @property string|null $nidn
 * @property string|null $nip
 * @property string|null $faculty
 * @property string|null $department
 * @property string|null $date_of_birth
 * @property string|null $gender
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $city
 * @property string|null $province
 * @property string|null $postal_code
 * @property string|null $country
 * @property string|null $place_of_birth
 * @property string|null $mother_name
 * @property string|null $religion
 * @property string|null $nationality
 * @property string|null $blood_type
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nim',
        'name',
        'email',
        'password',
        'avatar',
        'role',
        'nidn',
        'nip',
        'faculty',
        'department',
        'biography',
        'password_changed_at',
        'phone',
        'address',
        'city',
        'province',
        'postal_code',
        'country',
        'date_of_birth',
        'gender',
        'place_of_birth',
        'mother_name',
        'religion',
        'nationality',
        'blood_type',
        'profile_completed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'profile_completed_at' => 'datetime',
            'date_of_birth' => 'date',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if profile is complete (password changed + email set + biodata filled)
     */
    public function isProfileComplete(): bool
    {
        return $this->password_changed_at !== null 
            && !empty($this->email) 
            && $this->email !== null;
    }

    /**
     * Get profile completion status
     */
    public function getProfileCompletionStatus(): array
    {
        return [
            'password_changed' => $this->password_changed_at !== null,
            'email_set' => !empty($this->email) && $this->email !== null,
            'profile_complete' => $this->isProfileComplete(),
        ];
    }

    /**
     * Relationships
     */
    public function academicRecord()
    {
        return $this->hasOne(AcademicRecord::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function markedDates()
    {
        return $this->hasMany(MarkedDate::class);
    }

    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class);
    }

    // Dosen relationships
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function dosenSchedules()
    {
        return $this->hasMany(DosenSchedule::class);
    }

    public function dosenTasks()
    {
        return $this->hasMany(DosenTask::class);
    }

    public function dosenMessages()
    {
        return $this->hasMany(DosenMessage::class);
    }

    public function dosenNotifications()
    {
        return $this->hasMany(DosenNotification::class);
    }

    public function notificationSettings()
    {
        return $this->hasOne(NotificationSetting::class);
    }

    /**
     * Get all tasks from lecturers teaching courses this student is enrolled in
     */
    public function assignedDosenTasks()
    {
        // Get course codes from student's schedules
        $scheduledCourseCodes = $this->schedules()
            ->distinct('course_code')
            ->pluck('course_code')
            ->map('strtolower')
            ->unique()
            ->toArray();
        
        if (empty($scheduledCourseCodes)) {
            return collect();
        }

        // Get all courses matching the student's schedule
        $matchingCourses = Course::whereRaw('LOWER(code) IN (' . 
            implode(',', array_fill(0, count($scheduledCourseCodes), '?')) . 
            ')', $scheduledCourseCodes)
            ->pluck('id')
            ->toArray();
        
        if (empty($matchingCourses)) {
            return collect();
        }

        // Get all unique DosenTasks for matching courses
        return DosenTask::whereIn('course_id', $matchingCourses)
            ->with('course.dosen')
            ->get()
            ->unique('id');
    }

    /**
     * Get lecturer info for a course from student's schedule
     */
    public function getLecturerForCourse($courseCode)
    {
        return $this->schedules()
            ->where('course_code', $courseCode)
            ->first()?->lecturer;
    }

    /**
     * Student KHS (Academic Records) relationships
     */
    public function studentKhs()
    {
        return $this->hasMany(StudentKhs::class, 'student_id');
    }

    public function taughtKhs()
    {
        return $this->hasMany(StudentKhs::class, 'lecturer_id');
    }

    /**
     * Get KHS by semester
     */
    public function getKhsBySemester($semester)
    {
        return $this->studentKhs()
            ->where('semester', $semester)
            ->orderBy('course_code')
            ->get();
    }

    /**
     * Calculate GPA for a specific semester
     */
    public function calculateSemesterGPA($semester)
    {
        $khs = $this->getKhsBySemester($semester);
        
        if ($khs->isEmpty()) {
            return 0.00;
        }

        $totalGradePoints = 0;
        $totalCredits = 0;

        foreach ($khs as $record) {
            if ($record->isPassed()) {
                $totalGradePoints += ($record->grade_point * $record->credit);
                $totalCredits += $record->credit;
            }
        }

        return $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0.00;
    }

    /**
     * Calculate cumulative GPA (all semesters)
     */
    public function calculateCumulativeGPA()
    {
        $allKhs = $this->studentKhs;
        
        if ($allKhs->isEmpty()) {
            return 0.00;
        }

        $totalGradePoints = 0;
        $totalCredits = 0;

        foreach ($allKhs as $record) {
            if ($record->isPassed()) {
                $totalGradePoints += ($record->grade_point * $record->credit);
                $totalCredits += $record->credit;
            }
        }

        return $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0.00;
    }

    /**
     * Calculate total credits completed
     */
    public function getTotalCreditsCompleted()
    {
        return $this->studentKhs()
            ->where('status', 'passed')
            ->sum('credit');
    }

    /**
     * Get current semester
     */
    public function getCurrentSemester()
    {
        return $this->studentKhs()
            ->max('semester') ?? 1;
    }
}
