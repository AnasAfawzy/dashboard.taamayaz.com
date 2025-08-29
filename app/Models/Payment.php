<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'price',
        'payment_method',
        'payment_id',
        'payment_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
     public function father()
    {
        return $this->belongsTo(Father::class, 'user_id', 'id');
    }
    

    public function course()
    {
        return $this->belongsTo(Course::class);

    }
}
