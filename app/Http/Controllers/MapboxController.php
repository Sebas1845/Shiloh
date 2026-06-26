<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MapboxController extends Controller
{
    public function searchAddress(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:255'],
        ]);

        $token = config('services.mapbox.secret_token')
            ?: config('services.mapbox.public_token');

        if (! $token) {
            return response()->json([
                'message' => 'Mapbox token no configurado.',
            ], 422);
        }

        $response = Http::timeout(15)->get(
            'https://api.mapbox.com/search/geocode/v6/forward',
            [
                'q' => $validated['query'],
                'country' => 'CO',
                'language' => 'es',
                'limit' => 5,
                'access_token' => $token,
            ]
        );

        if (! $response->successful()) {
            return response()->json([], 422);
        }

        $features = collect($response->json('features', []))
            ->map(function (array $feature): array {
                $properties = $feature['properties'] ?? [];
                $coordinates = $feature['geometry']['coordinates'] ?? [null, null];
                $context = $properties['context'] ?? [];

                return [
                    'id' => $feature['id'] ?? null,
                    'label' => $properties['full_address']
                        ?? $properties['place_formatted']
                        ?? $properties['name']
                        ?? 'Dirección',
                    'address' => $properties['full_address']
                        ?? $properties['place_formatted']
                        ?? $properties['name']
                        ?? null,
                    'city' => $context['place']['name']
                        ?? $context['locality']['name']
                        ?? null,
                    'state' => $context['region']['name'] ?? null,
                    'latitude' => $coordinates[1] ?? null,
                    'longitude' => $coordinates[0] ?? null,
                ];
            })
            ->filter(fn (array $item): bool => filled($item['latitude']) && filled($item['longitude']))
            ->values();

        return response()->json($features);
    }

    public function reverseGeocode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $token = config('services.mapbox.secret_token')
            ?: config('services.mapbox.public_token');

        if (! $token) {
            return response()->json([
                'message' => 'Mapbox token no configurado.',
            ], 422);
        }

        $response = Http::timeout(15)->get(
            'https://api.mapbox.com/search/geocode/v6/reverse',
            [
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'country' => 'CO',
                'language' => 'es',
                'access_token' => $token,
            ]
        );

        if (! $response->successful()) {
            return response()->json([], 422);
        }

        $feature = collect($response->json('features', []))->first();

        if (! $feature) {
            return response()->json([]);
        }

        $properties = $feature['properties'] ?? [];
        $context = $properties['context'] ?? [];

        return response()->json([
            'address' => $properties['full_address']
                ?? $properties['place_formatted']
                ?? $properties['name']
                ?? null,
            'city' => $context['place']['name']
                ?? $context['locality']['name']
                ?? null,
            'state' => $context['region']['name'] ?? null,
        ]);
    }
}