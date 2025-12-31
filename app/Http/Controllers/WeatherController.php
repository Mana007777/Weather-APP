<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function show(Request $request)
    {
        $lat = $request->query('lat');
        $lon = $request->query('lon');

        if ($lat && $lon) {
            $weather = $this->getWeatherByCoords($lat, $lon);
        } else {
           $weather = $this->getWeatherByCity('New York');

        }

        return view('welcome', compact('weather'));
    }

    public function fetchByCoords(Request $request)
    {
        $lat = $request->query('lat');
        $lon = $request->query('lon');

        if (!$lat || !$lon) {
            return response()->json(['error' => 'Coordinates required'], 400);
        }

        $weather = $this->getWeatherByCoords($lat, $lon);

        return response()->json($weather);
    }

    private function getWeatherByCoords($lat, $lon)
    {
        $apiKey = '8dcb979bd47b969fd73be8ad3919c4c9';

        $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
            'lat' => $lat,
            'lon' => $lon,
            'appid' => $apiKey,
            'units' => 'metric',
        ]);

        return $response->successful() ? $response->json() : null;
    }

    private function getWeatherByCity($city)
    {
        $apiKey = '8dcb979bd47b969fd73be8ad3919c4c9';

        $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
            'q' => $city,
            'appid' => $apiKey,
            'units' => 'metric',
        ]);

        return $response->successful() ? $response->json() : null;
    }

}
