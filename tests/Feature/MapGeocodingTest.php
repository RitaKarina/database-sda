<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MapGeocodingTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_map_geocoding_returns_and_caches_coordinates(): void
    {
        Cache::flush();
        Http::preventStrayRequests();
        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([
                ['lat' => '-8.5', 'lon' => '117.4'],
            ]),
        ]);
        $query = 'Kabupaten Sumbawa, Nusa Tenggara Barat, Indonesia';

        $this->actingAs(User::factory()->create())
            ->getJson(route('maps.geocode', ['query' => $query]))
            ->assertOk()
            ->assertExactJson([
                'coordinates' => ['latitude' => -8.5, 'longitude' => 117.4],
            ]);

        $this->getJson(route('maps.geocode', ['query' => $query]))
            ->assertOk()
            ->assertExactJson([
                'coordinates' => ['latitude' => -8.5, 'longitude' => 117.4],
            ]);

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request): bool => $request->hasHeader('User-Agent')
            && str_starts_with($request->url(), 'https://nominatim.openstreetmap.org/search'));
    }

    public function test_not_found_geocoding_results_are_cached(): void
    {
        Cache::flush();
        Http::preventStrayRequests();
        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([]),
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson(route('maps.geocode', ['query' => 'Desa Tidak Ada Sumbawa']))
            ->assertOk()
            ->assertExactJson(['coordinates' => null]);

        $this->getJson(route('maps.geocode', ['query' => 'Desa Tidak Ada Sumbawa']))
            ->assertOk()
            ->assertExactJson(['coordinates' => null]);

        Http::assertSentCount(1);
    }

    public function test_upstream_geocoding_failures_return_service_unavailable(): void
    {
        Cache::flush();
        Http::preventStrayRequests();
        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([], 503),
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson(route('maps.geocode', ['query' => 'Kabupaten Sumbawa']))
            ->assertServiceUnavailable()
            ->assertJsonPath('message', 'Pencarian lokasi sementara tidak tersedia.');
    }

    public function test_map_geocoding_requires_authentication(): void
    {
        Http::preventStrayRequests();

        $this->get(route('maps.geocode', ['query' => 'Kabupaten Sumbawa']))
            ->assertRedirect(route('login'));
    }
}
