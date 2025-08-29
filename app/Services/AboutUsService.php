<?php
namespace App\Services;


use App\Models\AboutUs;



class AboutUsService
{
    public function index()
    {
        $user = AboutUs::all();
        return $user;
    }




}
