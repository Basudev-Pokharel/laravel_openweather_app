<?php

namespace App\Http\Controllers;

use App\Services\CallApiServicee;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    protected $apiService;
    public function __construct(CallApiServicee $apiService)
    {
        $this->apiService = $apiService;
    }

    public function index(Request $request)
    {
        // $city = $request->query('city', '');
        $city = $request->city;

        $weatherData = [];

        $error = null;

        if (!empty($city)) {

            try {
                $weatherData = $this->apiService->getWeather($city);
                // dd($weatherData);

                if (empty($weatherData)) {

                    $error = 'City not found or API error.';
                }
            } catch (\Exception $e) {

                $error = 'Error fetching weather data: ' . $e->getMessage();
            }
        }

        return view('welcome', [

            'city' => $city,

            'weatherData' => $weatherData,

            'error' => $error,

        ]);
    }
}
