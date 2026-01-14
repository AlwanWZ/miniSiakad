<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code',
        'name',
        'credits',
        'semester',
        'class_count',
        'student_count',
    ];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tasks()
    {
        return $this->hasMany(DosenTask::class);
    }

    public function schedules()
    {
        return $this->hasMany(DosenSchedule::class);
    }

    /**
     * Get the lecturer's full name
     */
    public function getLecturerName()
    {
        return $this->dosen?->name ?? 'Unknown Lecturer';
    }
}
