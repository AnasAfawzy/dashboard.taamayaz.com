<?php

namespace App\Services;

use App\Models\WhyUs;

class Why_usService
{
    public function index()
    {
        $user = WhyUs::all();
        return $user;
    }
}
