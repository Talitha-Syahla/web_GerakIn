<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLatihanProgress extends Model
{
    use HasFactory;

    protected $table = 'user_latihan_progress';

    protected $fillable = [
        'user_id',
        'hari_ke',
        'minggu_ke',
        'bpm',
        'status_selesai',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
