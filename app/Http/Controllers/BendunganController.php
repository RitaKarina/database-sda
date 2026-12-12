<?php

namespace App\Http\Controllers;

use App\Models\Bendungan;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Services\PublicUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class BendunganController extends Controller
{
    public function __construct(private PublicUploadService $uploads) {}

    public function index(Request $request): View
    {
        $kabupatens = Kabupaten::all();

        $query = Bendungan::with('kabupaten');

        if ($request->filled('search')) {
            $query->where('nama_bendungan', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('kabupaten_id')) {
            $query->where('kabupaten_id', $request->kabupaten_id);
        }

        $bendungans = $query->latest()->paginate(10)->withQueryString();

        return view('bendungan.index', compact('bendungans', 'kabupatens'));
    }

    public function printAll(Request $request): View
    {
        $query = Bendungan::with('kabupaten');

        if ($request->filled('search')) {
            $query->where('nama_bendungan', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('kabupaten_id')) {
            $query->where('kabupaten_id', $request->kabupaten_id);
        }

        $bendungans = $query->latest()->get();
        $filters = $request->only(['search', 'kabupaten_id']);
        $filterKabupatenName = filled($filters['kabupaten_id'] ?? null)
            ? Kabupaten::query()->whereKey($filters['kabupaten_id'])->value('nama_kabupaten')
            : null;

        return view('bendungan.print-list', compact('bendungans', 'filters', 'filterKabupatenName'));
    }

    public function create(): View
    {
        $bendungan = null;
        $kabupatens = Kabupaten::query()->orderBy('nama_kabupaten')->get();
        $kecamatanByKabupaten = $this->kecamatanByKabupaten();

        return view('bendungan.create', compact('bendungan', 'kabupatens', 'kecamatanByKabupaten'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedAttributes($request);
        $photoPath = null;

        try {
            if ($request->hasFile('foto')) {
                $photoPath = $this->uploads->store($request->file('foto'), 'bendungan');
                $validated['foto_path'] = $photoPath;
            }

            Bendungan::create($validated);
        } catch (Throwable $exception) {
            $this->uploads->delete($photoPath);

            throw $exception;
        }

        return redirect()->route('bendungan.index')->with('success', 'Data Bendungan berhasil ditambahkan!');
    }

    public function show(int $id): View
    {
        $bendungan = Bendungan::with('kabupaten')->findOrFail($id);

        return view('bendungan.show', compact('bendungan'));
    }

    public function edit(int $id): View
    {
        $bendungan = Bendungan::with('kabupaten')->findOrFail($id);
        $kabupatens = Kabupaten::query()->orderBy('nama_kabupaten')->get();
        $kecamatanByKabupaten = $this->kecamatanByKabupaten();

        return view('bendungan.edit', compact('bendungan', 'kabupatens', 'kecamatanByKabupaten'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $bendungan = Bendungan::findOrFail($id);
        $validated = $this->validatedAttributes($request, $bendungan);
        $oldPhotoPath = $bendungan->foto_path;
        $newPhotoPath = null;
        $removePhoto = $request->boolean('hapus_foto');

        try {
            if ($request->hasFile('foto')) {
                $newPhotoPath = $this->uploads->store($request->file('foto'), 'bendungan');
                $validated['foto_path'] = $newPhotoPath;
            } elseif ($removePhoto) {
                $validated['foto_path'] = null;
            }

            $bendungan->update($validated);
        } catch (Throwable $exception) {
            $this->uploads->delete($newPhotoPath);

            throw $exception;
        }

        if ($newPhotoPath !== null || $removePhoto) {
            $this->uploads->delete($oldPhotoPath);
        }

        return redirect()->route('bendungan.index')->with('success', 'Data Bendungan berhasil diperbarui!');
    }

    public function destroy(int $id): RedirectResponse
    {
        $bendungan = Bendungan::findOrFail($id);
        $photoPath = $bendungan->foto_path;
        $bendungan->delete();
        $this->uploads->delete($photoPath);

        return redirect()->route('bendungan.index')->with('success', 'Data Bendungan berhasil dihapus!');
    }

    public function print(int $id): View
    {
        $bendungan = Bendungan::with('kabupaten')->findOrFail($id);

        return view('bendungan.print', compact('bendungan'));
    }

    public function export(int $id): View
    {
        return $this->print($id);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function kecamatanByKabupaten(): array
    {
        return Kecamatan::query()
            ->orderBy('kabupaten')
            ->orderBy('nama_kecamatan')
            ->get(['kabupaten', 'nama_kecamatan'])
            ->groupBy('kabupaten')
            ->map(fn ($kecamatanList) => $kecamatanList->pluck('nama_kecamatan')->all())
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request, ?Bendungan $bendungan = null): array
    {
        $selectedKabupatenId = $request->input('kabupaten_id');
        $selectedKabupatenName = Kabupaten::query()
            ->whereKey($selectedKabupatenId)
            ->value('nama_kabupaten');
        $selectedKecamatan = $request->input('kecamatan');
        $isUnchangedLegacyKecamatan = $bendungan !== null
            && (int) $selectedKabupatenId === (int) $bendungan->kabupaten_id
            && $selectedKecamatan === $bendungan->kecamatan;

        $kecamatanRule = $isUnchangedLegacyKecamatan
            ? Rule::in([$bendungan->kecamatan])
            : Rule::exists('kecamatans', 'nama_kecamatan')
                ->where(fn (Builder $query) => $query->where('kabupaten', $selectedKabupatenName));

        $validated = $request->validate([
            'nama_bendungan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg|mimetypes:image/jpeg|max:5120',
            'hapus_foto' => 'nullable|boolean',
            'kabupaten_id' => 'required|exists:kabupatens,id',
            'kecamatan' => ['required', 'string', 'max:255', $kecamatanRule],
            'desa' => 'nullable|string|max:255',
            'sungai' => 'nullable|string|max:255',
            'kapasitas_tampung' => 'nullable|numeric|min:0',
            'tinggi_bendungan' => 'nullable|numeric|min:0',
            'tahun_mulai_operasi' => 'nullable|integer|between:1800,2035',
            'luas_dta_km2' => 'nullable|numeric|min:0',
            'luas_genangan_ha' => 'nullable|numeric|min:0',
            'irigasi_ha' => 'nullable|numeric|min:0',
            'ternak_ekor' => 'nullable|integer|min:0',
            'air_baku_kk' => 'nullable|integer|min:0',
            'air_baku_debit_l_dtk' => 'nullable|numeric|min:0',
            'pltm_kw' => 'nullable|numeric|min:0',
            'tahun_rehab' => 'nullable|integer|between:1900,2035',
            'waktu_rehab_mulai' => 'nullable|date',
            'waktu_rehab_selesai' => 'nullable|date|after_or_equal:waktu_rehab_mulai',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'kondisi' => 'required|string|max:255',
            'status_fungsi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ], [
            'foto.image' => 'Foto harus berupa gambar JPG atau JPEG.',
            'foto.mimes' => 'Foto harus berformat JPG atau JPEG.',
            'foto.mimetypes' => 'Foto harus berformat JPG atau JPEG.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        unset($validated['foto'], $validated['hapus_foto']);

        return $validated;
    }
}
