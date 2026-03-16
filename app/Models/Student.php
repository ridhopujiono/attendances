<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'fingerprint_id',
        'nisn',
        'full_name',
        'class_room',
        'parent_phone',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
