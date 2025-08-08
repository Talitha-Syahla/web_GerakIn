<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoogleAuthToken extends Model
{
    use HasFactory;

    protected $table = 'oauth_tokens';

    protected $fillable = [
        'user_id',
        'service',
        'token_data',
    ];

    // Ini adalah kunci untuk enkripsi/dekripsi otomatis.
    protected $casts = [
        'token_data' => 'encrypted:array',
    ];
}
