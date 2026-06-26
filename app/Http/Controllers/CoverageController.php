<?php

namespace App\Http\Controllers;

use App\Services\AddressCoverageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CoverageController extends Controller
{
    public function check(Request $request, AddressCoverageService $coverageService): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $result = $coverageService->check(
            (float) $validated['latitude'],
            (float) $validated['longitude']
        );

        return response()->json($result);
    }
}