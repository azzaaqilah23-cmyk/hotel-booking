<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\WeatherService;

class WeatherApiController extends Controller
{
    public function index(WeatherService $weatherService)
    {
        $weather = $weatherService->getWeather('Malang');

        return response()->json([
            'success' => true,
            'message' => 'Data cuaca berhasil diambil',
            'data' => $weather
        ]);
    }
}