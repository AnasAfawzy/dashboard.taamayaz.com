<?php
namespace App\Services;


use App\Models\Setting;



class SettingService
{
    public function index()
    {
        $user = Setting::all();
        return $user;
    }




}
