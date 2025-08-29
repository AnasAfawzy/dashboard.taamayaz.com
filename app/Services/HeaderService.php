<?php

namespace App\Services;

use App\Models\Header;

class HeaderService
{
    public function index()
    {
        $user = Header::all();
        return $user;
    }
}
