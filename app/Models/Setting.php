<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'image',
        'description_ar',
        'description_en',
        'facebook',
        'twitter',
        'youtube',
        'tiktok',
        'instagram',
        'telegram',
        'whatsapp',
        'snapchat',
        'image_courses',
        'image_instructors',
        'image_about_us'
    ];
}
