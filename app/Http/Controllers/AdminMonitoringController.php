<?php

namespace App\Http\Controllers;

use App\Models\Bendungan;
use App\Models\DaerahIrigasi;
use App\Models\Embung;
use App\Models\Kecamatan;
use App\Models\PengaduanBencana;
use App\Models\PengamatPengairan;
use App\Models\Perencanaan;
use App\Models\PermintaanData;
use App\Models\RealisasiFisikKeuangan;
use App\Models\SubKegiatan;
use App\Models\User;
use App\UserRole;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminMonitoringController extends Controller
{
    private const CONDITION_CATEGORIES = [
        'Baik',
        'Rusak Ringan',
        'Rusak Sedang',
        'Rusak Berat',
    ];

    public function index(Request $request): View
    {
        $selectedYear = $request->filled('tahun') && is_numeric($request->input('tahun'))
            ? (int) $request->input('tahun')
            : null;

        $availableYears = collect()
            ->merge(SubKegiatan::query()->distinct()->pluck('tahun_anggaran'))
            ->merge(RealisasiFisikKeuangan::query()->distinct()->pluck('tahun'))
            ->merge(Perencanaan::query()->distinct()->pluck('tahun_perencanaan'))
            ->filter(static fn (mixed $year): bool => is_numeric($year) && (int) $year >= 1900)
            ->map(static fn (mixed $year): int => (int) $year)
            ->unique()
            ->sortDesc()
            ->values();

        $infrastructureSummary = [
            'daerah_irigasi' => $this->publicationStats(DaerahIrigasi::class, 'Daerah Irigasi', route('daerah-irigasi.index')),
            'embung' => $this->publicationStats(Embung::class, 'Embung & Tampungan Air', route('embung.index')),
            'bendungan' => $this->publicationStats(Bendungan::class, 'Data Bendungan', route('bendungan.index')),
        ];

        $totalInfrastructure = array_sum(array_column($infrastructureSummary, 'total'));
        $totalPublishedInfrastructure = array_sum(array_column($infrastructureSummary, 'published'));
        $publicationRate = $totalInfrastructure > 0
            ? round(($totalPublishedInfrastructure / $totalInfrastructure) * 100, 1)
            : 0.0;

        $avgCompletenessDi = $this->averageCompleteness(
            DaerahIrigasi::query()->with(['kelembagaans', 'iksiRiwayats', 'riwayatIndeksPertanamans'])->get(),
        );
        $avgCompletenessBendungan = $this->averageCompleteness(Bendungan::query()->get());

        $conditionStats = $this->conditionBreakdown();

        $paketQuery = SubKegiatan::query();
        $realisasiQuery = RealisasiFisikKeuangan::query();
        $perencanaanQuery = Perencanaan::query();

        if ($selectedYear !== null) {
            $paketQuery->where('tahun_anggaran', $selectedYear);
            $realisasiQuery->where('tahun', $selectedYear);
            $perencanaanQuery->where('tahun_perencanaan', $selectedYear);
        }

        $paketAggregate = (clone $paketQuery)
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('COALESCE(SUM(pagu_anggaran), 0) AS total_pagu')
            ->selectRaw('COALESCE(SUM(nilai_kontrak), 0) AS total_kontrak')
            ->first();

        $paketStatusCounts = (clone $paketQuery)
            ->selectRaw("COALESCE(NULLIF(status_pekerjaan, ''), 'Tidak Diisi') AS status_label, COUNT(*) AS jumlah")
            ->groupBy('status_label')
            ->pluck('jumlah', 'status_label')
            ->map(static fn (mixed $count): int => (int) $count)
            ->all();

        $realisasiAggregate = (clone $realisasiQuery)
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('COALESCE(SUM(anggaran_rp), 0) AS total_anggaran')
            ->selectRaw('COALESCE(SUM(realisasi_keuangan_rp), 0) AS total_realisasi')
            ->selectRaw('COALESCE(AVG(realisasi_fisik_persen), 0) AS avg_fisik')
            ->selectRaw('COALESCE(SUM(tw_1_rp), 0) AS tw_1')
            ->selectRaw('COALESCE(SUM(tw_2_rp), 0) AS tw_2')
            ->selectRaw('COALESCE(SUM(tw_3_rp), 0) AS tw_3')
            ->selectRaw('COALESCE(SUM(tw_4_rp), 0) AS tw_4')
            ->first();

        $totalAnggaranRealisasi = (float) ($realisasiAggregate->total_anggaran ?? 0);
        $totalRealisasiKeuangan = (float) ($realisasiAggregate->total_realisasi ?? 0);
        $serapanKeuanganPersen = $totalAnggaranRealisasi > 0
            ? round(($totalRealisasiKeuangan / $totalAnggaranRealisasi) * 100, 1)
            : 0.0;

        $lowestProgressRealisasi = (clone $realisasiQuery)
            ->with('subKegiatan')
            ->orderBy('realisasi_fisik_persen')
            ->limit(5)
            ->get();

        $perencanaanAggregate = (clone $perencanaanQuery)
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN dokumen_ded_path IS NOT NULL AND dokumen_ded_path != "" THEN 1 ELSE 0 END) AS with_ded')
            ->selectRaw('SUM(CASE WHEN dokumen_rc_path IS NOT NULL AND dokumen_rc_path != "" THEN 1 ELSE 0 END) AS with_rc')
            ->first();

        $pengaduanByStatus = array_fill_keys(PengaduanBencana::STATUSES, 0);
        foreach (
            PengaduanBencana::query()
                ->selectRaw('status, COUNT(*) AS jumlah')
                ->groupBy('status')
                ->pluck('jumlah', 'status') as $status => $jumlah
        ) {
            if (array_key_exists($status, $pengaduanByStatus)) {
                $pengaduanByStatus[$status] = (int) $jumlah;
            }
        }
        $totalPengaduan = array_sum($pengaduanByStatus);
        $pengaduanTerbuka = $totalPengaduan - $pengaduanByStatus['selesai'];

        $recentOpenPengaduan = PengaduanBencana::query()
            ->with('tanggapans')
            ->where('status', '!=', 'selesai')
            ->latest('waktu_pengaduan')
            ->limit(5)
            ->get();

        $permintaanByStatus = array_fill_keys(PermintaanData::STATUSES, 0);
        foreach (
            PermintaanData::query()
                ->selectRaw('status, COUNT(*) AS jumlah')
                ->groupBy('status')
                ->pluck('jumlah', 'status') as $status => $jumlah
        ) {
            if (array_key_exists($status, $permintaanByStatus)) {
                $permintaanByStatus[$status] = (int) $jumlah;
            }
        }
        $totalPermintaan = array_sum($permintaanByStatus);
        $permintaanTerbuka = $totalPermintaan - $permintaanByStatus['selesai'];

        $recentOpenPermintaan = PermintaanData::query()
            ->where('status', '!=', 'selesai')
            ->latest('tanggal')
            ->limit(5)
            ->get();

        $totalPengamat = PengamatPengairan::query()->count();
        $pengamatAktif = PengamatPengairan::query()->where('aktif', true)->count();
        $totalKecamatan = Kecamatan::query()->count();
        $mappedKecamatan = DB::table('pengamat_pengairan_kecamatans')
            ->select('kabupaten', 'kecamatan')
            ->distinct()
            ->get()
            ->count();
        $cakupanPengamatPersen = $totalKecamatan > 0
            ? min(100.0, round(($mappedKecamatan / $totalKecamatan) * 100, 1))
            : 0.0;

        $users = User::query()
            ->orderByRaw('CASE WHEN role = ? THEN 0 ELSE 1 END', [UserRole::Admin->value])
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'created_at']);

        $userStats = [
            'total' => $users->count(),
            'admin' => $users->filter(static fn (User $user): bool => $user->isAdmin())->count(),
            'operator' => $users->filter(static fn (User $user): bool => ! $user->isAdmin())->count(),
        ];

        $chartPayload = [
            'condition' => $conditionStats,
            'quarters' => [
                'labels' => ['TW 1', 'TW 2', 'TW 3', 'TW 4'],
                'values' => [
                    round((float) ($realisasiAggregate->tw_1 ?? 0), 2),
                    round((float) ($realisasiAggregate->tw_2 ?? 0), 2),
                    round((float) ($realisasiAggregate->tw_3 ?? 0), 2),
                    round((float) ($realisasiAggregate->tw_4 ?? 0), 2),
                ],
                'budget' => round($totalAnggaranRealisasi, 2),
            ],
            'services' => [
                'pengaduanLabels' => array_map('ucfirst', array_keys($pengaduanByStatus)),
                'pengaduanValues' => array_values($pengaduanByStatus),
                'permintaanLabels' => array_map('ucfirst', array_keys($permintaanByStatus)),
                'permintaanValues' => array_values($permintaanByStatus),
            ],
        ];

        return view('admin.monitoring', [
            'selectedYear' => $selectedYear,
            'availableYears' => $availableYears,
            'infrastructureSummary' => $infrastructureSummary,
            'totalInfrastructure' => $totalInfrastructure,
            'totalPublishedInfrastructure' => $totalPublishedInfrastructure,
            'publicationRate' => $publicationRate,
            'avgCompletenessDi' => $avgCompletenessDi,
            'avgCompletenessBendungan' => $avgCompletenessBendungan,
            'paketSummary' => [
                'total' => (int) ($paketAggregate->total ?? 0),
                'total_pagu' => (float) ($paketAggregate->total_pagu ?? 0),
                'total_kontrak' => (float) ($paketAggregate->total_kontrak ?? 0),
                'statuses' => $paketStatusCounts,
            ],
            'realisasiSummary' => [
                'total' => (int) ($realisasiAggregate->total ?? 0),
                'total_anggaran' => $totalAnggaranRealisasi,
                'total_realisasi' => $totalRealisasiKeuangan,
                'sisa_anggaran' => max(0.0, $totalAnggaranRealisasi - $totalRealisasiKeuangan),
                'serapan_persen' => $serapanKeuanganPersen,
                'avg_fisik' => round((float) ($realisasiAggregate->avg_fisik ?? 0), 1),
            ],
            'lowestProgressRealisasi' => $lowestProgressRealisasi,
            'perencanaanSummary' => [
                'total' => (int) ($perencanaanAggregate->total ?? 0),
                'with_ded' => (int) ($perencanaanAggregate->with_ded ?? 0),
                'with_rc' => (int) ($perencanaanAggregate->with_rc ?? 0),
            ],
            'pengaduanByStatus' => $pengaduanByStatus,
            'totalPengaduan' => $totalPengaduan,
            'pengaduanTerbuka' => $pengaduanTerbuka,
            'recentOpenPengaduan' => $recentOpenPengaduan,
            'permintaanByStatus' => $permintaanByStatus,
            'totalPermintaan' => $totalPermintaan,
            'permintaanTerbuka' => $permintaanTerbuka,
            'recentOpenPermintaan' => $recentOpenPermintaan,
            'pengamatSummary' => [
                'total' => $totalPengamat,
                'aktif' => $pengamatAktif,
                'total_kecamatan' => $totalKecamatan,
                'mapped_kecamatan' => $mappedKecamatan,
                'cakupan_persen' => $cakupanPengamatPersen,
            ],
            'users' => $users,
            'userStats' => $userStats,
            'chartPayload' => $chartPayload,
        ]);
    }

    /**
     * @return array{label: string, url: string, total: int, published: int, draft: int, rate: float}
     */
    private function publicationStats(string $modelClass, string $label, string $url): array
    {
        $counts = $modelClass::query()
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN status_publikasi = ? THEN 1 ELSE 0 END) AS published', ['publik'])
            ->selectRaw('SUM(CASE WHEN status_publikasi = ? THEN 1 ELSE 0 END) AS draft', ['draft'])
            ->first();

        $total = (int) ($counts->total ?? 0);
        $published = (int) ($counts->published ?? 0);
        $draft = (int) ($counts->draft ?? 0);

        return [
            'label' => $label,
            'url' => $url,
            'total' => $total,
            'published' => $published,
            'draft' => $draft,
            'rate' => $total > 0 ? round(($published / $total) * 100, 1) : 0.0,
        ];
    }

    /**
     * @return array{labels: list<string>, embung: list<int>, bendungan: list<int>}
     */
    private function conditionBreakdown(): array
    {
        $embungCounts = array_fill_keys(self::CONDITION_CATEGORIES, 0);
        $bendunganCounts = array_fill_keys(self::CONDITION_CATEGORIES, 0);

        foreach (
            Embung::query()
                ->whereIn('kondisi', self::CONDITION_CATEGORIES)
                ->selectRaw('kondisi, COUNT(*) AS jumlah')
                ->groupBy('kondisi')
                ->pluck('jumlah', 'kondisi') as $kondisi => $jumlah
        ) {
            $embungCounts[$kondisi] = (int) $jumlah;
        }

        foreach (
            Bendungan::query()
                ->whereIn('kondisi', self::CONDITION_CATEGORIES)
                ->selectRaw('kondisi, COUNT(*) AS jumlah')
                ->groupBy('kondisi')
                ->pluck('jumlah', 'kondisi') as $kondisi => $jumlah
        ) {
            $bendunganCounts[$kondisi] = (int) $jumlah;
        }

        return [
            'labels' => self::CONDITION_CATEGORIES,
            'embung' => array_values($embungCounts),
            'bendungan' => array_values($bendunganCounts),
        ];
    }

    /**
     * @param  Collection<int, DaerahIrigasi|Bendungan>  $records
     */
    private function averageCompleteness(Collection $records): float
    {
        if ($records->isEmpty()) {
            return 0.0;
        }

        return round((float) $records->avg('kelengkapan_data'), 1);
    }
}
