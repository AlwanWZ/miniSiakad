<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentKhs extends Model
{
    protected $table = 'student_khs';

    protected $fillable = [
        'student_id',
        'lecturer_id',
        'course_name',
        'course_code',
        'semester',
        'grade',
        'score',
        'credit',
        'grade_point',
        'status',
        'notes',
        'firebase_ref',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'grade_point' => 'decimal:2',
        'credit' => 'integer',
        'semester' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the student who owns the KHS record
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the lecturer assigned to this course
     */
    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    /**
     * Check if student passed the course
     */
    public function isPassed(): bool
    {
        return in_array($this->grade, ['A', 'A+', 'B+', 'B', 'C+', 'C', 'D']);
    }

    /**
     * Get grade point based on grade
     */
    public static function getGradePoint($grade)
    {
        $gradePoints = [
            'A+' => 4.00,
            'A' => 3.75,
            'B+' => 3.50,
            'B' => 3.00,
            'C+' => 2.50,
            'C' => 2.00,
            'D' => 1.00,
            'E' => 0.00,
        ];

        return $gradePoints[$grade] ?? 0.00;
    }

    /**
     * Get grade from score
     */
    public static function getGradeFromScore($score)
    {
        if ($score >= 85) return 'A+';
        if ($score >= 80) return 'A';
        if ($score >= 75) return 'B+';
        if ($score >= 70) return 'B';
        if ($score >= 65) return 'C+';
        if ($score >= 60) return 'C';
        if ($score >= 50) return 'D';
        return 'E';
    }
}

