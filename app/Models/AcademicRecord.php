<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'semester',
        'ip_semester',
        'ipk',
        'total_sks_taken',
        'total_sks_completed',
        'prodi',
    ];

    protected $casts = [
        'ip_semester' => 'decimal:2',
        'ipk' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
