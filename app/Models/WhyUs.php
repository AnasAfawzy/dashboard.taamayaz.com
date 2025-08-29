<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyUs extends Model
{
    protected $fillable = [
        'main_title_en',
        'main_title_ar',
        'description_en',
        'description_ar',
        'image',
    ];
}