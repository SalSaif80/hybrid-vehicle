<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerOpinion extends Model
{
    use HasFactory;

    protected $fillable = [
        'username', 'job', 'experience', 'rating', 'is_enabled',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'rating' => 'integer',
    ];
}
