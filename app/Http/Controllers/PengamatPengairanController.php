<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\PengamatPengairan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PengamatPengairanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $filter = $request->input('filter');

        $query = PengamatPengairan::query()
            ->with('kecamatans')
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('nama_wilayah', 'like', "%{$search}%")
                    ->orWhere('nama_pengamat', 'like', "%{$search}%");
            });
        }

        if ($filter === 'belum-terpetakan') {
            $query->doesntHave('kecamatans');
        }

        $pengamatPengairans = $query->paginate(15)->withQueryString();

        $kecamatanChoices = Kecamatan::query()
            ->orderBy('kabupaten')
            ->orderBy('nama_kecamatan')
            ->get(['kabupaten', 'nama_kecamatan'])
            ->groupBy('kabupaten');

        $mapped = DB::table('pengamat_pengairan_kecamatans')
            ->select('kabupaten', 'kecamatan')
            ->distinct()
            ->get()
            ->map(static fn ($item): string => $item->kabupaten.'|'.$item->kecamatan);

        $kecamatansWithoutPengamat = Kecamatan::query()
            ->orderBy('kabupaten')
            ->orderBy('nama_kecamatan')
            ->get(['kabupaten', 'nama_kecamatan'])
            ->filter(static fn (Kecamatan $item) => ! $mapped->contains($item->kabupaten.'|'.$item->nama_kecamatan))
            ->values();

        return view('pengamat-pengairan.index', compact(
            'pengamatPengairans',
            'kecamatanChoices',
            'kecamatansWithoutPengamat',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePengamat($request);
        $kecamatans = $validated['kecamatans'] ?? [];
        unset($validated['kecamatans']);

        DB::transaction(function () use ($validated, $kecamatans): void {
            $pengamat = PengamatPengairan::query()->create($validated);
            $this->syncKecamatans($pengamat, $kecamatans);
        });

        $this->clearPengamatCache();

        return redirect()->route('admin.pengamat-pengairan.index')
            ->with('success', 'Pengamat kewenangan berhasil ditambahkan.');
    }

    public function update(Request $request, PengamatPengairan $pengamatPengairan): RedirectResponse
    {
        $validated = $this->validatePengamat($request);
        $kecamatans = $validated['kecamatans'] ?? [];
        unset($validated['kecamatans']);

        DB::transaction(function () use ($pengamatPengairan, $validated, $kecamatans): void {
            $pengamatPengairan->update($validated);
            $this->syncKecamatans($pengamatPengairan, $kecamatans);
        });

        $this->clearPengamatCache();

        return redirect()->route('admin.pengamat-pengairan.index')
            ->with('success', 'Pengamat kewenangan berhasil diperbarui.');
    }

    public function destroy(PengamatPengairan $pengamatPengairan): RedirectResponse
    {
        $pengamatPengairan->delete();
        $this->clearPengamatCache();

        return redirect()->route('admin.pengamat-pengairan.index')
            ->with('success', 'Pengamat kewenangan berhasil dihapus.');
    }

    private function validatePengamat(Request $request): array
    {
        return $request->validate([
            'nama_wilayah' => ['required', 'string', 'max:255'],
            'nama_pengamat' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'daerah_irigasi' => ['nullable', 'string', 'max:10000'],
            'aktif' => ['nullable', 'boolean'],
            'kecamatans' => ['array'],
            'kecamatans.*' => ['string'],
        ]);
    }

    private function syncKecamatans(PengamatPengairan $pengamat, array $kecamatans): void
    {
        $pengamat->kecamatans()->delete();

        foreach ($kecamatans as $value) {
            [$kabupaten, $kecamatan] = array_pad(explode('|', $value, 2), 2, '');
            if ($kabupaten === '' || $kecamatan === '') {
                continue;
            }

            $pengamat->kecamatans()->updateOrCreate([
                'kecamatan' => $kecamatan,
                'kabupaten' => $kabupaten,
            ]);
        }
    }

    private function clearPengamatCache(): void
    {
        $version = (int) Cache::get('pengamat-pengairan:version', 1);
        Cache::forever('pengamat-pengairan:version', $version + 1);
    }
}
