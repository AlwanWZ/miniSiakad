<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'dosen_task_id',
        'student_id',
        'submission_text',
        'file_path',
        'file_name',
        'score',
        'feedback',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'score' => 'decimal:2',
    ];

    /**
     * Get task yang di-submit
     */
    public function task()
    {
        return $this->belongsTo(DosenTask::class, 'dosen_task_id');
    }

    /**
     * Get student yang submit
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Check if submission is late
     */
    public function isLate(): bool
    {
        return $this->submitted_at > $this->task->deadline;
    }

    /**
     * Get status label
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'submitted' => '✓ Dikumpulkan',
            'graded' => '✓ Dinilai',
            'late' => '⚠ Terlambat',
            default => $this->status,
        };
    }

    /**
     * Scope untuk filter submission yang sudah dinilai
     */
    public function scopeGraded($query)
    {
        return $query->whereNotNull('score');
    }

    /**
     * Scope untuk filter submission yang belum dinilai
     */
    public function scopePending($query)
    {
        return $query->whereNull('score');
    }

    /**
     * Scope untuk filter submission terlambat
     */
    public function scopeLate($query)
    {
        return $query->where('status', 'late');
    }
}
