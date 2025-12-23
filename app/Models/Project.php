<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'image',
        'overview',
        'challenge',
        'solution',
        'project_date',
    ];

    protected $casts = [
        'project_date' => 'date',
    ];
}
