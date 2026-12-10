<?php

namespace Tests\Feature;

use App\Models\DaerahIrigasi;
use App\Models\Embung;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmbungFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_embung_form_shows_linked_irrigation_year_and_location_fields(): void
    {
        $daerahIrigasi = DaerahIrigasi::query()->create([
            'nama_di' => 'DI Uji',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('embung.create'));

        $response->assertOk()
            ->assertSee('Nama D.I')
            ->assertSee('DI Uji')
            ->assertSee('Luas Layanan (Ha)')
            ->assertSee('Panjang Saluran (m)')
            ->assertSee('Tipe Konstruksi')
            ->assertSee('Riwayat Perencanaan (Tahun)')
            ->assertSee('2019')
            ->assertSee('2035')
            ->assertSee('id="embung-map"', false);

        $this->assertDatabaseHas('daerah_irigasis', ['id' => $daerahIrigasi->id]);
    }

    public function test_embung_fields_are_persisted_and_supported_by_edit_show_and_delete(): void
    {
        $user = User::factory()->create();
        $daerahIrigasi = DaerahIrigasi::query()->create([
            'nama_di' => 'DI Percontohan',
        ]);
        $payload = [
            'nama_embung' => 'Embung Uji',
            'daerah_irigasi_id' => $daerahIrigasi->id,
            'kabupaten' => ['Sumbawa'],
            'kecamatan' => ['Utan'],
            'desa' => 'Desa Uji',
            'volume_tampungan' => 1250.50,
            'luas_layanan' => 24.75,
            'panjang_saluran_m' => 850.25,
            'tipe_konstruksi' => 'Urugan tanah',
            'tahun_perencanaan' => 2026,
            'latitude' => -8.123456,
            'longitude' => 117.123456,
            'sumber_air' => 'Mata air',
            'tahun_pembangunan' => 2020,
            'kondisi' => 'Baik',
            'status_fungsi' => 'Aktif',
            'keterangan' => 'Catatan uji',
        ];

        $this->actingAs($user)
            ->post(route('embung.store'), $payload)
            ->assertRedirect();

        $embung = Embung::query()->where('nama_embung', 'Embung Uji')->firstOrFail();
        $this->assertDatabaseHas('embungs', [
            'id' => $embung->id,
            'daerah_irigasi_id' => $daerahIrigasi->id,
            'luas_genangan' => 24.75,
            'panjang_saluran_m' => 850.25,
            'tipe_konstruksi' => 'Urugan tanah',
            'tahun_perencanaan' => 2026,
        ]);
        $this->assertSame(24.75, $embung->luas_layanan);
        $this->assertSame('Sumbawa', $embung->kabupaten);

        $this->get(route('embung.show', $embung))
            ->assertOk()
            ->assertSee('DI Percontohan')
            ->assertSee('Luas Layanan (Ha)')
            ->assertSee('Urugan tanah');

        $this->get(route('embung.edit', $embung))
            ->assertOk()
            ->assertSee('value="24.75"', false)
            ->assertSee('value="850.25"', false);

        $this->put(route('embung.update', $embung), [
            ...$payload,
            'nama_embung' => 'Embung Uji Diperbarui',
            'luas_layanan' => 30,
        ])->assertRedirect(route('embung.show', $embung));

        $this->assertDatabaseHas('embungs', [
            'id' => $embung->id,
            'nama_embung' => 'Embung Uji Diperbarui',
            'luas_genangan' => 30,
        ]);

        $this->delete(route('embung.destroy', $embung))
            ->assertRedirect(route('embung.index'));

        $this->assertDatabaseMissing('embungs', ['id' => $embung->id]);
    }

    public function test_invalid_planning_year_and_coordinates_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('embung.create'))
            ->post(route('embung.store'), [
                'nama_embung' => 'Embung Invalid',
                'tahun_perencanaan' => 2036,
                'latitude' => 95,
                'longitude' => 181,
            ])
            ->assertRedirect(route('embung.create'))
            ->assertSessionHasErrors(['tahun_perencanaan', 'latitude', 'longitude']);

        $this->assertDatabaseMissing('embungs', ['nama_embung' => 'Embung Invalid']);
    }

    public function test_embung_print_all_preserves_active_search_and_region_filters(): void
    {
        $matchingEmbung = Embung::query()->create([
            'nama_embung' => 'Embung Sumbawa Utara',
            'kabupaten' => 'Sumbawa',
        ]);
        Embung::query()->create([
            'nama_embung' => 'Embung Lombok Barat',
            'kabupaten' => 'Lombok Barat',
        ]);

        $user = User::factory()->create();
        $filters = [
            'search' => 'Sumbawa',
            'kabupaten_id' => 'Sumbawa',
        ];

        $this->actingAs($user)
            ->get(route('embung.index', $filters))
            ->assertOk()
            ->assertSee('Cetak Semua')
            ->assertSee(route('embung.print-all', $filters))
            ->assertSee(route('embung.print', $matchingEmbung));

        $response = $this->actingAs($user)
            ->get(route('embung.print-all', [
                ...$filters,
            ]));

        $response->assertOk()
            ->assertViewIs('embung.print-list')
            ->assertSee('DINAS PUPR PROVINSI NUSA TENGGARA BARAT')
            ->assertSee('DAFTAR EMBUNG & TAMPUNGAN AIR')
            ->assertSee('Nama Embung: Sumbawa')
            ->assertSee('Kabupaten: Sumbawa')
            ->assertSee('Embung Sumbawa Utara')
            ->assertDontSee('Embung Lombok Barat')
            ->assertSee('Volume Tampungan (m³)');
    }

    public function test_embung_print_detail_displays_profile_and_planning_year_range(): void
    {
        $daerahIrigasi = DaerahIrigasi::query()->create([
            'nama_di' => 'DI Cetak Uji',
        ]);
        $embung = Embung::query()->create([
            'nama_embung' => 'Embung Cetak Uji',
            'daerah_irigasi_id' => $daerahIrigasi->id,
            'kabupaten' => 'Sumbawa',
            'kecamatan' => 'Utan',
            'desa' => 'Desa Uji',
            'volume_tampungan' => 1250.5,
            'luas_layanan' => 24.75,
            'panjang_saluran_m' => 850.25,
            'tipe_konstruksi' => 'Urugan tanah',
            'tahun_perencanaan' => 2026,
            'latitude' => -8.123456,
            'longitude' => 117.123456,
            'keterangan' => 'Catatan cetak',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('embung.print', $embung))
            ->assertOk()
            ->assertViewIs('embung.print-detail')
            ->assertSee('DINAS PUPR PROVINSI NUSA TENGGARA BARAT')
            ->assertSee('Embung Cetak Uji')
            ->assertSee('DI Cetak Uji')
            ->assertSee('Panjang Saluran (m)')
            ->assertSee('Urugan tanah')
            ->assertSee('Riwayat Perencanaan (2019–2035)')
            ->assertSee('2019')
            ->assertSee('2035')
            ->assertSee('Tahun perencanaan yang tercatat')
            ->assertSee('-8.123456')
            ->assertSee('117.123456');
    }
}
