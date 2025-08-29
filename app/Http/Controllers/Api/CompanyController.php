<?php

namespace App\Http\Controllers\Api;

use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use App\Services\CompanyService;
use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyResource;

class CompanyController extends Controller
{
    use HttpResponse;
    public function __construct(public CompanyService $companyService){}

    public function index()
    {

        $company = $this->companyService->index();
        return $this->simpleResponse($company,CompanyResource::class);


    }
}
