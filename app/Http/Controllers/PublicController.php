<?php

namespace App\Http\Controllers;

use App\Models\Bendungan;
use App\Models\DaerahIrigasi;
use App\Models\Embung;
use App\Models\PengaduanBencana;
use App\Models\PengamatPengairan;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function pengamatPengairan(Request $request): JsonResponse
    {
        $kabupaten = trim((string) $request->query('kabupaten', ''));
        $kecamatan = trim((string) $request->query('kecamatan', ''));

        if ($kabupaten === '' || $kecamatan === '') {
            return response()->json(['pengamat' => []]);
        }

        $cacheVersion = (int) Cache::get('pengamat-pengairan:version', 1);
        $pengamat = Cache::remember(
            'pengamat-pengairan:v'.$cacheVersion.':'.sha1($kabupaten.'|'.$kecamatan),
            now()->addMinutes(5),
            function () use ($kabupaten, $kecamatan): array {
                return PengamatPengairan::query()
                    ->where('aktif', true)
                    ->whereHas('kecamatans', function (Builder $query) use ($kabupaten, $kecamatan): void {
                        $query->where('kabupaten', $kabupaten)
                            ->where('kecamatan', $kecamatan);
                    })
                    ->orderBy('nama_pengamat')
                    ->get(['id', 'nama_wilayah', 'nama_pengamat', 'no_hp', 'daerah_irigasi'])
                    ->map(static fn (PengamatPengairan $item): array => [
                        'nama_pengamat' => $item->nama_pengamat,
                        'nama_wilayah' => $item->nama_wilayah,
                        'daerah_irigasi' => $item->daerah_irigasi,
                        'no_hp' => config('pengaduan.tampilkan_hp_pengamat', false) ? $item->no_hp : null,
                    ])
                    ->all();
            },
        );

        return response()->json(['pengamat' => $pengamat]);
    }

    public function index(): View
    {
        $daerahIrigasi = DaerahIrigasi::query()
            ->where('status_publikasi', 'publik')
            ->select([
                'id',
                'nama_di',
                'kabupaten',
                'kecamatan',
                'luas_fungsional',
                'kewenangan',
                'status_fungsi',
            ])
            ->latest('id')
            ->paginate(10, ['*'], 'di_page');

        $embung = Embung::query()
            ->where('status_publikasi', 'publik')
            ->select([
                'id',
                'nama_embung',
                'kabupaten',
                'kecamatan',
                'desa',
                'volume_tampungan',
                'luas_genangan',
                'status_fungsi',
            ])
            ->orderBy('nama_embung')
            ->paginate(10, ['*'], 'embung_page');

        return view('public.home', [
            'totalDaerahIrigasi' => DaerahIrigasi::query()->where('status_publikasi', 'publik')->count(),
            'totalEmbung' => Embung::query()->where('status_publikasi', 'publik')->count(),
            'daerahIrigasi' => $daerahIrigasi,
            'embung' => $embung,
            'spatialDaerahIrigasi' => $this->publishedSpatialIrrigation(),
        ]);
    }

    public function statusPengaduan(Request $request): View
    {
        $query = PengaduanBencana::query()
            ->with('tanggapans')
            ->latest('waktu_pengaduan');

        if (in_array($request->input('status'), PengaduanBencana::STATUSES, true)) {
            $query->where('status', $request->input('status'));
        }

        $pengaduans = $query->paginate(10)->withQueryString();

        return view('public.status-pengaduan', compact('pengaduans'));
    }

    public function checkTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_tiket' => ['required', 'string', 'max:32', 'regex:/^#?[A-Za-z0-9\-]{6,32}$/'],
        ], [
            'nomor_tiket.regex' => 'Format kode tiket tidak valid. Contoh: ADU-7K3M9P2X.',
        ]);

        $kodeTiket = strtoupper(ltrim(trim($validated['nomor_tiket']), '#'));
        $pengaduan = PengaduanBencana::query()
            ->where('kode_tiket', $kodeTiket)
            ->first();

        if ($pengaduan === null) {
            return redirect()
                ->route('public.status-pengaduan')
                ->withInput()
                ->withErrors([
                    'nomor_tiket' => 'Kode tiket tidak ditemukan. Periksa kembali kode tiket Anda.',
                ]);
        }

        return redirect()->route('public.status-pengaduan.show', [
            'kodeTiket' => $pengaduan->kode_tiket,
        ]);
    }

    public function showTicket(string $kodeTiket): View
    {
        $normalized = strtoupper(trim($kodeTiket));
        $pengaduanBencana = PengaduanBencana::query()
            ->where('kode_tiket', $normalized)
            ->with('tanggapans')
            ->firstOrFail();

        return view('public.status-pengaduan-show', compact('pengaduanBencana'));
    }

    public function moduleStatus(): JsonResponse
    {
        $mapAvailable = $this->publishedSpatialIrrigation()->isNotEmpty();

        $publishedInfrastructureExists = DaerahIrigasi::query()->where('status_publikasi', 'publik')->exists()
            || Embung::query()->where('status_publikasi', 'publik')->exists()
            || Bendungan::query()->where('status_publikasi', 'publik')->exists();

        return response()->json([
            'modules' => [
                'peta' => [
                    'available' => $mapAvailable,
                    'label' => $mapAvailable ? 'Aktif' : 'Belum tersedia',
                ],
                'teknis' => [
                    'available' => $publishedInfrastructureExists,
                    'label' => $publishedInfrastructureExists ? 'Tersedia' : 'Belum tersedia',
                ],
                'lainnya' => [
                    'available' => $publishedInfrastructureExists,
                    'label' => $publishedInfrastructureExists ? 'Publik' : 'Belum tersedia',
                ],
            ],
        ]);
    }

    /**
     * @return Collection<int, array{name: string, latitude: string|null, longitude: string|null, map_url: string|null}>
     */
    private function publishedSpatialIrrigation(): Collection
    {
        return DaerahIrigasi::query()
            ->where('status_publikasi', 'publik')
            ->where(function (Builder $query): void {
                $query->where(function (Builder $query): void {
                    $query->whereNotNull('latitude')->whereNotNull('longitude');
                })->orWhereNotNull('peta_skema_path');
            })
            ->get(['nama_di', 'latitude', 'longitude', 'peta_skema_path'])
            ->map(function (DaerahIrigasi $irrigation): array {
                $mapPath = $irrigation->peta_skema_path;
                $mapUrl = $mapPath !== null && Storage::disk('public')->exists($mapPath)
                    ? Storage::disk('public')->url($mapPath)
                    : null;

                return [
                    'name' => $irrigation->nama_di,
                    'latitude' => $irrigation->latitude !== null ? (string) $irrigation->latitude : null,
                    'longitude' => $irrigation->longitude !== null ? (string) $irrigation->longitude : null,
                    'map_url' => $mapUrl,
                ];
            })
            ->filter(static fn (array $spatialData): bool => (
                $spatialData['latitude'] !== null && $spatialData['longitude'] !== null
            ) || $spatialData['map_url'] !== null)
            ->values();
    }
}
