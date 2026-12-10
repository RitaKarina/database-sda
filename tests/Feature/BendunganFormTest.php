<?php

namespace Tests\Feature;

use App\Models\Bendungan;
use App\Models\Kabupaten;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BendunganFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_bendungan_forms_include_dependent_regions_map_and_new_fields(): void
    {
        $kabupaten = Kabupaten::query()->create(['nama_kabupaten' => 'Sumbawa']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('bendungan.create'))
            ->assertOk()
            ->assertSee('kabupaten_id')
            ->assertSee('kecamatan')
            ->assertSee('desa')
            ->assertSee('DTA (km²)')
            ->assertSee('Luas Genangan (Ha)')
            ->assertSee('Volume Tampungan (m³)')
            ->assertSee('Irigasi (Ha)')
            ->assertSee('Ternak (ekor)')
            ->assertSee('Air Baku (kk)')
            ->assertSee('Air Baku (l/dt)')
            ->assertSee('PLTM (kW)')
            ->assertSee('Tahun Rehab')
            ->assertSee('waktu_rehab_mulai')
            ->assertSee('waktu_rehab_selesai')
            ->assertSee('id="bendungan-map"', false)
            ->assertSee('Sumbawa');

        $this->assertDatabaseHas('kabupatens', ['id' => $kabupaten->id]);
    }

    public function test_bendungan_data_can_be_created_edited_displayed_and_printed(): void
    {
        $kabupaten = Kabupaten::query()->create(['nama_kabupaten' => 'Sumbawa']);
        $user = User::factory()->create();
        $payload = [
            'nama_bendungan' => 'Bendungan Uji',
            'kabupaten_id' => $kabupaten->id,
            'kecamatan' => 'Moyo Hulu',
            'desa' => 'Desa Uji',
            'sungai' => 'Sungai Uji',
            'kapasitas_tampung' => 125000.50,
            'tinggi_bendungan' => 35.25,
            'tahun_mulai_operasi' => 2020,
            'luas_dta_km2' => 12.5,
            'luas_genangan_ha' => 45.75,
            'irigasi_ha' => 200.5,
            'ternak_ekor' => 250,
            'air_baku_kk' => 1500,
            'air_baku_debit_l_dtk' => 40.25,
            'pltm_kw' => 750,
            'tahun_rehab' => 2024,
            'waktu_rehab_mulai' => '2024-01-10',
            'waktu_rehab_selesai' => '2024-06-30',
            'latitude' => -8.123456,
            'longitude' => 117.123456,
            'kondisi' => 'Baik',
            'status_fungsi' => 'Berfungsi',
            'keterangan' => 'Catatan bendungan',
        ];

        $this->actingAs($user)
            ->post(route('bendungan.store'), $payload)
            ->assertRedirect(route('bendungan.index'));

        $bendungan = Bendungan::query()->where('nama_bendungan', 'Bendungan Uji')->firstOrFail();
        $this->assertDatabaseHas('bendungans', [
            'id' => $bendungan->id,
            'desa' => 'Desa Uji',
            'luas_dta_km2' => 12.5,
            'luas_genangan_ha' => 45.75,
            'irigasi_ha' => 200.5,
            'ternak_ekor' => 250,
            'air_baku_kk' => 1500,
            'air_baku_debit_l_dtk' => 40.25,
            'pltm_kw' => 750,
            'tahun_rehab' => 2024,
            'latitude' => -8.123456,
            'longitude' => 117.123456,
        ]);

        $this->get(route('bendungan.show', $bendungan))
            ->assertOk()
            ->assertSee('Desa Uji')
            ->assertSee('DTA (km²)')
            ->assertSee('Irigasi (Ha)')
            ->assertSee('2024')
            ->assertSee('Cetak PDF');

        $this->get(route('bendungan.edit', $bendungan))
            ->assertOk()
            ->assertSee('data-selected="Moyo Hulu"', false)
            ->assertSee('2024-01-10')
            ->assertSee('value="-8.123456"', false);

        $this->get(route('bendungan.print', $bendungan))
            ->assertOk()
            ->assertViewIs('bendungan.print')
            ->assertSee('DINAS PUPR PROVINSI NUSA TENGGARA BARAT')
            ->assertSee('Bendungan Uji')
            ->assertSee('DTA (km²)')
            ->assertSee('Air Baku (l/dt)')
            ->assertSee('Waktu Pelaksanaan Rehab');

        $this->get(route('bendungan.export', $bendungan))->assertOk();

        $this->put(route('bendungan.update', $bendungan), [
            ...$payload,
            'nama_bendungan' => 'Bendungan Uji Diperbarui',
            'desa' => 'Desa Diperbarui',
        ])->assertRedirect(route('bendungan.index'));

        $this->assertDatabaseHas('bendungans', [
            'id' => $bendungan->id,
            'nama_bendungan' => 'Bendungan Uji Diperbarui',
            'desa' => 'Desa Diperbarui',
        ]);
    }

    public function test_bendungan_rejects_negative_values_invalid_years_coordinates_and_reversed_rehab_period(): void
    {
        $kabupaten = Kabupaten::query()->create(['nama_kabupaten' => 'Sumbawa']);

        $this->actingAs(User::factory()->create())
            ->from(route('bendungan.create'))
            ->post(route('bendungan.store'), [
                'nama_bendungan' => 'Bendungan Invalid',
                'kabupaten_id' => $kabupaten->id,
                'kecamatan' => 'Moyo Hulu',
                'kondisi' => 'Baik',
                'status_fungsi' => 'Berfungsi',
                'luas_dta_km2' => -1,
                'ternak_ekor' => -1,
                'tahun_rehab' => 2036,
                'tahun_mulai_operasi' => 1700,
                'waktu_rehab_mulai' => '2025-06-01',
                'waktu_rehab_selesai' => '2025-05-01',
                'latitude' => 91,
                'longitude' => 181,
            ])
            ->assertRedirect(route('bendungan.create'))
            ->assertSessionHasErrors([
                'luas_dta_km2',
                'ternak_ekor',
                'tahun_rehab',
                'tahun_mulai_operasi',
                'waktu_rehab_selesai',
                'latitude',
                'longitude',
            ]);

        $this->assertDatabaseMissing('bendungans', ['nama_bendungan' => 'Bendungan Invalid']);
    }

    public function test_bendungan_list_calculates_field_completeness_and_shows_di_style_layout(): void
    {
        $kabupaten = Kabupaten::query()->create(['nama_kabupaten' => 'Sumbawa']);
        $bendungan = Bendungan::query()->create([
            'nama_bendungan' => 'Bendungan Kelengkapan',
            'kabupaten_id' => $kabupaten->id,
            'kecamatan' => 'Moyo Hulu',
            'desa' => 'Desa Uji',
            'kondisi' => 'Baik',
            'status_fungsi' => 'Berfungsi',
        ]);

        $this->assertSame(26, $bendungan->kelengkapan_data);

        $this->actingAs(User::factory()->create())
            ->get(route('bendungan.index'))
            ->assertOk()
            ->assertSee('Data Bendungan')
            ->assertSee('Kabupaten &amp; Kecamatan', false)
            ->assertSee('Bendungan Kelengkapan')
            ->assertSee('Sumbawa')
            ->assertSee('Moyo Hulu / Desa Uji')
            ->assertSee('Kelengkapan Data')
            ->assertSee('26%')
            ->assertSee('style="width: 26%;"', false);
    }

    public function test_edit_preserves_an_existing_kecamatan_that_is_not_in_the_lookup_table(): void
    {
        $kabupaten = Kabupaten::query()->create(['nama_kabupaten' => 'Sumbawa']);
        $bendungan = Bendungan::query()->create([
            'nama_bendungan' => 'Bendungan Lama',
            'kabupaten_id' => $kabupaten->id,
            'kecamatan' => 'Kecamatan Lama',
            'kondisi' => 'Baik',
            'status_fungsi' => 'Berfungsi',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('bendungan.edit', $bendungan))
            ->assertOk()
            ->assertSee('data-selected="Kecamatan Lama"', false);

        $this->put(route('bendungan.update', $bendungan), [
            'nama_bendungan' => 'Bendungan Lama Diperbarui',
            'kabupaten_id' => $kabupaten->id,
            'kecamatan' => 'Kecamatan Lama',
            'desa' => 'Desa Baru',
            'kondisi' => 'Baik',
            'status_fungsi' => 'Berfungsi',
        ])->assertRedirect(route('bendungan.index'));

        $this->assertDatabaseHas('bendungans', [
            'id' => $bendungan->id,
            'kecamatan' => 'Kecamatan Lama',
            'desa' => 'Desa Baru',
        ]);
    }

    public function test_bendungan_index_actions_and_print_all_preserve_filters(): void
    {
        $sumbawa = Kabupaten::query()->create(['nama_kabupaten' => 'Sumbawa']);
        $lombok = Kabupaten::query()->create(['nama_kabupaten' => 'Lombok Barat']);
        $matchingBendungan = Bendungan::query()->create([
            'nama_bendungan' => 'Bendungan Uji Sumbawa',
            'kabupaten_id' => $sumbawa->id,
            'kecamatan' => 'Moyo Hulu',
            'desa' => 'Desa Uji',
            'sungai' => 'Sungai Uji',
            'luas_dta_km2' => 12.5,
            'luas_genangan_ha' => 45.75,
            'kapasitas_tampung' => 125000,
            'irigasi_ha' => 200.5,
            'ternak_ekor' => 250,
            'air_baku_kk' => 1500,
            'air_baku_debit_l_dtk' => 40.25,
            'pltm_kw' => 750,
            'kondisi' => 'Baik',
            'status_fungsi' => 'Berfungsi',
        ]);
        Bendungan::query()->create([
            'nama_bendungan' => 'Bendungan Uji Lombok',
            'kabupaten_id' => $lombok->id,
            'kecamatan' => 'Gerung',
            'kondisi' => 'Baik',
            'status_fungsi' => 'Berfungsi',
        ]);

        $filters = [
            'search' => 'Bendungan Uji',
            'kabupaten_id' => $sumbawa->id,
        ];
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('bendungan.index', $filters))
            ->assertOk()
            ->assertSee('Cetak Semua')
            ->assertSee(route('bendungan.print-all', $filters))
            ->assertSee(route('bendungan.show', $matchingBendungan))
            ->assertSee(route('bendungan.edit', $matchingBendungan))
            ->assertSee(route('bendungan.print', $matchingBendungan))
            ->assertSee('btn-group btn-group-sm')
            ->assertSee('Apakah Anda yakin ingin menghapus data ini?');

        $this->get(route('bendungan.print-all', $filters))
            ->assertOk()
            ->assertViewIs('bendungan.print-list')
            ->assertSee('DINAS PUPR PROVINSI NUSA TENGGARA BARAT')
            ->assertSee('DAFTAR BENDUNGAN')
            ->assertSee('Nama Bendungan: Bendungan Uji')
            ->assertSee('Kabupaten: Sumbawa')
            ->assertSee('Bendungan Uji Sumbawa')
            ->assertDontSee('Bendungan Uji Lombok')
            ->assertSee('Desa: Desa Uji')
            ->assertSee('DTA (km²)')
            ->assertSee('Luas Genangan (Ha)')
            ->assertSee('Volume Tampungan (m³)')
            ->assertSee('Air baku: 1.500 kk / 40,25 l/dt')
            ->assertSee('PLTM: 750,00 kW');

        $this->delete(route('bendungan.destroy', $matchingBendungan))
            ->assertRedirect(route('bendungan.index'));

        $this->assertDatabaseMissing('bendungans', ['id' => $matchingBendungan->id]);
    }
}
