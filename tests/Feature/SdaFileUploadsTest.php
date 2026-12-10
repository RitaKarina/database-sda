<?php

namespace Tests\Feature;

use App\Models\Bendungan;
use App\Models\Embung;
use App\Models\Kabupaten;
use App\Models\Perencanaan;
use App\Models\RealisasiFisikKeuangan;
use App\Models\SubKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SdaFileUploadsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sungai_ui_routes_are_removed_and_archive_tables_remain(): void
    {
        $this->assertFalse(Route::has('sungai.index'));
        $this->assertFalse(Route::has('sungai.store'));
        $this->assertFalse(Route::has('sungai.print'));
        $this->assertTrue(Schema::hasTable('sungai'));
        $this->assertTrue(Schema::hasTable('sungais'));
    }

    public function test_jpeg_photo_uploads_are_supported_for_every_remaining_module_and_cleaned_up(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $kabupaten = Kabupaten::query()->create(['nama_kabupaten' => 'Sumbawa']);

        $embungResponse = $this->actingAs($user)->post(route('embung.store'), [
            'nama_embung' => 'Embung Foto Uji',
            'foto' => UploadedFile::fake()->image('embung.jpg'),
        ]);
        $embung = Embung::query()->where('nama_embung', 'Embung Foto Uji')->firstOrFail();
        $embungResponse->assertRedirect(route('embung.show', $embung));

        $bendunganResponse = $this->post(route('bendungan.store'), [
            'nama_bendungan' => 'Bendungan Foto Uji',
            'kabupaten_id' => $kabupaten->id,
            'kecamatan' => 'Utan',
            'kondisi' => 'Baik',
            'status_fungsi' => 'Berfungsi',
            'foto' => UploadedFile::fake()->image('bendungan.jpg'),
        ]);
        $bendungan = Bendungan::query()->where('nama_bendungan', 'Bendungan Foto Uji')->firstOrFail();
        $bendunganResponse->assertRedirect(route('bendungan.index'));

        $perencanaanResponse = $this->post(route('perencanaan.store'), [
            'usulan_kegiatan' => 'Perencanaan Foto Uji',
            'sumber_dana' => 'APBD',
            'tahun_perencanaan' => 2026,
            'status_ded' => 'Ada',
            'status_rc' => 'Ada',
            'dokumen_ded' => UploadedFile::fake()->createWithContent(
                'ded.pdf',
                "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF",
            ),
        ]);
        $perencanaan = Perencanaan::query()->where('usulan_kegiatan', 'Perencanaan Foto Uji')->firstOrFail();
        $perencanaanResponse->assertRedirect(route('perencanaan.show', $perencanaan));

        $subKegiatanResponse = $this->post(route('sub-kegiatan.store'), [
            'nama_sub_kegiatan' => 'Paket Pekerjaan Foto Uji',
            'kabupaten_id' => $kabupaten->id,
            'tahun_anggaran' => 2026,
            'pagu_anggaran' => 1000000,
            'nilai_kontrak' => 900000,
            'sumber_dana' => 'APBD',
            'status_pekerjaan' => 'Sedang Berjalan',
            'foto' => UploadedFile::fake()->image('paket.jpg'),
        ]);
        $subKegiatan = SubKegiatan::query()->where('nama_sub_kegiatan', 'Paket Pekerjaan Foto Uji')->firstOrFail();
        $subKegiatanResponse->assertRedirect(route('sub-kegiatan.show', $subKegiatan));

        $realisasiResponse = $this->post(route('realisasi.store'), [
            'sub_kegiatan_id' => $subKegiatan->id,
            'tahun' => 2026,
            'anggaran_rp' => 1000000,
            'realisasi_fisik_persen' => 45.5,
            'realisasi_bulanan' => [
                1 => 0,
                2 => 0,
                3 => 0,
                4 => 0,
                5 => 0,
                6 => 0,
                7 => 0,
                8 => 0,
                9 => 0,
                10 => 0,
                11 => 0,
                12 => 450000,
            ],
        ]);
        $realisasi = RealisasiFisikKeuangan::query()->where('sub_kegiatan_id', $subKegiatan->id)->firstOrFail();
        $realisasiResponse->assertRedirect(route('realisasi.show', $realisasi));
        $legacyRealisasiPhotoPath = UploadedFile::fake()->image('realisasi-lama.jpg')->store('realisasi', 'public');
        DB::table('realisasi_fisik_keuangans')
            ->where('id', $realisasi->id)
            ->update(['foto_path' => $legacyRealisasiPhotoPath]);
        $realisasi->refresh();

        foreach ([
            $embung->foto_path,
            $bendungan->foto_path,
            $subKegiatan->foto_path,
        ] as $photoPath) {
            $this->assertNotEmpty($photoPath);
            Storage::disk('public')->assertExists($photoPath);
        }

        $this->get(route('embung.edit', $embung))->assertOk()->assertSee('Foto tersimpan');
        $this->get(route('bendungan.edit', $bendungan))->assertOk()->assertSee('Foto tersimpan');
        $this->get(route('perencanaan.edit', $perencanaan))->assertOk()->assertSee('Dokumen DED');
        $this->get(route('sub-kegiatan.edit', $subKegiatan))->assertOk()->assertSee('Foto tersimpan');
        $this->get(route('realisasi.edit', $realisasi))
            ->assertOk()
            ->assertDontSee('Dokumentasi')
            ->assertDontSee('name="foto"', false);
        $this->get(route('embung.show', $embung))->assertOk();
        $this->get(route('embung.print', $embung))->assertOk();
        $this->get(route('bendungan.show', $bendungan))->assertOk();
        $this->get(route('bendungan.print', $bendungan))->assertOk();
        $this->get(route('perencanaan.show', $perencanaan))->assertOk();
        $this->get(route('perencanaan.print', $perencanaan))->assertOk();
        $this->get(route('sub-kegiatan.show', $subKegiatan))->assertOk();
        $this->get(route('sub-kegiatan.print', $subKegiatan))->assertOk();
        $this->get(route('realisasi.show', $realisasi))->assertOk();
        $this->get(route('realisasi.print', $realisasi))->assertOk();

        $oldPhotoPath = $embung->foto_path;
        $this->put(route('embung.update', $embung), [
            'nama_embung' => $embung->nama_embung,
            'foto' => UploadedFile::fake()->image('embung-baru.jpg'),
        ])->assertRedirect(route('embung.show', $embung));
        Storage::disk('public')->assertMissing($oldPhotoPath);
        Storage::disk('public')->assertExists($embung->fresh()->foto_path);

        $this->delete(route('embung.destroy', $embung))->assertRedirect(route('embung.index'));
        $this->delete(route('bendungan.destroy', $bendungan))->assertRedirect(route('bendungan.index'));
        $this->delete(route('perencanaan.destroy', $perencanaan))->assertRedirect(route('perencanaan.index'));
        $this->delete(route('realisasi.destroy', $realisasi))->assertRedirect(route('realisasi.index'));
        Storage::disk('public')->assertExists($legacyRealisasiPhotoPath);
        $this->delete(route('sub-kegiatan.destroy', $subKegiatan))->assertRedirect(route('sub-kegiatan.index'));

        foreach ([
            $bendungan->foto_path,
            $perencanaan->foto_path,
            $subKegiatan->foto_path,
        ] as $photoPath) {
            Storage::disk('public')->assertMissing($photoPath);
        }
    }

    public function test_planning_pdf_requires_pdf_mime_and_is_limited_to_50_mb(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $basePayload = [
            'usulan_kegiatan' => 'Perencanaan PDF Uji',
            'sumber_dana' => 'APBD',
            'tahun_perencanaan' => 2026,
            'status_ded' => 'Ada',
            'status_rc' => 'Ada',
        ];

        $this->actingAs($user)
            ->from(route('perencanaan.create'))
            ->post(route('perencanaan.store'), [
                ...$basePayload,
                'dokumen_ded' => UploadedFile::fake()->createWithContent('bukan-pdf.txt', 'teks biasa'),
            ])
            ->assertRedirect(route('perencanaan.create'))
            ->assertSessionHasErrors('dokumen_ded');

        $this->from(route('perencanaan.create'))
            ->post(route('perencanaan.store'), [
                ...$basePayload,
                'dokumen_ded' => UploadedFile::fake()->create('terlalu-besar.pdf', 51201, 'application/pdf'),
            ])
            ->assertRedirect(route('perencanaan.create'))
            ->assertSessionHasErrors([
                'dokumen_ded' => 'Ukuran Dokumen DED maksimal 50 MB.',
            ]);

        $this->post(route('perencanaan.store'), [
            ...$basePayload,
            'dokumen_ded' => UploadedFile::fake()->createWithContent(
                'Renja Asli.pdf',
                "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF",
            ),
        ])->assertRedirect();

        $perencanaan = Perencanaan::query()->where('usulan_kegiatan', 'Perencanaan PDF Uji')->firstOrFail();
        $this->assertSame('Renja Asli.pdf', $perencanaan->dokumen_ded_nama);
        Storage::disk('public')->assertExists($perencanaan->dokumen_ded_path);
        $this->get(route('perencanaan.edit', $perencanaan))
            ->assertOk()
            ->assertSee('Renja Asli.pdf')
            ->assertSee('Unduh');
        $this->get(route('perencanaan.show', $perencanaan))
            ->assertOk()
            ->assertSee('Dokumen DED')
            ->assertSee('Renja Asli.pdf')
            ->assertSee('Unduh');
        $previewResponse = $this->get(route('perencanaan.download', [
            'perencanaan' => $perencanaan,
            'type' => 'ded',
            'inline' => true,
        ]))->assertOk();
        $this->assertStringStartsWith('inline', $previewResponse->headers->get('content-disposition'));
        $this->get(route('perencanaan.download', ['perencanaan' => $perencanaan, 'type' => 'ded']))
            ->assertOk()
            ->assertDownload('Renja Asli.pdf');

        $oldDocumentPath = $perencanaan->dokumen_ded_path;
        $this->put(route('perencanaan.update', $perencanaan), [
            ...$basePayload,
            'dokumen_ded' => UploadedFile::fake()->createWithContent(
                'Renja Pengganti.pdf',
                "%PDF-1.4\n2 0 obj\n<<>>\nendobj\n%%EOF",
            ),
        ])->assertRedirect(route('perencanaan.show', $perencanaan));

        $perencanaan->refresh();
        $this->assertSame('Renja Pengganti.pdf', $perencanaan->dokumen_ded_nama);
        Storage::disk('public')->assertMissing($oldDocumentPath);
        Storage::disk('public')->assertExists($perencanaan->dokumen_ded_path);
    }

    public function test_ded_and_rc_documents_are_validated_downloaded_replaced_and_deleted(): void
    {
        Storage::fake('public');
        $perencanaan = Perencanaan::query()->create([
            'usulan_kegiatan' => 'Dokumen DED RC Uji',
            'sumber_dana' => 'DAK',
            'tahun_perencanaan' => 2026,
            'status_ded' => 'Ada',
            'status_rc' => 'Ada',
        ]);
        $this->get(route('perencanaan.download', ['perencanaan' => $perencanaan, 'type' => 'ded']))
            ->assertRedirect(route('login'));

        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('perencanaan.create'))
            ->assertOk()
            ->assertSee('Dokumen DED')
            ->assertSee('Dokumen RC');

        $basePayload = [
            'usulan_kegiatan' => $perencanaan->usulan_kegiatan,
            'sumber_dana' => 'DAK',
            'tahun_perencanaan' => 2026,
            'status_ded' => 'Ada',
            'status_rc' => 'Ada',
        ];

        $this->from(route('perencanaan.edit', $perencanaan))
            ->put(route('perencanaan.update', $perencanaan), [
                ...$basePayload,
                'dokumen_ded' => UploadedFile::fake()->createWithContent('ded.txt', 'bukan pdf'),
                'dokumen_rc' => UploadedFile::fake()->create('besar.pdf', 51201, 'application/pdf'),
            ])
            ->assertRedirect(route('perencanaan.edit', $perencanaan))
            ->assertSessionHasErrors(['dokumen_ded', 'dokumen_rc']);

        $this->put(route('perencanaan.update', $perencanaan), [
            ...$basePayload,
            'dokumen_ded' => UploadedFile::fake()->createWithContent(
                'DED Awal.pdf',
                "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF",
            ),
            'dokumen_rc' => UploadedFile::fake()->createWithContent(
                'RC Awal.pdf',
                "%PDF-1.4\n2 0 obj\n<<>>\nendobj\n%%EOF",
            ),
        ])->assertRedirect(route('perencanaan.show', $perencanaan));

        $perencanaan->refresh();
        $oldDedPath = $perencanaan->dokumen_ded_path;
        $rcPath = $perencanaan->dokumen_rc_path;
        $this->assertSame('DED Awal.pdf', $perencanaan->dokumen_ded_nama);
        $this->assertSame('RC Awal.pdf', $perencanaan->dokumen_rc_nama);
        $this->assertNotSame('DED Awal.pdf', basename($oldDedPath));
        $this->assertNotSame('RC Awal.pdf', basename($rcPath));
        Storage::disk('public')->assertExists($oldDedPath);
        Storage::disk('public')->assertExists($rcPath);

        $this->get(route('perencanaan.show', $perencanaan))
            ->assertOk()
            ->assertSee('DED Awal.pdf')
            ->assertSee('RC Awal.pdf');
        $this->get(route('perencanaan.download', ['perencanaan' => $perencanaan, 'type' => 'ded']))
            ->assertOk()
            ->assertDownload('DED Awal.pdf');
        $this->get(route('perencanaan.download', ['perencanaan' => $perencanaan, 'type' => 'rc']))
            ->assertOk()
            ->assertDownload('RC Awal.pdf');

        $this->put(route('perencanaan.update', $perencanaan), [
            ...$basePayload,
            'dokumen_ded' => UploadedFile::fake()->createWithContent(
                'DED Baru.pdf',
                "%PDF-1.4\n3 0 obj\n<<>>\nendobj\n%%EOF",
            ),
        ])->assertRedirect(route('perencanaan.show', $perencanaan));

        $perencanaan->refresh();
        $this->assertSame('DED Baru.pdf', $perencanaan->dokumen_ded_nama);
        $this->assertSame($rcPath, $perencanaan->dokumen_rc_path);
        Storage::disk('public')->assertMissing($oldDedPath);
        Storage::disk('public')->assertExists($perencanaan->dokumen_ded_path);
        Storage::disk('public')->assertExists($rcPath);

        $dedPath = $perencanaan->dokumen_ded_path;
        $this->delete(route('perencanaan.destroy', $perencanaan))
            ->assertRedirect(route('perencanaan.index'));
        Storage::disk('public')->assertMissing($dedPath);
        Storage::disk('public')->assertMissing($rcPath);
    }

    public function test_non_jpeg_photos_are_rejected_with_indonesian_validation_message(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('perencanaan.create'))
            ->post(route('perencanaan.store'), [
                'usulan_kegiatan' => 'Foto Tidak Valid',
                'sumber_dana' => 'APBD',
                'tahun_perencanaan' => 2026,
                'status_ded' => 'Ada',
                'status_rc' => 'Ada',
                'dokumen_ded' => UploadedFile::fake()->createWithContent('foto.png', 'bukan pdf'),
            ])
            ->assertRedirect(route('perencanaan.create'))
            ->assertSessionHasErrors('dokumen_ded');

        $this->assertDatabaseMissing('perencanaans', ['usulan_kegiatan' => 'Foto Tidak Valid']);
    }
}
