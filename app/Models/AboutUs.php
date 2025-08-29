<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $fillable = [
        'main_title_ar',
        'main_title_en',
        'main_description_ar',
        'main_description_en',

        'title_one_ar',
        'title_one_en',
        'description_one_ar',
        'description_one_en',

        'title_two_ar',
        'title_two_en',
        'description_two_ar',
        'description_two_en',

        'title_three_ar',
        'title_three_en',
        'description_three_ar',
        'description_three_en',


        'title_four_ar',
        'title_four_en',
        'description_four_ar',
        'description_four_en',

        'logo',
        'image'
    ];
}
