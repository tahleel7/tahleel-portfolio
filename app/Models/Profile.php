<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'badge_title',
        'hero_title',
        'hero_subtitle',
        'hero_bio',
        'about_heading',
        'about_text',
        'profile_image',
        'hero_bg_image',
        'cv_file',
        'email',
        'phone',
        'location',
        'facebook_url',
        'linkedin_url',
        'youtube_url',
    ];
}
