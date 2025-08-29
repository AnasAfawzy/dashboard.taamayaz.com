<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'image',
        'name_ar',
        'name_en',
        'description_ar',
        'description_en',
    ];
}
