<?php
namespace App\Services;


use App\Models\Company;



class CompanyService
{
    public function index()
    {
        $user = Company::all();
        return $user;
    }




}
