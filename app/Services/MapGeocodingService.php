<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MapGeocodingService
{
    private const ENDPOINT = 'https://nominatim.openstreetmap.org/search';

    /**
     * @return array{latitude: float, longitude: float}|null
     */
    public function geocode(string $query): ?array
    {
        $query = Str::squish($query);
        $cacheKey = 'map-geocode:'.hash('sha256', Str::lower($query));
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return $this->coordinatesFromCache($cached);
        }

        return Cache::lock('map-geocode:nominatim:lock', 20)->block(25, function () use ($cacheKey, $query): ?array {
            $cached = Cache::get($cacheKey);

            if (is_array($cached)) {
                return $this->coordinatesFromCache($cached);
            }

            $lastRequestAt = Cache::get('map-geocode:nominatim:last-request');
            $waitSeconds = is_numeric($lastRequestAt)
                ? 1.05 - (microtime(true) - (float) $lastRequestAt)
                : 0;

            if ($waitSeconds > 0) {
                usleep((int) ceil($waitSeconds * 1_000_000));
            }

            Cache::put('map-geocode:nominatim:last-request', microtime(true), now()->addMinute());

            $results = $this->request()
                ->get(self::ENDPOINT, [
                    'q' => $query,
                    'format' => 'jsonv2',
                    'limit' => 1,
                    'countrycodes' => 'id',
                ])
                ->throw()
                ->json();

            $candidate = is_array($results) ? ($results[0] ?? null) : null;
            $coordinates = $this->coordinatesFromResult($candidate);
            $cacheValue = $coordinates ?? ['latitude' => null, 'longitude' => null];

            Cache::put($cacheKey, $cacheValue, now()->addDays(30));

            return $coordinates;
        });
    }

    private function request(): PendingRequest
    {
        return Http::acceptJson()
            ->withUserAgent(config('app.name').' Map geocoder ('.config('app.url').')')
            ->connectTimeout(3)
            ->timeout(6);
    }

    /**
     * @return array{latitude: float, longitude: float}|null
     */
    private function coordinatesFromResult(mixed $candidate): ?array
    {
        if (! is_array($candidate) || ! is_numeric($candidate['lat'] ?? null) || ! is_numeric($candidate['lon'] ?? null)) {
            return null;
        }

        $latitude = (float) $candidate['lat'];
        $longitude = (float) $candidate['lon'];

        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            return null;
        }

        return ['latitude' => $latitude, 'longitude' => $longitude];
    }

    /**
     * @param  array<string, mixed>  $cached
     * @return array{latitude: float, longitude: float}|null
     */
    private function coordinatesFromCache(array $cached): ?array
    {
        if (! is_numeric($cached['latitude'] ?? null) || ! is_numeric($cached['longitude'] ?? null)) {
            return null;
        }

        return [
            'latitude' => (float) $cached['latitude'],
            'longitude' => (float) $cached['longitude'],
        ];
    }
}
