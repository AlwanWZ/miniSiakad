<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DosenSchedule extends Model
{
    use HasFactory;

    protected $table = 'dosen_schedules';

    protected $fillable = [
        'user_id',
        'course_id',
        'day',
        'start_time',
        'end_time',
        'room',
        'class_name',
    ];

    protected $casts = [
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
}
