<?php

namespace App\Http\Controllers\Api;

use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\HeaderResource;
use App\Services\HeaderService;

class HeaderController extends Controller
{
    use HttpResponse;
    public function __construct(public HeaderService $headerService) {}
    public function index()
    {

        $headers = $this->headerService->index();
        return $this->simpleResponse($headers, HeaderResource::class);
    }
}
