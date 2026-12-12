<?php

namespace App\Http\Controllers;

use App\Models\RealisasiFisikKeuangan;
use App\Models\RealisasiKeuanganBulanan;
use App\Models\SubKegiatan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RealisasiFisikKeuanganController extends Controller
{
    public function index(Request $request): View
    {
        $query = RealisasiFisikKeuangan::query()
            ->with(['subKegiatan.kabupaten', 'realisasiKeuanganBulanans']);

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $realisasiList = $query->latest()->paginate(10)->withQueryString();

        $paketQuery = SubKegiatan::query();
        if ($request->filled('tahun')) {
            $paketQuery->where('tahun_anggaran', $request->integer('tahun'));
        }

        $paketPekerjaanByYear = $paketQuery
            ->with([
                'kabupaten',
                'realisasis' => fn ($relation) => $relation
                    ->with('realisasiKeuanganBulanans')
                    ->orderByDesc('tahun'),
            ])
            ->orderByDesc('tahun_anggaran')
            ->orderByDesc('id')
            ->get([
                'id',
                'nama_sub_kegiatan',
                'kabupaten_id',
                'kabupaten_names',
                'tahun_anggaran',
                'pagu_anggaran',
                'nilai_kontrak',
                'kontraktor',
                'status_pekerjaan',
            ])
            ->groupBy(fn (SubKegiatan $paketPekerjaan): int => (int) $paketPekerjaan->tahun_anggaran)
            ->sortKeysDesc();

        return view('realisasi.index', compact('realisasiList', 'paketPekerjaanByYear'));
    }

    public function create(Request $request): View
    {
        $subKegiatans = SubKegiatan::query()->orderBy('nama_sub_kegiatan')->get();
        $realisasi = null;
        $presetSubKegiatanId = $request->integer('sub_kegiatan_id') ?: null;
        $presetAnggaran = $request->filled('anggaran_rp') ? (float) $request->input('anggaran_rp') : null;
        $presetTahun = $request->filled('tahun') ? (int) $request->input('tahun') : null;

        return view('realisasi.create', compact(
            'subKegiatans',
            'realisasi',
            'presetSubKegiatanId',
            'presetAnggaran',
            'presetTahun',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedAttributes($request);
        $monthlyValues = $validated['realisasi_bulanan'];
        unset($validated['realisasi_bulanan']);

        $realisasi = DB::transaction(function () use ($validated, $monthlyValues): RealisasiFisikKeuangan {
            $realisasi = RealisasiFisikKeuangan::create($validated);
            $this->saveMonthlyValues($realisasi, $monthlyValues, (int) $validated['tahun']);

            return $realisasi;
        });

        return redirect()->route('realisasi.show', $realisasi)
            ->with('success', 'Data realisasi berhasil ditambahkan!');
    }

    public function show(RealisasiFisikKeuangan $realisasi): View
    {
        $realisasi->load('subKegiatan.kabupaten', 'realisasiKeuanganBulanans');

        return view('realisasi.show', compact('realisasi'));
    }

    public function edit(RealisasiFisikKeuangan $realisasi): View
    {
        $subKegiatans = SubKegiatan::query()->orderBy('nama_sub_kegiatan')->get();
        $realisasi->load('subKegiatan.kabupaten', 'realisasiKeuanganBulanans');

        return view('realisasi.edit', compact('subKegiatans', 'realisasi'));
    }

    public function update(Request $request, RealisasiFisikKeuangan $realisasi): RedirectResponse
    {
        $validated = $this->validatedAttributes($request, $realisasi);
        $monthlyValues = $validated['realisasi_bulanan'];
        unset($validated['realisasi_bulanan']);

        DB::transaction(function () use ($realisasi, $validated, $monthlyValues): void {
            $realisasi->update($validated);
            $this->saveMonthlyValues($realisasi, $monthlyValues, (int) $validated['tahun']);
        });

        return redirect()->route('realisasi.show', $realisasi)
            ->with('success', 'Data realisasi berhasil diperbarui!');
    }

    public function destroy(RealisasiFisikKeuangan $realisasi): RedirectResponse
    {
        $realisasi->delete();

        return redirect()->route('realisasi.index')
            ->with('success', 'Data realisasi berhasil dihapus!');
    }

    public function print(RealisasiFisikKeuangan $realisasi): View
    {
        $realisasi->load('subKegiatan.kabupaten', 'realisasiKeuanganBulanans');

        return view('realisasi.print', compact('realisasi'));
    }

    public function export(RealisasiFisikKeuangan $realisasi): StreamedResponse
    {
        $realisasi->load('subKegiatan.kabupaten', 'realisasiKeuanganBulanans');

        $spreadsheet = new Spreadsheet;
        $worksheet = $spreadsheet->getActiveSheet();
        $worksheet->setTitle('Realisasi');
        $worksheet->fromArray([
            [
                'No',
                'Paket Pekerjaan',
                'Anggaran',
                'Realisasi Fisik',
                'TW 1',
                'TW 2',
                'TW 3',
                'TW 4',
                'Total Realisasi',
                'Realisasi Keuangan (%)',
                'Sisa Anggaran',
                'Tahun',
            ],
        ]);
        $worksheet->fromArray([
            [
                1,
                $realisasi->subKegiatan?->nama_sub_kegiatan ?? '-',
                (float) $realisasi->anggaran_rp,
                (float) $realisasi->realisasi_fisik_persen,
                (float) $realisasi->tw_1_rp,
                (float) $realisasi->tw_2_rp,
                (float) $realisasi->tw_3_rp,
                (float) $realisasi->tw_4_rp,
                (float) $realisasi->total_realisasi_keuangan_rp,
                $realisasi->realisasi_keuangan_persen / 100,
                $realisasi->sisa_anggaran_rp,
                $realisasi->tahun,
            ],
        ], null, 'A2');

        $worksheet->getStyle('A1:L1')->getFont()->setBold(true);
        foreach (range('A', 'L') as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }

        foreach (['C2', 'E2:I2', 'K2'] as $range) {
            $worksheet->getStyle($range)->getNumberFormat()->setFormatCode('"Rp" #,##0.00');
        }

        $worksheet->getStyle('D2')->getNumberFormat()->setFormatCode('0.00"%"');
        $worksheet->getStyle('J2')->getNumberFormat()->setFormatCode('0.00%');

        $filename = "realisasi-fisik-keuangan-{$realisasi->tahun}.xlsx";

        return response()->streamDownload(
            static function () use ($spreadsheet): void {
                (new Xlsx($spreadsheet))->save('php://output');
            },
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request, ?RealisasiFisikKeuangan $realisasi = null): array
    {
        $rules = [
            'sub_kegiatan_id' => 'required|exists:sub_kegiatans,id',
            'tahun' => 'required|integer|between:1900,2100',
            'anggaran_rp' => 'nullable|numeric|min:0',
            'realisasi_fisik_persen' => 'required|numeric|between:0,100',
            'realisasi_bulanan' => 'required|array|size:12|required_array_keys:1,2,3,4,5,6,7,8,9,10,11,12',
            'realisasi_bulanan.*' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
        ];

        $validator = Validator::make($request->all(), $rules, [
            'realisasi_bulanan.*.numeric' => 'Nilai realisasi setiap bulan harus berupa angka.',
            'realisasi_bulanan.*.min' => 'Nilai realisasi setiap bulan tidak boleh negatif.',
        ], [
            'sub_kegiatan_id' => 'Paket Pekerjaan',
        ]);

        $validator->after(function ($validator) use ($request): void {
            $anggaran = $request->input('anggaran_rp');
            $monthlyValues = $request->input('realisasi_bulanan', []);

            if (! is_array($monthlyValues) || ($anggaran !== null && $anggaran !== '' && ! is_numeric($anggaran))) {
                return;
            }

            foreach ($monthlyValues as $monthlyValue) {
                if ($monthlyValue !== null && $monthlyValue !== '' && ! is_numeric($monthlyValue)) {
                    return;
                }
            }

            $quarterTotals = RealisasiFisikKeuangan::calculateQuarterTotals($monthlyValues);

            if ($quarterTotals[4] > (float) ($anggaran ?? 0)) {
                $validator->errors()->add(
                    'realisasi_bulanan',
                    'Total Realisasi Keuangan (TW 4) tidak boleh melebihi Anggaran (persentase maksimal 100%).',
                );
            }
        });

        $validated = $validator->validate();
        $monthlyValues = $validated['realisasi_bulanan'];
        $monthlyValues = array_map(
            static fn (mixed $value): float => (float) ($value ?? 0),
            $monthlyValues,
        );
        $quarterTotals = RealisasiFisikKeuangan::calculateQuarterTotals($monthlyValues);

        foreach (range(1, 4) as $quarter) {
            $validated["tw_{$quarter}_rp"] = $quarterTotals[$quarter];
        }

        $validated['anggaran_rp'] = (float) ($validated['anggaran_rp'] ?? 0);
        $validated['realisasi_keuangan_rp'] = $quarterTotals[4];

        return $validated;
    }

    /**
     * @param  array<int, int|float|string>  $monthlyValues
     */
    private function saveMonthlyValues(RealisasiFisikKeuangan $realisasi, array $monthlyValues, int $year): void
    {
        $monthlyRelation = $realisasi->realisasiKeuanganBulanans();

        foreach (array_keys(RealisasiKeuanganBulanan::NAMA_BULAN) as $month) {
            $monthlyRelation->updateOrCreate(
                ['bulan' => $month, 'tahun' => $year],
                ['nilai_rp' => round((float) $monthlyValues[$month], 2)],
            );
        }
    }
}
