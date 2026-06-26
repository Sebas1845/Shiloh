<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MapboxService
{
    public function reverseGeocode(float $latitude, float $longitude): array
    {
        $token = config('services.mapbox.secret_token');

        $response = Http::timeout(15)->get(
            "https://api.mapbox.com/search/geocode/v6/reverse",
            [
                'longitude' => $longitude,
                'latitude' => $latitude,
                'access_token' => $token,
                'language' => 'es',
                'country' => config('app.mapbox_country', 'CO'),
            ]
        );

        $response->throw();

        return $response->json();
    }
}