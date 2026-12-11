<?php

namespace Tests\Feature;

use App\Models\Bendungan;
use App\Models\DaerahIrigasi;
use App\Models\Embung;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\PengaduanBencana;
use App\Models\PermintaanData;
use App\Models\RealisasiFisikKeuangan;
use App\Models\SubKegiatan;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class AdminMonitoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_monitoring_dashboard_with_cross_module_statistics(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        $operator = User::factory()->operator()->create(['name' => 'Operator Lapangan']);
        $kabupaten = Kabupaten::query()->create(['nama_kabupaten' => 'Sumbawa']);

        DaerahIrigasi::query()->create(['nama_di' => 'DI Monitoring', 'status_publikasi' => 'publik']);
        Embung::query()->create(['nama_embung' => 'Embung Monitoring', 'kondisi' => 'Baik', 'status_publikasi' => 'draft']);
        Bendungan::query()->create([
            'nama_bendungan' => 'Bendungan Monitoring',
            'kabupaten_id' => $kabupaten->id,
            'kecamatan' => 'Moyo Hulu',
            'kondisi' => 'Rusak Ringan',
            'status_publikasi' => 'publik',
        ]);

        $paket = SubKegiatan::query()->create([
            'nama_sub_kegiatan' => 'Paket Monitoring 2026',
            'tahun_anggaran' => 2026,
            'pagu_anggaran' => 500000000,
            'nilai_kontrak' => 450000000,
            'sumber_dana' => 'APBD',
            'status_pekerjaan' => 'Sedang Berjalan',
        ]);

        RealisasiFisikKeuangan::query()->create([
            'sub_kegiatan_id' => $paket->id,
            'tahun' => 2026,
            'anggaran_rp' => 500000000,
            'realisasi_fisik_persen' => 35,
            'realisasi_keuangan_rp' => 200000000,
            'tw_1_rp' => 50000000,
            'tw_2_rp' => 100000000,
            'tw_3_rp' => 150000000,
            'tw_4_rp' => 200000000,
        ]);

        $kecamatan = Kecamatan::query()->where('kabupaten', 'Sumbawa')->firstOrFail();
        $pengaduan = PengaduanBencana::query()->create([
            'nama_pelapor' => 'Warga Uji',
            'kontak_pelapor' => '081234567890',
            'kabupaten' => $kecamatan->kabupaten,
            'kecamatan' => $kecamatan->nama_kecamatan,
            'kelurahan' => 'Desa Monitoring',
            'laporan_kerusakan' => 'Saluran jebol.',
            'waktu_kejadian' => now()->subHours(2),
            'waktu_pengaduan' => now(),
            'status' => 'diterima',
        ]);

        PermintaanData::query()->create([
            'pemohon_data' => 'Instansi Monitoring',
            'kebutuhan_data' => 'Data debit.',
            'permintaan_data' => 'Data debit bulanan.',
            'pengelola_data' => $operator->name,
            'tanggal' => now()->toDateString(),
            'status' => 'baru',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.monitoring.index'))
            ->assertOk()
            ->assertSee('Dasbor Pemantauan Keseluruhan')
            ->assertSee('Paket Monitoring 2026')
            ->assertSee($pengaduan->kode_tiket)
            ->assertSee('Instansi Monitoring')
            ->assertSee('Admin Utama')
            ->assertSee('Operator Lapangan');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pemantauan Admin');
    }

    public function test_operator_cannot_access_admin_monitoring_but_can_perform_full_crud(): void
    {
        $operator = User::factory()->operator()->create();

        $this->actingAs($operator)
            ->get(route('admin.monitoring.index'))
            ->assertForbidden();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.monitoring.index'));

        $this->post(route('embung.store'), [
            'nama_embung' => 'Embung Operator CRUD',
            'kondisi' => 'Baik',
            'status_fungsi' => 'Aktif',
        ])->assertRedirect();

        $embung = Embung::query()->where('nama_embung', 'Embung Operator CRUD')->firstOrFail();

        $this->put(route('embung.update', $embung), [
            'nama_embung' => 'Embung Operator Updated',
            'kondisi' => 'Baik',
            'status_fungsi' => 'Aktif',
        ])->assertRedirect(route('embung.show', $embung));

        $this->delete(route('embung.destroy', $embung))
            ->assertRedirect(route('embung.index'));

        $this->assertDatabaseMissing('embungs', ['id' => $embung->id]);
    }

    public function test_guest_is_redirected_from_admin_monitoring(): void
    {
        $this->get(route('admin.monitoring.index'))
            ->assertRedirect(route('login'));
    }

    public function test_embung_single_and_bulk_export_download_valid_xlsx(): void
    {
        $user = User::factory()->operator()->create();
        $embung = Embung::query()->create([
            'nama_embung' => 'Embung Ekspor Uji',
            'kabupaten' => 'Sumbawa',
            'kecamatan' => 'Utan',
            'volume_tampungan' => 2500,
            'kondisi' => 'Baik',
            'status_fungsi' => 'Aktif',
        ]);

        $single = $this->actingAs($user)
            ->get(route('embung.export', $embung->id))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $tmp = tempnam(sys_get_temp_dir(), 'embung-export-');
        $this->assertNotFalse($tmp);
        try {
            file_put_contents($tmp, $single->streamedContent());
            $sheet = IOFactory::load($tmp)->getActiveSheet();
            $this->assertSame('Nama Embung', $sheet->getCell('B1')->getValue());
            $this->assertSame('Embung Ekspor Uji', $sheet->getCell('B2')->getValue());
        } finally {
            if (file_exists($tmp)) {
                unlink($tmp);
            }
        }

        $this->get(route('embung.export-all', ['search' => 'Ekspor']))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_public_ticket_status_uses_non_guessable_random_code_and_rejects_sequential_id(): void
    {
        $kecamatan = Kecamatan::query()->where('kabupaten', 'Sumbawa')->firstOrFail();
        $pengaduan = PengaduanBencana::query()->create([
            'nama_pelapor' => 'Pelapor Rahasia',
            'kontak_pelapor' => '081200000001',
            'kabupaten' => $kecamatan->kabupaten,
            'kecamatan' => $kecamatan->nama_kecamatan,
            'kelurahan' => 'Desa Aman',
            'laporan_kerusakan' => 'Tanggul retak.',
            'waktu_kejadian' => now()->subHour(),
            'waktu_pengaduan' => now(),
            'status' => 'diterima',
        ]);

        $this->assertNotNull($pengaduan->kode_tiket);
        $this->assertMatchesRegularExpression('/^ADU-[A-Z0-9]{8}$/', $pengaduan->kode_tiket);

        $this->get('/status-pengaduan/'.$pengaduan->id)->assertNotFound();

        $this->get(route('public.status-pengaduan.show', $pengaduan->kode_tiket))
            ->assertOk()
            ->assertSee($pengaduan->kode_tiket)
            ->assertDontSee('Pelapor Rahasia');

        $this->post(route('public.status-pengaduan.check'), [
            'nomor_tiket' => strtolower($pengaduan->kode_tiket),
        ])->assertRedirect(route('public.status-pengaduan.show', $pengaduan->kode_tiket));

        $this->from(route('public.status-pengaduan'))
            ->post(route('public.status-pengaduan.check'), [
                'nomor_tiket' => 'ADU-ZZZZ9999',
            ])
            ->assertRedirect(route('public.status-pengaduan'))
            ->assertSessionHasErrors('nomor_tiket');
    }

    public function test_perencanaan_rejects_negative_year_and_validation_messages_are_in_indonesian(): void
    {
        $user = User::factory()->operator()->create();

        $this->actingAs($user)
            ->from(route('perencanaan.create'))
            ->post(route('perencanaan.store'), [
                'usulan_kegiatan' => 'Usulan Tahun Negatif',
                'sumber_dana' => 'APBD',
                'tahun_perencanaan' => -2026,
                'status_ded' => 'Belum Ada',
                'status_rc' => 'Belum Ada',
            ])
            ->assertRedirect(route('perencanaan.create'))
            ->assertSessionHasErrors('tahun_perencanaan');

        $this->assertDatabaseMissing('perencanaans', ['usulan_kegiatan' => 'Usulan Tahun Negatif']);

        $this->from(route('daerah-irigasi.create'))
            ->post(route('daerah-irigasi.store'), [
                'nama_di' => str_repeat('A', 260),
            ])
            ->assertRedirect(route('daerah-irigasi.create'))
            ->assertSessionHasErrors([
                'nama_di' => 'Nama Daerah Irigasi tidak boleh lebih dari 255 karakter.',
            ]);
    }

    public function test_embung_bulk_export_respects_active_filters_and_single_export_returns_404_when_missing(): void
    {
        $user = User::factory()->operator()->create();
        Embung::query()->create([
            'nama_embung' => 'Embung Filter Cocok',
            'kabupaten' => 'Sumbawa',
            'status_fungsi' => 'Aktif',
        ]);
        Embung::query()->create([
            'nama_embung' => 'Embung Filter Beda Wilayah',
            'kabupaten' => 'Lombok Barat',
            'status_fungsi' => 'Aktif',
        ]);
        Embung::query()->create([
            'nama_embung' => 'Embung Filter Nonaktif',
            'kabupaten' => 'Sumbawa',
            'status_fungsi' => 'Tidak Aktif',
        ]);

        $response = $this->actingAs($user)
            ->get(route('embung.export-all', [
                'search' => 'Filter',
                'kabupaten_id' => 'Sumbawa',
                'status_fungsi' => 'Aktif',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $tmp = tempnam(sys_get_temp_dir(), 'embung-filter-export-');
        $this->assertNotFalse($tmp);
        try {
            file_put_contents($tmp, $response->streamedContent());
            $sheet = IOFactory::load($tmp)->getActiveSheet();
            $this->assertSame('Embung Filter Cocok', $sheet->getCell('B2')->getValue());
            $this->assertNull($sheet->getCell('B3')->getValue());
        } finally {
            if (file_exists($tmp)) {
                unlink($tmp);
            }
        }

        $this->get(route('embung.export', 999999))->assertNotFound();
    }

    public function test_public_pengaduan_print_requires_valid_signed_url_and_existing_ticket(): void
    {
        $kecamatan = Kecamatan::query()->where('kabupaten', 'Sumbawa')->firstOrFail();
        $pengaduan = PengaduanBencana::query()->create([
            'nama_pelapor' => 'Pelapor Cetak Publik',
            'kontak_pelapor' => '081233334444',
            'kabupaten' => $kecamatan->kabupaten,
            'kecamatan' => $kecamatan->nama_kecamatan,
            'kelurahan' => 'Desa Cetak',
            'laporan_kerusakan' => 'Pintu air rusak.',
            'waktu_kejadian' => now()->subHour(),
            'waktu_pengaduan' => now(),
            'status' => 'diterima',
        ]);

        $validUrl = URL::temporarySignedRoute(
            'public.pengaduan-bencana.print',
            now()->addMinutes(30),
            ['ticket' => $pengaduan->kode_tiket],
        );

        $this->get($validUrl)
            ->assertOk()
            ->assertSee($pengaduan->kode_tiket)
            ->assertSee('Pelapor Cetak Publik');

        $this->get(route('public.pengaduan-bencana.print', ['ticket' => $pengaduan->kode_tiket]))
            ->assertForbidden();

        $missingTicketUrl = URL::temporarySignedRoute(
            'public.pengaduan-bencana.print',
            now()->addMinutes(30),
            ['ticket' => 'ADU-NOTFOUND'],
        );
        $this->get($missingTicketUrl)->assertNotFound();
    }

    public function test_kode_tiket_migration_backfills_legacy_pengaduan_rows(): void
    {
        $kecamatan = Kecamatan::query()->where('kabupaten', 'Sumbawa')->firstOrFail();

        Schema::table('pengaduan_bencanas', function (Blueprint $table): void {
            $table->dropUnique(['kode_tiket']);
            $table->dropColumn('kode_tiket');
        });

        $firstId = DB::table('pengaduan_bencanas')->insertGetId([
            'nama_pelapor' => 'Pelapor Lama 1',
            'kontak_pelapor' => '081211110001',
            'kabupaten' => $kecamatan->kabupaten,
            'kecamatan' => $kecamatan->nama_kecamatan,
            'kelurahan' => 'Desa Lama 1',
            'laporan_kerusakan' => 'Kerusakan lama 1.',
            'waktu_kejadian' => now()->subDays(2),
            'waktu_pengaduan' => now()->subDays(2),
            'status' => 'diterima',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $secondId = DB::table('pengaduan_bencanas')->insertGetId([
            'nama_pelapor' => 'Pelapor Lama 2',
            'kontak_pelapor' => '081211110002',
            'kabupaten' => $kecamatan->kabupaten,
            'kecamatan' => $kecamatan->nama_kecamatan,
            'kelurahan' => 'Desa Lama 2',
            'laporan_kerusakan' => 'Kerusakan lama 2.',
            'waktu_kejadian' => now()->subDay(),
            'waktu_pengaduan' => now()->subDay(),
            'status' => 'diproses',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_11_124650_add_kode_tiket_to_pengaduan_bencanas_table.php');
        $migration->up();

        $firstCode = DB::table('pengaduan_bencanas')->where('id', $firstId)->value('kode_tiket');
        $secondCode = DB::table('pengaduan_bencanas')->where('id', $secondId)->value('kode_tiket');

        $this->assertMatchesRegularExpression('/^ADU-[A-Z0-9]{8}$/', (string) $firstCode);
        $this->assertMatchesRegularExpression('/^ADU-[A-Z0-9]{8}$/', (string) $secondCode);
        $this->assertNotSame($firstCode, $secondCode);
        $this->assertSame(0, DB::table('pengaduan_bencanas')->whereNull('kode_tiket')->count());
    }

    public function test_ticket_lookup_ticket_show_pengamat_api_and_geocode_routes_are_throttled(): void
    {
        $kecamatan = Kecamatan::query()->where('kabupaten', 'Sumbawa')->firstOrFail();
        $pengaduan = PengaduanBencana::query()->create([
            'nama_pelapor' => 'Pelapor Throttle',
            'kontak_pelapor' => '081255556666',
            'kabupaten' => $kecamatan->kabupaten,
            'kecamatan' => $kecamatan->nama_kecamatan,
            'kelurahan' => 'Desa Throttle',
            'laporan_kerusakan' => 'Uji batas permintaan.',
            'waktu_kejadian' => now()->subHour(),
            'waktu_pengaduan' => now(),
            'status' => 'diterima',
        ]);

        // POST /status-pengaduan/cek shares cek-tiket-pengaduan limiter (10/min) with GET /status-pengaduan/{kodeTiket}
        for ($i = 0; $i < 10; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.11'])
                ->post(route('public.status-pengaduan.check'), ['nomor_tiket' => $pengaduan->kode_tiket])
                ->assertRedirect(route('public.status-pengaduan.show', $pengaduan->kode_tiket));
        }
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.11'])
            ->post(route('public.status-pengaduan.check'), ['nomor_tiket' => $pengaduan->kode_tiket])
            ->assertTooManyRequests();

        for ($i = 0; $i < 10; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.12'])
                ->get(route('public.status-pengaduan.show', $pengaduan->kode_tiket))
                ->assertOk();
        }
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.12'])
            ->get(route('public.status-pengaduan.show', $pengaduan->kode_tiket))
            ->assertTooManyRequests();

        for ($i = 0; $i < 60; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.13'])
                ->getJson(route('api.pengamat-pengairan'))
                ->assertOk();
        }
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.13'])
            ->getJson(route('api.pengamat-pengairan'))
            ->assertTooManyRequests();

        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([['lat' => '-8.5', 'lon' => '117.4']]),
        ]);
        $user = User::factory()->operator()->create();
        for ($i = 0; $i < 30; $i++) {
            $this->actingAs($user)
                ->withServerVariables(['REMOTE_ADDR' => '10.0.0.14'])
                ->getJson(route('maps.geocode', ['query' => 'Sumbawa']))
                ->assertOk();
        }
        $this->actingAs($user)
            ->withServerVariables(['REMOTE_ADDR' => '10.0.0.14'])
            ->getJson(route('maps.geocode', ['query' => 'Sumbawa']))
            ->assertTooManyRequests();

        RateLimiter::clear('cek-tiket-pengaduan');
    }
}
