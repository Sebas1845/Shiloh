<?php

namespace App\Services;

use App\Models\Branch;

class AddressCoverageService
{
    public function check(float $customerLatitude, float $customerLongitude): array
    {
        $branches = Branch::query()
            ->where('is_active', true)
            ->where('delivery_enabled', true)
            ->get();

        $bestOption = null;

        foreach ($branches as $branch) {
            $distance = $this->calculateDistanceInKm(
                $customerLatitude,
                $customerLongitude,
                (float) $branch->latitude,
                (float) $branch->longitude
            );

            if ($distance > (float) $branch->delivery_max_radius_km) {
                continue;
            }

            $deliveryPrice = $this->calculateDeliveryPrice($branch, $distance);

            $option = [
                'branch_id' => $branch->id,
                'branch_name' => $branch->name,
                'distance_km' => round($distance, 2),
                'delivery_price' => $deliveryPrice,
                'is_free_delivery' => $deliveryPrice <= 0,
            ];

            if ($bestOption === null || $option['distance_km'] < $bestOption['distance_km']) {
                $bestOption = $option;
            }
        }

        if (! $bestOption) {
            return [
                'has_coverage' => false,
                'message' => 'Actualmente no tenemos cobertura para esta dirección.',
                'branch' => null,
            ];
        }

        return [
            'has_coverage' => true,
            'message' => $bestOption['is_free_delivery']
                ? 'Tu domicilio está dentro del rango gratis.'
                : 'Tu domicilio tiene costo adicional por distancia.',
            'branch' => $bestOption,
        ];
    }

    private function calculateDeliveryPrice(Branch $branch, float $distanceKm): float
    {
        $basePrice = (float) $branch->delivery_base_price;
        $freeRadius = (float) $branch->delivery_free_radius_km;
        $extraKmPrice = (float) $branch->delivery_extra_km_price;

        if ($distanceKm <= $freeRadius) {
            return 0;
        }

        $extraKm = $distanceKm - $freeRadius;

        return round($basePrice + ($extraKm * $extraKmPrice), 2);
    }

    private function calculateDistanceInKm(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {
        $earthRadiusKm = 6371;

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($lat1))
            * cos(deg2rad($lat2))
            * sin($lonDelta / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }
}