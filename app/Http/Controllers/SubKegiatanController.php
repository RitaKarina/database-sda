<?php

namespace App\Http\Controllers;

use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\SubKegiatan;
use App\Services\PublicUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class SubKegiatanController extends Controller
{
    public function __construct(private PublicUploadService $uploads) {}

    public function index(Request $request): View
    {
        $query = SubKegiatan::with('kabupaten');

        if ($request->filled('search')) {
            $query->where('nama_sub_kegiatan', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('tahun_anggaran')) {
            $query->where('tahun_anggaran', $request->tahun_anggaran);
        }

        $subKegiatans = $query->latest()->paginate(10)->withQueryString();

        return view('sub_kegiatan.index', compact('subKegiatans'));
    }

    public function create(): View
    {
        $wilayahNtb = $this->wilayahNtb();
        $subKegiatan = null;

        return view('sub_kegiatan.create', compact('subKegiatan', 'wilayahNtb'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedAttributes($request);
        $photoPath = null;

        try {
            if ($request->hasFile('foto')) {
                $photoPath = $this->uploads->store($request->file('foto'), 'sub-kegiatan');
                $validated['foto_path'] = $photoPath;
            }

            $subKegiatan = SubKegiatan::create($validated);
        } catch (Throwable $exception) {
            $this->uploads->delete($photoPath);

            throw $exception;
        }

        return redirect()->route($this->routePrefix($request).'.show', $subKegiatan)
            ->with('success', 'Data Paket Pekerjaan berhasil ditambahkan!');
    }

    public function show(SubKegiatan $subKegiatan): View
    {
        $subKegiatan->load('kabupaten');

        return view('sub_kegiatan.show', compact('subKegiatan'));
    }

    public function edit(SubKegiatan $subKegiatan): View
    {
        $wilayahNtb = $this->wilayahNtb();
        $subKegiatan->load('kabupaten');

        return view('sub_kegiatan.edit', compact('subKegiatan', 'wilayahNtb'));
    }

    public function update(Request $request, SubKegiatan $subKegiatan): RedirectResponse
    {
        $validated = $this->validatedAttributes($request);
        $oldPhotoPath = $subKegiatan->foto_path;
        $newPhotoPath = null;
        $removePhoto = $request->boolean('hapus_foto');

        try {
            if ($request->hasFile('foto')) {
                $newPhotoPath = $this->uploads->store($request->file('foto'), 'sub-kegiatan');
                $validated['foto_path'] = $newPhotoPath;
            } elseif ($removePhoto) {
                $validated['foto_path'] = null;
            }

            $subKegiatan->update($validated);
        } catch (Throwable $exception) {
            $this->uploads->delete($newPhotoPath);

            throw $exception;
        }

        if ($newPhotoPath !== null || $removePhoto) {
            $this->uploads->delete($oldPhotoPath);
        }

        return redirect()->route($this->routePrefix($request).'.show', $subKegiatan)
            ->with('success', 'Data Paket Pekerjaan berhasil diperbarui!');
    }

    public function destroy(Request $request, SubKegiatan $subKegiatan): RedirectResponse
    {
        $photoPath = $subKegiatan->foto_path;
        $realisasiPhotoPaths = $subKegiatan->realisasis()
            ->whereNotNull('foto_path')
            ->pluck('foto_path')
            ->all();
        $subKegiatan->delete();
        $this->uploads->delete($photoPath);

        foreach ($realisasiPhotoPaths as $realisasiPhotoPath) {
            $this->uploads->delete($realisasiPhotoPath);
        }

        return redirect()->route($this->routePrefix($request).'.index')
            ->with('success', 'Data Paket Pekerjaan berhasil dihapus!');
    }

    public function print(SubKegiatan $subKegiatan): View
    {
        $subKegiatan->load([
            'kabupaten',
            'realisasis' => fn ($query) => $query->orderBy('tahun'),
        ]);

        return view('sub_kegiatan.print', compact('subKegiatan'));
    }

    public function export(SubKegiatan $subKegiatan): View
    {
        return $this->print($subKegiatan);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request): array
    {
        $wilayahNtb = $this->wilayahNtb();
        $requestedKabupaten = $request->input('kabupaten', []);
        $requestedKabupaten = is_array($requestedKabupaten) ? $requestedKabupaten : [];
        $availableKecamatan = collect($wilayahNtb)
            ->only($requestedKabupaten)
            ->flatten()
            ->unique()
            ->values()
            ->all();

        $validated = $request->validate([
            'nama_sub_kegiatan' => 'required|string|max:255',
            'kabupaten_id' => 'nullable|exists:kabupatens,id',
            'kabupaten' => 'nullable|array',
            'kabupaten.*' => ['string', 'distinct', Rule::in(array_keys($wilayahNtb))],
            'kecamatan' => 'nullable|array',
            'kecamatan.*' => ['string', 'distinct', Rule::in($availableKecamatan)],
            'tahun_anggaran' => 'required|integer|digits:4|between:1900,2100',
            'pagu_anggaran' => 'required|numeric|min:0',
            'nilai_kontrak' => 'required|numeric|min:0',
            'kontraktor' => 'nullable|string|max:255',
            'status_pekerjaan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg|mimetypes:image/jpeg|max:10240',
            'hapus_foto' => 'nullable|boolean',
        ], [
            'nama_sub_kegiatan.required' => 'Nama Paket Pekerjaan wajib diisi.',
            'nama_sub_kegiatan.max' => 'Nama Paket Pekerjaan maksimal 255 karakter.',
            'foto.image' => 'Foto harus berupa gambar JPG atau JPEG.',
            'foto.mimes' => 'Foto harus berformat JPG atau JPEG.',
            'foto.mimetypes' => 'Foto harus berformat JPG atau JPEG.',
            'foto.max' => 'Ukuran foto maksimal 10 MB.',
        ], [
            'nama_sub_kegiatan' => 'Nama Paket Pekerjaan',
        ]);

        $selectedKabupaten = $validated['kabupaten'] ?? [];
        if (! $request->exists('kabupaten') && isset($validated['kabupaten_id'])) {
            $legacyKabupaten = Kabupaten::query()->find($validated['kabupaten_id']);
            if ($legacyKabupaten !== null) {
                $selectedKabupaten = [$legacyKabupaten->nama_kabupaten];
            }
        }

        $selectedKecamatan = $validated['kecamatan'] ?? [];
        $validated['kabupaten_names'] = $selectedKabupaten;
        $validated['kecamatan_names'] = $selectedKecamatan;
        $validated['kabupaten_id'] = count($selectedKabupaten) === 1
            ? Kabupaten::query()->where('nama_kabupaten', $selectedKabupaten[0])->value('id')
            : null;

        unset($validated['kabupaten'], $validated['kecamatan'], $validated['foto'], $validated['hapus_foto']);

        return $validated;
    }

    private function routePrefix(Request $request): string
    {
        return $request->routeIs('sub-kegiatan.*') ? 'sub-kegiatan' : 'paket-pekerjaan';
    }

    /**
     * @return array<string, list<string>>
     */
    private function wilayahNtb(): array
    {
        return Kecamatan::query()
            ->select(['kabupaten', 'nama_kecamatan'])
            ->orderBy('kabupaten')
            ->orderBy('nama_kecamatan')
            ->get()
            ->groupBy('kabupaten')
            ->map(fn ($kecamatanList) => $kecamatanList->pluck('nama_kecamatan')->all())
            ->all();
    }
}
