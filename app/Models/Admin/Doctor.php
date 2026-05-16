<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialization',
        'image',
        'rating',
        'schedule',
        'status',
        'added_by',
        'updated_by',
    ];

    protected $casts = [
        'schedule' => 'array',
    ];
}
