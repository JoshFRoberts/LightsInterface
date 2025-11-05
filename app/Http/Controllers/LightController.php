<?php

namespace App\Http\Controllers;

use App\Services\LightService;

class LightController extends Controller
{
    public function __construct(
        ){
        $this->lightService = new LightService();
    }

    private LightService $lightService;
    public function index()
    {
        $res = $this->lightService->getLights();
        return $res;
    }

    public function view($lampID)
    {
        $res = $this->lightService->getLight($lampID);
        return $res;
    }

    public function switch($lampID)
    {
        $res = $this->lightService->switchLight($lampID);
        return $res;
    }
}
