<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DosenNotification extends Model
{
    use HasFactory;

    protected $table = 'dosen_notifications';

    protected $fillable = [
        'user_id',
        'type',
        'content',
        'status',
        'sent_count',
    ];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
