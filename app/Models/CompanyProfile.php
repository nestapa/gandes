<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'header_title',
        'header_content',
        'header_image',
        'video_url',
        'vision_title',
        'vision_content',
        'vision_image',
        'count_project',
        'count_team',
        'count_review',
        'address',
        'email',
        'phone',
        'open_hours',
        'map_embed_code',
        'footer_description',
    ];
}
