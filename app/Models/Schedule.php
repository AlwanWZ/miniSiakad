<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_name',
        'course_code',
        'lecturer',
        'day',
        'start_time',
        'end_time',
        'room',
        'credits',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
