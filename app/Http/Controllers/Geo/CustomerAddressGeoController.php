<?php

namespace App\Http\Controllers\Geo;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use App\Services\AddressCoverageService;
use App\Services\MapboxService;
use Illuminate\Http\Request;

class CustomerAddressGeoController extends Controller
{
    public function validateAddress(Request $request, AddressCoverageService $coverageService)
    {
        $data = $request->validate([
            'city' => ['required', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'zone_type' => ['nullable', 'string', 'max:30'],
            'zone_name' => ['nullable', 'string', 'max:140'],
            'address_line' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);

        $result = $coverageService->validate($data);

        return response()->json($result, $result['covered'] ? 200 : 422);
    }

    public function reverseGeocode(Request $request, MapboxService $mapboxService)
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $result = $mapboxService->reverseGeocode(
            (float) $data['latitude'],
            (float) $data['longitude']
        );

        return response()->json($result);
    }

    public function coverageZones()
    {
        $zones = DeliveryZone::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get([
                'id',
                'name',
                'city',
                'state',
                'base_fee',
                'free_delivery_min_total',
                'max_distance_km',
                'estimated_time_min',
                'estimated_time_max',
            ]);

        return response()->json($zones);
    }
}