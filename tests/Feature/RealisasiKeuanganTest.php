<?php

namespace Tests\Feature;

use App\Models\RealisasiFisikKeuangan;
use App\Models\SubKegiatan;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\TestCase;

class RealisasiKeuanganTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_values_produce_cumulative_quarter_totals_on_views_and_export(): void
    {
        $subKegiatan = $this->createSubKegiatan();
        $user = User::factory()->create();
        $monthlyValues = array_fill(1, 12, 0);
        $monthlyValues[6] = 10;
        $monthlyValues[7] = 20;
        $monthlyValues[8] = 20;
        $monthlyValues[11] = 50;

        $createResponse = $this->actingAs($user)->get(route('realisasi.create'));
        $createResponse->assertOk()
            ->assertSee('name="realisasi_bulanan[1]"', false)
            ->assertSee('name="realisasi_bulanan[12]"', false)
            ->assertSee('Total TW 1')
            ->assertSee('readonly', false)
            ->assertDontSee('Dokumentasi')
            ->assertDontSee('name="foto"', false);

        $this->post(route('realisasi.store'), $this->validPayload($subKegiatan, [
            'anggaran_rp' => 100,
            'realisasi_bulanan' => $monthlyValues,
        ]))->assertRedirect();

        $realisasi = RealisasiFisikKeuangan::query()
            ->where('sub_kegiatan_id', $subKegiatan->id)
            ->firstOrFail();

        $this->assertSame(0.0, $realisasi->tw_1_rp);
        $this->assertSame(10.0, $realisasi->tw_2_rp);
        $this->assertSame(50.0, $realisasi->tw_3_rp);
        $this->assertSame(100.0, $realisasi->tw_4_rp);
        $this->assertSame(100.0, $realisasi->total_realisasi_keuangan_rp);
        $this->assertSame(100.0, $realisasi->realisasi_keuangan_persen);
        $this->assertSame(0.0, $realisasi->sisa_anggaran_rp);
        $this->assertDatabaseHas('realisasi_fisik_keuangans', [
            'id' => $realisasi->id,
            'tw_1_rp' => 0,
            'tw_2_rp' => 10,
            'tw_3_rp' => 50,
            'tw_4_rp' => 100,
            'realisasi_keuangan_rp' => 100,
        ]);

        $this->get(route('realisasi.index', ['tahun' => 2026]))
            ->assertOk()
            ->assertSee('Paket Pekerjaan per Tahun')
            ->assertSee('Lihat/Edit Realisasi')
            ->assertSee('Rp 10')
            ->assertSee('Rp 50')
            ->assertSee('Rp 100');

        $this->get(route('realisasi.show', $realisasi))
            ->assertOk()
            ->assertDontSee('Dokumentasi')
            ->assertSee('Juni')
            ->assertSee('Juli')
            ->assertSee('Agustus')
            ->assertSee('November')
            ->assertSee('Total TW')
            ->assertSee('Rp 10')
            ->assertSee('Rp 50')
            ->assertSee('Rp 100');

        $this->get(route('realisasi.print', $realisasi))
            ->assertOk()
            ->assertDontSee('Dokumentasi')
            ->assertSee('Juni')
            ->assertSee('Agustus')
            ->assertSee('Rp 100');

        $this->get(route('realisasi.edit', $realisasi))
            ->assertOk()
            ->assertSee('name="realisasi_bulanan[12]"', false)
            ->assertSee('value="50"', false)
            ->assertSee('value="Rp 100"', false)
            ->assertDontSee('Dokumentasi')
            ->assertDontSee('name="foto"', false);

        $exportResponse = $this->get(route('realisasi.export', $realisasi))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $spreadsheet = $this->loadExport($exportResponse->streamedContent());
        $worksheet = $spreadsheet->getActiveSheet();

        $this->assertSame('Paket Pekerjaan', $worksheet->getCell('B1')->getValue());
        $this->assertSame('TW 1', $worksheet->getCell('E1')->getValue());
        $this->assertSame('TW 4', $worksheet->getCell('H1')->getValue());
        $this->assertSame('Total Realisasi', $worksheet->getCell('I1')->getValue());
        $this->assertEquals(0, $worksheet->getCell('E2')->getValue());
        $this->assertEquals(10, $worksheet->getCell('F2')->getValue());
        $this->assertEquals(50, $worksheet->getCell('G2')->getValue());
        $this->assertEquals(100, $worksheet->getCell('H2')->getValue());
        $this->assertEquals(100, $worksheet->getCell('I2')->getValue());
        $this->assertEquals(1, $worksheet->getCell('J2')->getValue());
    }

    public function test_december_only_reaches_tw4_and_edit_recalculates_all_totals(): void
    {
        $subKegiatan = $this->createSubKegiatan('Sumur Bor');
        $user = User::factory()->create();
        $monthlyValues = array_fill(1, 12, 0);
        $monthlyValues[12] = 99000000;

        $this->actingAs($user)
            ->post(route('realisasi.store'), $this->validPayload($subKegiatan, [
                'anggaran_rp' => 100000000,
                'realisasi_bulanan' => $monthlyValues,
            ]))
            ->assertRedirect();

        $realisasi = RealisasiFisikKeuangan::query()
            ->where('sub_kegiatan_id', $subKegiatan->id)
            ->firstOrFail();

        $this->assertSame(0.0, $realisasi->tw_1_rp);
        $this->assertSame(0.0, $realisasi->tw_2_rp);
        $this->assertSame(0.0, $realisasi->tw_3_rp);
        $this->assertSame(99000000.0, $realisasi->tw_4_rp);
        $this->assertSame(99.0, $realisasi->realisasi_keuangan_persen);
        $this->assertSame(1000000.0, $realisasi->sisa_anggaran_rp);

        $this->get(route('realisasi.index'))
            ->assertOk()
            ->assertSee('Rp 99.000.000')
            ->assertSee('Rp 1.000.000');

        $monthlyValues[6] = 1000000;
        $this->put(route('realisasi.update', $realisasi), $this->validPayload($subKegiatan, [
            'anggaran_rp' => 100000000,
            'realisasi_bulanan' => $monthlyValues,
        ]))->assertRedirect();

        $realisasi->refresh();
        $this->assertSame(1000000.0, $realisasi->tw_2_rp);
        $this->assertSame(100000000.0, $realisasi->tw_4_rp);
        $this->assertSame(100.0, $realisasi->realisasi_keuangan_persen);
        $this->assertSame(0.0, $realisasi->sisa_anggaran_rp);
        $this->assertDatabaseHas('realisasi_keuangan_bulanans', [
            'realisasi_id' => $realisasi->id,
            'bulan' => 6,
            'nilai_rp' => 1000000,
        ]);
    }

    public function test_empty_months_and_budget_return_zero_totals_and_blank_remainder(): void
    {
        $subKegiatan = $this->createSubKegiatan();

        $this->actingAs(User::factory()->create())
            ->post(route('realisasi.store'), $this->validPayload($subKegiatan, [
                'anggaran_rp' => '',
                'realisasi_bulanan' => array_fill(1, 12, null),
            ]))
            ->assertRedirect();

        $realisasi = RealisasiFisikKeuangan::query()->firstOrFail();

        $this->assertSame(0.0, $realisasi->tw_1_rp);
        $this->assertSame(0.0, $realisasi->tw_2_rp);
        $this->assertSame(0.0, $realisasi->tw_3_rp);
        $this->assertSame(0.0, $realisasi->tw_4_rp);
        $this->assertSame(0.0, $realisasi->total_realisasi_keuangan_rp);
        $this->assertSame(0.0, $realisasi->realisasi_keuangan_persen);
        $this->assertNull($realisasi->sisa_anggaran_rp);

        $editResponse = $this->get(route('realisasi.edit', $realisasi))->assertOk();
        $this->assertMatchesRegularExpression(
            '/<input(?=[^>]*id="sisa_anggaran_rp")(?=[^>]*value="")(?=[^>]*readonly)[^>]*>/s',
            $editResponse->getContent(),
        );

        $exportResponse = $this->get(route('realisasi.export', $realisasi))->assertOk();
        $worksheet = $this->loadExport($exportResponse->streamedContent())->getActiveSheet();
        $this->assertEquals(0, $worksheet->getCell('E2')->getValue());
        $this->assertEquals(0, $worksheet->getCell('H2')->getValue());
        $this->assertEquals(0, $worksheet->getCell('I2')->getValue());
        $this->assertNull($worksheet->getCell('K2')->getValue());
    }

    public function test_monthly_values_reject_non_numeric_negative_and_over_budget_totals(): void
    {
        $subKegiatan = $this->createSubKegiatan();
        $user = User::factory()->create();
        $monthlyValues = array_fill(1, 12, 0);
        $monthlyValues[6] = 100.01;
        $payload = $this->validPayload($subKegiatan, [
            'anggaran_rp' => 100,
            'realisasi_bulanan' => $monthlyValues,
        ]);
        $budgetLimitMessage = 'Total Realisasi Keuangan (TW 4) tidak boleh melebihi Anggaran (persentase maksimal 100%).';

        $this->actingAs($user)
            ->from(route('realisasi.create'))
            ->followingRedirects()
            ->post(route('realisasi.store'), $payload)
            ->assertOk()
            ->assertSee($budgetLimitMessage);

        $payload['realisasi_bulanan'][6] = 'bukan angka';
        $this->from(route('realisasi.create'))
            ->post(route('realisasi.store'), $payload)
            ->assertSessionHasErrors('realisasi_bulanan.6');

        $payload['realisasi_bulanan'][6] = 0;
        $payload['realisasi_bulanan'][3] = -1;
        $this->from(route('realisasi.create'))
            ->post(route('realisasi.store'), $payload)
            ->assertSessionHasErrors('realisasi_bulanan.3');

        $this->assertDatabaseCount('realisasi_fisik_keuangans', 0);
    }

    public function test_year_filter_does_not_include_realizations_from_other_years(): void
    {
        $selectedSubKegiatan = $this->createSubKegiatan('Paket Tahun 2026');
        $otherSubKegiatan = $this->createSubKegiatan('Paket Tahun 2025');
        $otherSubKegiatan->update(['tahun_anggaran' => 2025]);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('realisasi.store'), $this->validPayload($selectedSubKegiatan, [
            'tahun' => 2026,
        ]))->assertRedirect();
        $this->post(route('realisasi.store'), $this->validPayload($otherSubKegiatan, [
            'tahun' => 2025,
        ]))->assertRedirect();

        $this->get(route('realisasi.index', ['tahun' => 2026]))
            ->assertOk()
            ->assertSee('Paket Tahun 2026')
            ->assertDontSee('Paket Tahun 2025');
    }

    public function test_quarter_migration_backfills_cumulative_values_and_keeps_monthly_rows(): void
    {
        $subKegiatan = $this->createSubKegiatan();

        Schema::table('realisasi_fisik_keuangans', function (Blueprint $table): void {
            $table->dropColumn(['tw_1_rp', 'tw_2_rp', 'tw_3_rp', 'tw_4_rp']);
        });

        $realisasiId = DB::table('realisasi_fisik_keuangans')->insertGetId([
            'sub_kegiatan_id' => $subKegiatan->id,
            'tahun' => 2026,
            'anggaran_rp' => 10000,
            'realisasi_fisik_persen' => 10,
            'realisasi_keuangan_rp' => 1000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ([1 => 100, 2 => 200, 4 => 500, 5 => 200] as $month => $amount) {
            DB::table('realisasi_keuangan_bulanans')->insert([
                'realisasi_id' => $realisasiId,
                'bulan' => $month,
                'tahun' => 2026,
                'nilai_rp' => $amount,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $migration = require database_path('migrations/2026_11_17_052607_add_quarter_values_to_realisasi_fisik_keuangans_table.php');
        $migration->up();

        $this->assertDatabaseHas('realisasi_fisik_keuangans', [
            'id' => $realisasiId,
            'tw_1_rp' => 300,
            'tw_2_rp' => 1000,
            'tw_3_rp' => 1000,
            'tw_4_rp' => 1000,
        ]);
        $this->assertDatabaseCount('realisasi_keuangan_bulanans', 4);
    }

    private function createSubKegiatan(string $name = 'Paket Pekerjaan Uji'): SubKegiatan
    {
        return SubKegiatan::query()->create([
            'nama_sub_kegiatan' => $name,
            'tahun_anggaran' => 2026,
            'pagu_anggaran' => 1500,
            'nilai_kontrak' => 1400,
            'sumber_dana' => 'APBD',
            'status_pekerjaan' => 'Sedang Berjalan',
        ]);
    }

    /**
     * @param  array<string, int|float|string|null|array<int, int|float|string|null>>  $overrides
     * @return array<string, int|float|string|null|array<int, int|float|string|null>>
     */
    private function validPayload(SubKegiatan $subKegiatan, array $overrides = []): array
    {
        return array_replace([
            'sub_kegiatan_id' => $subKegiatan->id,
            'tahun' => 2026,
            'anggaran_rp' => 1000,
            'realisasi_fisik_persen' => 60,
            'realisasi_bulanan' => array_fill(1, 12, 0),
        ], $overrides);
    }

    private function loadExport(string $content): Spreadsheet
    {
        $temporaryFile = tempnam(sys_get_temp_dir(), 'realisasi-export-');
        $this->assertNotFalse($temporaryFile);

        try {
            file_put_contents($temporaryFile, $content);

            return IOFactory::load($temporaryFile);
        } finally {
            if (file_exists($temporaryFile)) {
                unlink($temporaryFile);
            }
        }
    }
}
