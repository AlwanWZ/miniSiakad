<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $course_id
 * @property string $title
 * @property string $description
 * @property \DateTime $deadline
 * @property string $status
 */
class DosenTask extends Model
{
    use HasFactory;

    protected $table = 'dosen_tasks';

    protected $fillable = [
        'user_id',
        'course_id',
        'title',
        'description',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get all submissions untuk task ini
     */
    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class, 'dosen_task_id');
    }

    /**
     * Get submission dari student tertentu
     */
    public function getStudentSubmission($studentId)
    {
        return $this->submissions()->where('student_id', $studentId)->first();
    }

    /**
     * Count total submissions
     */
    public function getTotalSubmissions(): int
    {
        return $this->submissions()->count();
    }

    /**
     * Count graded submissions
     */
    public function getGradedCount(): int
    {
        return $this->submissions()->whereNotNull('score')->count();
    }

    /**
     * Count pending submissions (belum dinilai)
     */
    public function getPendingCount(): int
    {
        return $this->submissions()->whereNull('score')->count();
    }

    /**
     * Get average score
     */
    public function getAverageScore(): ?float
    {
        return round($this->submissions()->whereNotNull('score')->avg('score'), 2);
    }
}
