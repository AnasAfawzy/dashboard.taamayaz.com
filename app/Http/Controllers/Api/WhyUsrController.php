<?php

namespace App\Http\Controllers\Api;

use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\WhyUsResource;
use App\Services\Why_usService;

class WhyUsrController extends Controller
{
    use HttpResponse;
    public function __construct(public Why_usService $why_usService) {}
    public function index()
    {

        $why_us = $this->why_usService->index();
        return $this->simpleResponse($why_us, WhyUsResource::class);
    }
}
