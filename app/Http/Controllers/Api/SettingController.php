<?php

namespace App\Http\Controllers\Api;

use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use App\Services\SettingService;
use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;

class SettingController extends Controller
{
    use HttpResponse;
    public function __construct(public SettingService $settingService){}

    public function index()
    {

        $setting = $this->settingService->index();
        return $this->simpleResponse($setting , SettingResource::class);


    }
}
