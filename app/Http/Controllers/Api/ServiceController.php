<?php

namespace App\Http\Controllers\Api;

use App\Models\Service;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use App\Services\ServiceService;
use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;

class ServiceController extends Controller
{
    use HttpResponse;
    public function __construct(public ServiceService $ServiceService){}

    public function index()
    {

        $service = $this->ServiceService->index();
        return $this->simpleResponse($service,ServiceResource::class);


    }
}
