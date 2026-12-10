<?php

namespace Tests\Feature;

use App\Models\Bendungan;
use App\Models\DaerahIrigasi;
use App\Models\Embung;
use App\Models\Kabupaten;
use App\Models\SubKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_chart_data_contains_all_condition_categories_across_infrastructure_tables(): void
    {
        $user = User::factory()->create();

        foreach (['Baik', 'Rusak Ringan', 'Rusak Sedang', 'Rusak Berat'] as $condition) {
            Embung::query()->create([
                'nama_embung' => 'Embung '.$condition,
                'kondisi' => $condition,
                'status_publikasi' => 'publik',
            ]);
        }

        $kabupaten = Kabupaten::query()->create([
            'nama_kabupaten' => 'Kabupaten Uji',
        ]);

        Bendungan::query()->create([
            'nama_bendungan' => 'Bendungan Baik',
            'kabupaten_id' => $kabupaten->id,
            'kecamatan' => 'Kecamatan Uji',
            'kondisi' => 'Baik',
            'status_publikasi' => 'publik',
        ]);

        $this->actingAs($user)
            ->getJson(route('dashboard.chart-data'))
            ->assertOk()
            ->assertExactJson([
                'labels' => ['Baik', 'Rusak Ringan', 'Rusak Sedang', 'Rusak Berat'],
                'values' => [2, 1, 1, 1],
            ]);
    }

    public function test_chart_data_returns_zeroes_when_no_infrastructure_has_a_condition(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson(route('dashboard.chart-data'))
            ->assertOk()
            ->assertExactJson([
                'labels' => ['Baik', 'Rusak Ringan', 'Rusak Sedang', 'Rusak Berat'],
                'values' => [0, 0, 0, 0],
            ]);
    }

    public function test_chart_data_requires_authentication(): void
    {
        $this->get(route('dashboard.chart-data'))
            ->assertRedirect(route('login'));
    }

    public function test_module_status_endpoint_only_counts_published_data(): void
    {
        Storage::fake('public');

        $emptyResponse = $this->getJson(route('api.status-modul'));
        $emptyResponse->assertOk()
            ->assertJsonPath('modules.peta.available', false)
            ->assertJsonPath('modules.peta.label', 'Belum tersedia')
            ->assertJsonPath('modules.teknis.available', false)
            ->assertJsonPath('modules.teknis.label', 'Belum tersedia')
            ->assertJsonPath('modules.lainnya.available', false)
            ->assertJsonPath('modules.lainnya.label', 'Belum tersedia');

        $daerahIrigasi = DaerahIrigasi::query()->create([
            'nama_di' => 'DI Uji Status',
        ]);

        $this->getJson(route('api.status-modul'))
            ->assertOk()
            ->assertJsonPath('modules.teknis.available', false);

        $daerahIrigasi->update([
            'status_publikasi' => 'publik',
            'peta_skema_path' => 'peta/di-uji.png',
        ]);

        $this->getJson(route('api.status-modul'))
            ->assertOk()
            ->assertJsonPath('modules.peta.available', false)
            ->assertJsonPath('modules.teknis.label', 'Tersedia')
            ->assertJsonPath('modules.lainnya.label', 'Publik');

        Storage::disk('public')->put('peta/di-uji.png', 'fake map data');

        $this->getJson(route('api.status-modul'))
            ->assertOk()
            ->assertJsonPath('modules.peta.available', true)
            ->assertJsonPath('modules.peta.label', 'Aktif');

        $daerahIrigasi->update(['status_publikasi' => 'draft']);

        $this->getJson(route('api.status-modul'))
            ->assertOk()
            ->assertJsonPath('modules.peta.available', false)
            ->assertJsonPath('modules.teknis.available', false)
            ->assertJsonPath('modules.lainnya.available', false);
    }

    public function test_public_home_only_renders_published_infrastructure(): void
    {
        DaerahIrigasi::query()->create([
            'nama_di' => 'DI Draft',
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('data-status-url="'.route('api.status-modul').'"', false)
            ->assertDontSee('DI Draft');

        DaerahIrigasi::query()->where('nama_di', 'DI Draft')->update([
            'status_publikasi' => 'publik',
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('DI Draft');
    }

    public function test_published_coordinates_activate_and_appear_in_the_map_panel(): void
    {
        $daerahIrigasi = DaerahIrigasi::query()->create([
            'nama_di' => 'DI Spasial Uji',
            'latitude' => '-8.7048080',
            'longitude' => '116.3775830',
        ]);

        $this->getJson(route('api.status-modul'))
            ->assertOk()
            ->assertJsonPath('modules.peta.available', false);

        $daerahIrigasi->update(['status_publikasi' => 'publik']);

        $this->getJson(route('api.status-modul'))
            ->assertOk()
            ->assertJsonPath('modules.peta.available', true)
            ->assertJsonPath('modules.peta.label', 'Aktif');

        $this->get(route('public.home', ['public_panel' => 'peta']))
            ->assertOk()
            ->assertSee('DI Spasial Uji')
            ->assertSee('-8.7048080')
            ->assertSee('116.3775830')
            ->assertSee('File peta belum diunggah');
    }

    public function test_admin_can_publish_and_hide_an_infrastructure_record(): void
    {
        $daerahIrigasi = DaerahIrigasi::query()->create([
            'nama_di' => 'DI Uji Publikasi',
        ]);

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.publication-status.update', [
                'module' => 'daerah-irigasi',
                'record' => $daerahIrigasi->id,
            ]), [
                'status_publikasi' => 'publik',
            ])
            ->assertRedirect(route('daerah-irigasi.index'));

        $this->assertDatabaseHas('daerah_irigasis', [
            'id' => $daerahIrigasi->id,
            'status_publikasi' => 'publik',
        ]);

        $this->patch(route('admin.publication-status.update', [
            'module' => 'daerah-irigasi',
            'record' => $daerahIrigasi->id,
        ]), [
            'status_publikasi' => 'draft',
        ])->assertRedirect(route('daerah-irigasi.index'));

        $this->assertDatabaseHas('daerah_irigasis', [
            'id' => $daerahIrigasi->id,
            'status_publikasi' => 'draft',
        ]);
    }

    public function test_dashboard_summarizes_publication_status_per_data_module(): void
    {
        DaerahIrigasi::query()->create([
            'nama_di' => 'DI Publik',
            'status_publikasi' => 'publik',
        ]);
        DaerahIrigasi::query()->create([
            'nama_di' => 'DI Draft',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('publicationSummaries', function (array $summaries): bool {
                return $summaries['Daerah Irigasi'] === [
                    'total' => 2,
                    'published' => 1,
                    'draft' => 1,
                ];
            });
    }

    public function test_dashboard_groups_packages_by_year_and_shows_package_summaries(): void
    {
        $kabupaten = Kabupaten::query()->create(['nama_kabupaten' => 'Kabupaten Uji']);
        DaerahIrigasi::query()->create(['nama_di' => 'DI Dashboard']);
        Embung::query()->create(['nama_embung' => 'Embung Dashboard']);
        Bendungan::query()->create([
            'nama_bendungan' => 'Bendungan Dashboard',
            'kabupaten_id' => $kabupaten->id,
            'kecamatan' => 'Kecamatan Uji',
        ]);

        $paket2026 = $this->createSubKegiatan('Paket Tahun 2026', 2026, 1500000);
        $paket2026->update([
            'kabupaten_id' => $kabupaten->id,
            'kontraktor' => 'Kontraktor Uji',
        ]);
        $this->createSubKegiatan('Paket Tahun 2025 A', 2025, 1250000);
        $this->createSubKegiatan('Paket Tahun 2025 B', 2025, 750000);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Paket Pekerjaan per Tahun')
            ->assertDontSee('Paket Tahun 2026')
            ->assertDontSee('Paket Tahun 2025 A')
            ->assertViewHas('totalIrigasi', 1)
            ->assertViewHas('totalEmbung', 1)
            ->assertViewHas('totalBendungan', 1);
    }

    public function test_dashboard_accordion_handles_a_single_year_and_empty_data(): void
    {
        $this->actingAs(User::factory()->create());

        $this->createSubKegiatan('Paket Tahun Tunggal', 2026);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Paket Pekerjaan per Tahun')
            ->assertDontSee('Paket Tahun Tunggal');

        SubKegiatan::query()->delete();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Paket Pekerjaan per Tahun');
    }

    public function test_dashboard_displays_loading_empty_and_error_states(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Memuat grafik...')
            ->assertSee('Belum ada data')
            ->assertSee('Gagal memuat data')
            ->assertSee('Coba lagi');
    }

    private function createSubKegiatan(string $name, int $year, float $budget = 1000000): SubKegiatan
    {
        return SubKegiatan::query()->create([
            'nama_sub_kegiatan' => $name,
            'tahun_anggaran' => $year,
            'pagu_anggaran' => $budget,
            'nilai_kontrak' => 900000,
            'sumber_dana' => 'APBD',
            'status_pekerjaan' => 'Sedang Berjalan',
        ]);
    }
}
