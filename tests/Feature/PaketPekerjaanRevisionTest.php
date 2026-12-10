<?php

namespace Tests\Feature;

use App\Models\Kabupaten;
use App\Models\RealisasiFisikKeuangan;
use App\Models\SubKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaketPekerjaanRevisionTest extends TestCase
{
    use RefreshDatabase;

    public function test_sub_activity_form_stores_multiple_counties_and_districts(): void
    {
        Kabupaten::query()->create(['nama_kabupaten' => 'Sumbawa']);
        Kabupaten::query()->create(['nama_kabupaten' => 'Lombok Barat']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('sub-kegiatan.create'))
            ->assertOk()
            ->assertSee('Tambah Paket Pekerjaan')
            ->assertSee('Nama Paket Pekerjaan')
            ->assertDontSee('Sumber Dana')
            ->assertDontSee('APBD')
            ->assertSee('Status Pekerjaan')
            ->assertSee('Kontraktor / Pelaksana')
            ->assertDontSee('Sub Kegiatan')
            ->assertSee('name="kabupaten[]"', false)
            ->assertSee('name="kecamatan[]"', false);

        $this->post(route('sub-kegiatan.store'), $this->validPayload([
            'kabupaten' => ['Sumbawa', 'Lombok Barat'],
            'kecamatan' => ['Moyo Hulu', 'Gerung'],
        ]))->assertRedirect();

        $subKegiatan = SubKegiatan::query()->where('nama_sub_kegiatan', 'Paket Pekerjaan Uji Wilayah')->firstOrFail();
        $this->assertSame('APBD', $subKegiatan->sumber_dana);
        $this->assertSame(['Sumbawa', 'Lombok Barat'], $subKegiatan->kabupaten_names);
        $this->assertSame(['Moyo Hulu', 'Gerung'], $subKegiatan->kecamatan_names);
        $this->assertNull($subKegiatan->kabupaten_id);

        $this->get(route('sub-kegiatan.index'))
            ->assertOk()
            ->assertSee('Data Paket Pekerjaan')
            ->assertDontSee('5 Tahun Terakhir')
            ->assertSee('Nama Paket Pekerjaan')
            ->assertDontSee('Sub Kegiatan');

        $this->get(route('sub-kegiatan.show', $subKegiatan))
            ->assertOk()
            ->assertSee('Detail Paket Pekerjaan')
            ->assertSee('Nama Paket Pekerjaan')
            ->assertDontSee('Sumber Dana')
            ->assertDontSee('Sub Kegiatan');

        $this->get(route('sub-kegiatan.edit', $subKegiatan))
            ->assertOk()
            ->assertSee('Edit Paket Pekerjaan')
            ->assertSee('Nama Paket Pekerjaan')
            ->assertDontSee('Sumber Dana')
            ->assertSee('Status Pekerjaan')
            ->assertSee('Kontraktor / Pelaksana')
            ->assertDontSee('Sub Kegiatan')
            ->assertSee('value="Sumbawa" id="kab_sumbawa" data-kabupaten-checkbox data-target="group_sumbawa" checked', false)
            ->assertSee('value="Moyo Hulu" id="kec_sumbawa_moyo-hulu" checked', false);
    }

    public function test_sub_activity_form_rejects_a_district_outside_the_selected_county(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('sub-kegiatan.create'))
            ->post(route('sub-kegiatan.store'), $this->validPayload([
                'kabupaten' => ['Sumbawa'],
                'kecamatan' => ['Gerung'],
            ]))
            ->assertRedirect(route('sub-kegiatan.create'))
            ->assertSessionHasErrors('kecamatan.0');

        $this->assertDatabaseMissing('sub_kegiatans', [
            'nama_sub_kegiatan' => 'Paket Pekerjaan Uji Wilayah',
        ]);
    }

    public function test_required_name_validation_uses_the_package_label(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('sub-kegiatan.create'))
            ->post(route('sub-kegiatan.store'), $this->validPayload([
                'nama_sub_kegiatan' => '',
            ]))
            ->assertRedirect(route('sub-kegiatan.create'));

        $this->get(route('sub-kegiatan.create'))
            ->assertOk()
            ->assertSee('Nama Paket Pekerjaan wajib diisi.')
            ->assertDontSee('nama sub kegiatan');
    }

    public function test_legacy_package_urls_still_resolve_to_the_sub_activity(): void
    {
        $subKegiatan = SubKegiatan::query()->create([
            'nama_sub_kegiatan' => 'Paket Pekerjaan Legacy',
            'tahun_anggaran' => 2026,
            'pagu_anggaran' => 1000000,
            'nilai_kontrak' => 900000,
            'sumber_dana' => 'APBD',
            'status_pekerjaan' => 'Sedang Berjalan',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('paket-pekerjaan.show', $subKegiatan))
            ->assertOk()
            ->assertSee('Paket Pekerjaan Legacy');

        $this->get(route('paket-pekerjaan.print', $subKegiatan))
            ->assertOk()
            ->assertSee('DATA PAKET PEKERJAAN');
    }

    public function test_sub_activity_can_be_updated_and_deleted(): void
    {
        $subKegiatan = SubKegiatan::query()->create([
            'nama_sub_kegiatan' => 'Paket Pekerjaan Sebelum Edit',
            'tahun_anggaran' => 2026,
            'pagu_anggaran' => 1000000,
            'nilai_kontrak' => 900000,
            'sumber_dana' => 'APBD',
            'status_pekerjaan' => 'Sedang Berjalan',
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('sub-kegiatan.update', $subKegiatan), $this->validPayload([
                'nama_sub_kegiatan' => 'Paket Pekerjaan Setelah Edit',
            ]))
            ->assertRedirect(route('sub-kegiatan.show', $subKegiatan));

        $this->assertDatabaseHas('sub_kegiatans', [
            'id' => $subKegiatan->id,
            'nama_sub_kegiatan' => 'Paket Pekerjaan Setelah Edit',
            'sumber_dana' => 'APBD',
        ]);

        $this->delete(route('sub-kegiatan.destroy', $subKegiatan))
            ->assertRedirect(route('sub-kegiatan.index'));

        $this->assertDatabaseMissing('sub_kegiatans', [
            'id' => $subKegiatan->id,
        ]);
    }

    public function test_print_groups_annual_realisasi_notes_by_year(): void
    {
        $user = User::factory()->create();
        $subKegiatan = SubKegiatan::query()->create([
            'nama_sub_kegiatan' => 'Paket Pekerjaan Cetak Tahunan',
            'tahun_anggaran' => 2024,
            'pagu_anggaran' => 1000000,
            'nilai_kontrak' => 900000,
            'sumber_dana' => 'APBD',
            'status_pekerjaan' => 'Sedang Berjalan',
        ]);

        RealisasiFisikKeuangan::query()->create([
            'sub_kegiatan_id' => $subKegiatan->id,
            'tahun' => 2024,
            'anggaran_rp' => 1000000,
            'realisasi_fisik_persen' => 40,
            'realisasi_keuangan_rp' => 400000,
            'keterangan' => 'Catatan pelaksanaan 2024',
        ]);
        RealisasiFisikKeuangan::query()->create([
            'sub_kegiatan_id' => $subKegiatan->id,
            'tahun' => 2025,
            'anggaran_rp' => 1000000,
            'realisasi_fisik_persen' => 70,
            'realisasi_keuangan_rp' => 700000,
            'keterangan' => 'Catatan pelaksanaan 2025',
        ]);

        $response = $this->actingAs($user)
            ->get(route('sub-kegiatan.print', $subKegiatan))
            ->assertOk()
            ->assertSee('Cetak / Simpan sebagai PDF')
            ->assertSee('Tahun 2024')
            ->assertSee('Catatan pelaksanaan 2024')
            ->assertSee('Tahun 2025')
            ->assertSee('Catatan pelaksanaan 2025')
            ->assertDontSee('Sumber Dana');

        $this->assertLessThan(
            strpos($response->getContent(), 'Catatan pelaksanaan 2025'),
            strpos($response->getContent(), 'Catatan pelaksanaan 2024'),
        );
    }

    public function test_sub_activity_photo_limit_is_10_mb_in_the_form_and_validation(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create())
            ->get(route('sub-kegiatan.create'))
            ->assertSee('maksimal 10 MB')
            ->assertSee('data-max-size-mb="10"', false);

        $this->post(route('sub-kegiatan.store'), $this->validPayload([
            'foto' => UploadedFile::fake()->image('paket.jpg')->size(10240),
        ]))->assertRedirect();

        $this->post(route('sub-kegiatan.store'), $this->validPayload([
            'nama_sub_kegiatan' => 'Paket Pekerjaan Foto Terlalu Besar',
            'foto' => UploadedFile::fake()->image('paket-besar.jpg')->size(10241),
        ]))->assertSessionHasErrors([
            'foto' => 'Ukuran foto maksimal 10 MB.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_replace([
            'nama_sub_kegiatan' => 'Paket Pekerjaan Uji Wilayah',
            'tahun_anggaran' => 2026,
            'pagu_anggaran' => 1000000,
            'nilai_kontrak' => 900000,
            'status_pekerjaan' => 'Sedang Berjalan',
        ], $overrides);
    }
}
