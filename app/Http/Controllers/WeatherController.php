<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function current(Request $request)
    {
        $apiKey = config('services.openweather.key');

        if (!$apiKey) {
            return response()->json(['error' => 'OpenWeather API key not configured.'], 500);
        }

        $lat = $request->query('lat', 10.13);
        $lon = $request->query('lon', 124.846);
        $cacheKey = 'weather.current.' . $lat . '.' . $lon;

        $payload = Cache::remember($cacheKey, 300, function () use ($lat, $lon, $apiKey) {
            $response = Http::timeout(6)->get('https://api.openweathermap.org/data/2.5/weather', [
                'lat' => $lat,
                'lon' => $lon,
                'appid' => $apiKey,
                'units' => 'metric',
            ]);

            if (!$response->successful()) {
                return ['error' => 'Unable to fetch weather data.'];
            }

            $data = $response->json();
            $rain = data_get($data, 'rain.1h', data_get($data, 'rain.3h', 0));
            $temp = data_get($data, 'main.temp');
            $condition = data_get($data, 'weather.0.description', 'Clear');
            $risk = $this->classifyRisk($rain, $condition);

            return [
                'status' => $risk['label'],
                'meta' => $risk['message'] . ' • ' . number_format($temp, 1) . '°C • ' . ucfirst($condition),
                'raw' => [
                    'rain' => $rain,
                    'temperature' => $temp,
                    'condition' => $condition,
                ],
            ];
        });

        if (isset($payload['error'])) {
            return response()->json(['error' => $payload['error']], 502);
        }

        return response()->json($payload);
    }

    protected function classifyRisk($rain, $condition)
    {
        if ($rain > 10 || str_contains(strtolower($condition), 'thunderstorm')) {
            return ['label' => 'High Risk', 'message' => 'Heavy rainfall detected'];
        }

        if ($rain > 2 || str_contains(strtolower($condition), 'shower') || str_contains(strtolower($condition), 'rain')) {
            return ['label' => 'Moderate', 'message' => 'Rainfall measured'];
        }

        return ['label' => 'Stable', 'message' => 'Light weather conditions'];
    }
}
