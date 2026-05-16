<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'feedback_message',
        'user_image',
        'status',
        'added_by',
        'updated_by',
    ];
}
