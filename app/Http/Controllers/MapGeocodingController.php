<?php

namespace App\Http\Controllers;

use App\Services\MapGeocodingService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MapGeocodingController extends Controller
{
    public function __invoke(Request $request, MapGeocodingService $geocoding): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        try {
            $coordinates = $geocoding->geocode($validated['query']);
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Map geocoding provider is unavailable.', [
                'exception' => $exception,
            ]);

            return response()->json([
                'message' => 'Pencarian lokasi sementara tidak tersedia.',
            ], 503);
        }

        return response()->json(['coordinates' => $coordinates]);
    }
}
