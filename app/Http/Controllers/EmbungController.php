<?php

namespace App\Http\Controllers;

use App\Models\DaerahIrigasi;
use App\Models\Embung;
use App\Services\PublicUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class EmbungController extends Controller
{
    public function __construct(private PublicUploadService $uploads) {}

    public function index(Request $request): View
    {
        $query = Embung::query()->with('daerahIrigasi');

        if ($request->filled('search')) {
            $query->where('nama_embung', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('kabupaten_id')) {
            $query->where('kabupaten', 'like', '%'.$request->kabupaten_id.'%');
        }

        if (in_array($request->input('status_fungsi'), ['Aktif', 'Tidak Aktif'], true)) {
            $query->where('status_fungsi', $request->input('status_fungsi'));
        }

        if (in_array($request->input('status_fungsi'), ['Aktif', 'Tidak Aktif'], true)) {
            $query->where('status_fungsi', $request->input('status_fungsi'));
        }

        $embungs = $query->latest()->paginate(10);
        $kabupatens = array_keys($this->wilayahNtb());

        return view('embung.index', compact('embungs', 'kabupatens'));
    }

    public function printAll(Request $request): View
    {
        $query = Embung::query()->with('daerahIrigasi');

        if ($request->filled('search')) {
            $query->where('nama_embung', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('kabupaten_id')) {
            $query->where('kabupaten', 'like', '%'.$request->kabupaten_id.'%');
        }

        $embungs = $query->latest()->get();

        return view('embung.print-list', [
            'embungs' => $embungs,
            'filters' => $request->only(['search', 'kabupaten_id']),
        ]);
    }

    public function print(int $id): View
    {
        $embung = Embung::query()
            ->with('daerahIrigasi')
            ->findOrFail($id);

        return view('embung.print-detail', compact('embung'));
    }

    public function create(): View
    {
        $wilayahNtb = $this->wilayahNtb();
        $daerahIrigasis = DaerahIrigasi::query()->orderBy('nama_di')->get(['id', 'nama_di']);
        $embung = null;

        return view('embung.create', compact('embung', 'daerahIrigasis', 'wilayahNtb'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedAttributes($request);
        $photoPath = null;

        try {
            if ($request->hasFile('foto')) {
                $photoPath = $this->uploads->store($request->file('foto'), 'embung');
                $validated['foto_path'] = $photoPath;
            }

            $embung = Embung::create($validated);
        } catch (Throwable $exception) {
            $this->uploads->delete($photoPath);

            throw $exception;
        }

        return redirect()->route('embung.show', $embung)
            ->with('success', 'Data Embung berhasil disimpan!');
    }

    public function show(Embung $embung): View
    {
        $embung->load('daerahIrigasi');

        return view('embung.show', compact('embung'));
    }

    public function edit(Embung $embung): View
    {
        $wilayahNtb = $this->wilayahNtb();
        $daerahIrigasis = DaerahIrigasi::query()->orderBy('nama_di')->get(['id', 'nama_di']);

        return view('embung.edit', compact('embung', 'daerahIrigasis', 'wilayahNtb'));
    }

    public function update(Request $request, Embung $embung): RedirectResponse
    {
        $validated = $this->validatedAttributes($request);
        $oldPhotoPath = $embung->foto_path;
        $newPhotoPath = null;
        $removePhoto = $request->boolean('hapus_foto');

        try {
            if ($request->hasFile('foto')) {
                $newPhotoPath = $this->uploads->store($request->file('foto'), 'embung');
                $validated['foto_path'] = $newPhotoPath;
            } elseif ($removePhoto) {
                $validated['foto_path'] = null;
            }

            $embung->update($validated);
        } catch (Throwable $exception) {
            $this->uploads->delete($newPhotoPath);

            throw $exception;
        }

        if ($newPhotoPath !== null || $removePhoto) {
            $this->uploads->delete($oldPhotoPath);
        }

        return redirect()->route('embung.show', $embung)
            ->with('success', 'Data Embung berhasil diperbarui!');
    }

    public function destroy(Embung $embung): RedirectResponse
    {
        $photoPath = $embung->foto_path;
        $embung->delete();
        $this->uploads->delete($photoPath);

        return redirect()->route('embung.index')
            ->with('success', 'Data Embung berhasil dihapus!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request): array
    {
        $validated = $request->validate([
            'nama_embung' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg|mimetypes:image/jpeg|max:5120',
            'hapus_foto' => 'nullable|boolean',
            'daerah_irigasi_id' => 'nullable|exists:daerah_irigasis,id',
            'kabupaten' => 'nullable|array',
            'kabupaten.*' => 'string|max:255',
            'kecamatan' => 'nullable|array',
            'kecamatan.*' => 'string|max:255',
            'desa' => 'nullable|string|max:255',
            'volume_tampungan' => 'nullable|numeric|min:0',
            'luas_layanan' => 'nullable|numeric|min:0',
            'panjang_saluran_m' => 'nullable|numeric|min:0',
            'tipe_konstruksi' => 'nullable|string|max:255',
            'tahun_perencanaan' => 'nullable|integer|between:2019,2035',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'sumber_air' => 'nullable|string|max:255',
            'tahun_pembangunan' => 'nullable|integer|min:0',
            'tahun_op_terakhir' => 'nullable|integer|min:0',
            'kondisi' => 'nullable|string|max:255',
            'status_fungsi' => 'nullable|string|in:Aktif,Tidak Aktif',
            'keterangan' => 'nullable|string',
        ], [
            'foto.image' => 'Foto harus berupa gambar JPG atau JPEG.',
            'foto.mimes' => 'Foto harus berformat JPG atau JPEG.',
            'foto.mimetypes' => 'Foto harus berformat JPG atau JPEG.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        unset($validated['foto'], $validated['hapus_foto']);

        if (
            ($validated['tahun_pembangunan'] ?? null) !== null
            && ($validated['tahun_op_terakhir'] ?? null) !== null
            && (int) $validated['tahun_op_terakhir'] < (int) $validated['tahun_pembangunan']
        ) {
            throw ValidationException::withMessages([
                'tahun_op_terakhir' => 'Tahun OP Terakhir tidak boleh lebih kecil dari Tahun Pembangunan.',
            ]);
        }

        $validated['kabupaten'] = $this->joinLocationValues($validated['kabupaten'] ?? []);
        $validated['kecamatan'] = $this->joinLocationValues($validated['kecamatan'] ?? []);

        return $validated;
    }

    /**
     * @param  array<int, string>  $values
     */
    private function joinLocationValues(array $values): ?string
    {
        return $values === [] ? null : implode(', ', $values);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function wilayahNtb(): array
    {
        return [
            'Lombok Timur' => ['Aikmel', 'Jerowaru', 'Keruak', 'Labuhan Haji', 'Masbagik', 'Montong Gading', 'Pringgabayang', 'Pringgasela', 'Sakra', 'Sakra Barat', 'Sakra Timur', 'Sambelia', 'Selong', 'Sembalun', 'Sikur', 'Suralaga', 'Terara', 'Wanasaba'],
            'Lombok Barat' => ['Batu Layar', 'Gerung', 'Gunungsari', 'Kediri', 'Kuripan', 'Labuapi', 'Lembar', 'Lingsar', 'Narmada', 'Sekotong'],
            'Lombok Tengah' => ['Batukliwon', 'Janapria', 'Jonggat', 'Kopang', 'Praya', 'Praya Barat', 'Praya Barat Daya', 'Praya Timur', 'Pringgarata', 'Pujut'],
            'Lombok Utara' => ['Bayan', 'Gangga', 'Kayangan', 'Pemenang', 'Tanjung'],
            'Kota Mataram' => ['Ampenan', 'Cakranegara', 'Mataram', 'Sandubaya', 'Sekarbela', 'Selaparang'],
            'Bima' => ['Ambalawi', 'Belo', 'Bolo', 'Donggo', 'Langgudu', 'Lambitu', 'Lambu', 'Mada Pangga', 'Monta', 'Palibelo', 'Parado', 'Sape', 'Soromandi', 'Tambora', 'Wawo', 'Woha'],
            'Kota Bima' => ['Asakota', 'Mpunda', 'Raba', 'Rasanae Barat', 'Rasanae Timur'],
            'Dompu' => ['Dompu', 'Huu', 'Kempo', 'Kilo', 'Manga Fara', 'Pajo', 'Pekat', 'Woja'],
            'Sumbawa' => ['Alang', 'Badang', 'Batu Lanteh', 'Empang', 'Lape', 'Lopok', 'Lunyuk', 'Moyo Hilir', 'Moyo Utara', 'Moyo Hulu', 'Plampang', 'Rhee', 'Ropang', 'Samber', 'Sekongkang', 'Sumbawa', 'Tarano', 'Utan'],
            'Sumbawa Barat' => ['Brang Rea', 'Brang Ene', 'Jilung', 'Maluk', 'Poto Tano', 'Seteluk', 'Sekongkang', 'Taliwang'],
        ];
    }
}
