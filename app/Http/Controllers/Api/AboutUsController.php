<?php

namespace App\Http\Controllers\Api;

use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use App\Services\AboutUsService;
use App\Http\Controllers\Controller;
use App\Http\Resources\AboutUsResource;

class AboutUsController extends Controller
{
    use HttpResponse;
    public function __construct(public AboutUsService $AboutUsService){}

    public function index()
    {
        $about_us = $this->AboutUsService->index();
        return $this->simpleResponse($about_us,AboutUsResource::class);

    }
}
