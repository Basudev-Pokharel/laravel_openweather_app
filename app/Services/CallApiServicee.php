<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Request;


class CallApiServicee
{
    protected $apiKey;
    // public $apiKey = config('services.openweather.key');
    // public $apiUrl = "http://api.openweathermap.org/data/2.5/weather?q={$city}&units=metric&appid={$apiKey}";

    public function __construct()
    {
        $this->apiKey = config('services.openweather.key');
    }
    public function getWeather($city)
    {
        $apiKey = $this->apiKey;
        $apiUrl = "http://api.openweathermap.org/data/2.5/weather?q={$city}&units=metric&appid={$apiKey}";;
        $response = Http::get($apiUrl, [
            'q' => $city,
            'units' => 'metric',
            'appid' => $this->apiKey,
        ]);
        return $response->json();
    }
}
