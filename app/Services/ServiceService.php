<?php
namespace App\Services;


use App\Models\Service;



class ServiceService
{
    public function index()
    {
        $user = Service::all();
        return $user;
    }




}
