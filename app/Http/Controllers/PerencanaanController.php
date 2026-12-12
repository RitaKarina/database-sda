<?php

namespace App\Http\Controllers;

use App\Models\Perencanaan;
use App\Services\PublicUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PerencanaanController extends Controller
{
    private const DOCUMENT_FIELDS = [
        'dokumen_ded' => ['path' => 'dokumen_ded_path', 'name' => 'dokumen_ded_nama'],
        'dokumen_rc' => ['path' => 'dokumen_rc_path', 'name' => 'dokumen_rc_nama'],
    ];

    public function __construct(private PublicUploadService $uploads) {}

    public function index(Request $request): View
    {
        $query = Perencanaan::query();

        if ($request->filled('search')) {
            $query->where(function ($searchQuery) use ($request): void {
                $searchQuery->where('usulan_kegiatan', 'like', '%'.$request->search.'%')
                    ->orWhere('sumber_dana', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_perencanaan', $request->tahun);
        }

        if ($request->filled('sumber_dana')) {
            $query->where('sumber_dana', $request->sumber_dana);
        }

        $perencanaans = $query->latest()->paginate(10)->withQueryString();

        return view('perencanaan.index', compact('perencanaans'));
    }

    public function create(): View
    {
        $perencanaan = null;

        return view('perencanaan.create', compact('perencanaan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedAttributes($request);
        $documentPaths = [];

        try {
            foreach (self::DOCUMENT_FIELDS as $input => $fields) {
                if ($request->hasFile($input)) {
                    $document = $request->file($input);
                    $path = $this->uploads->store($document, 'perencanaan/dokumen');
                    $documentPaths[] = $path;
                    $validated[$fields['path']] = $path;
                    $validated[$fields['name']] = $document->getClientOriginalName();
                }
            }

            $perencanaan = Perencanaan::create($validated);
        } catch (Throwable $exception) {
            foreach ($documentPaths as $path) {
                $this->uploads->delete($path);
            }

            throw $exception;
        }

        return redirect()->route('perencanaan.show', $perencanaan)
            ->with('success', 'Data Perencanaan berhasil ditambahkan!');
    }

    public function show(Perencanaan $perencanaan): View
    {
        return view('perencanaan.show', compact('perencanaan'));
    }

    public function download(Request $request, Perencanaan $perencanaan, string $type): StreamedResponse
    {
        $fields = match ($type) {
            'ded' => self::DOCUMENT_FIELDS['dokumen_ded'],
            'rc' => self::DOCUMENT_FIELDS['dokumen_rc'],
            default => abort(404),
        };
        $path = $perencanaan->{$fields['path']};

        abort_if(! is_string($path) || $path === '', 404);
        abort_unless(Storage::disk('public')->exists($path), 404);

        $name = $perencanaan->{$fields['name']} ?: basename($path);

        if ($request->boolean('inline')) {
            return Storage::disk('public')->response($path, $name, [
                'Content-Disposition' => 'inline; filename="'.addcslashes($name, '"\\').'"',
            ]);
        }

        return Storage::disk('public')->download($path, $name);
    }

    public function edit(Perencanaan $perencanaan): View
    {
        return view('perencanaan.edit', compact('perencanaan'));
    }

    public function update(Request $request, Perencanaan $perencanaan): RedirectResponse
    {
        $validated = $this->validatedAttributes($request);
        $newDocumentPaths = [];
        $oldDocumentPathsToDelete = [];

        try {
            foreach (self::DOCUMENT_FIELDS as $input => $fields) {
                if ($request->hasFile($input)) {
                    $document = $request->file($input);
                    $path = $this->uploads->store($document, 'perencanaan/dokumen');
                    $newDocumentPaths[] = $path;
                    $validated[$fields['path']] = $path;
                    $validated[$fields['name']] = $document->getClientOriginalName();

                    $oldPath = $perencanaan->{$fields['path']};
                    if (is_string($oldPath) && $oldPath !== '') {
                        $oldDocumentPathsToDelete[] = $oldPath;
                    }
                }
            }

            $perencanaan->update($validated);
        } catch (Throwable $exception) {
            foreach ($newDocumentPaths as $path) {
                $this->uploads->delete($path);
            }

            throw $exception;
        }

        foreach (array_unique($oldDocumentPathsToDelete) as $path) {
            $this->uploads->delete($path);
        }

        return redirect()->route('perencanaan.show', $perencanaan)
            ->with('success', 'Data Perencanaan berhasil diperbarui!');
    }

    public function destroy(Perencanaan $perencanaan): RedirectResponse
    {
        $documentPaths = array_filter(array_map(
            fn (array $fields): ?string => $perencanaan->{$fields['path']},
            array_values(self::DOCUMENT_FIELDS),
        ));
        $perencanaan->delete();
        foreach ($documentPaths as $path) {
            $this->uploads->delete($path);
        }

        return redirect()->route('perencanaan.index')
            ->with('success', 'Data Perencanaan berhasil dihapus!');
    }

    public function print(Perencanaan $perencanaan): View
    {
        return view('perencanaan.print', compact('perencanaan'));
    }

    public function export(Perencanaan $perencanaan): View
    {
        return $this->print($perencanaan);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request): array
    {
        $validated = $request->validate([
            'usulan_kegiatan' => 'required|string|max:255',
            'sumber_dana' => ['nullable', 'string', Rule::in(Perencanaan::SUMBER_DANA_OPTIONS)],
            'tahun_perencanaan' => 'required|integer|between:1900,2100',
            'status_ded' => 'required|string|max:255',
            'status_rc' => 'required|string|max:255',
            'dokumen_ded' => 'nullable|file|mimes:pdf|mimetypes:application/pdf|max:51200',
            'dokumen_rc' => 'nullable|file|mimes:pdf|mimetypes:application/pdf|max:51200',
        ], [
            'dokumen_ded.mimes' => 'Dokumen DED harus berformat PDF.',
            'dokumen_ded.mimetypes' => 'Dokumen DED harus berformat PDF.',
            'dokumen_ded.max' => 'Ukuran Dokumen DED maksimal 50 MB.',
            'dokumen_rc.mimes' => 'Dokumen RC harus berformat PDF.',
            'dokumen_rc.mimetypes' => 'Dokumen RC harus berformat PDF.',
            'dokumen_rc.max' => 'Ukuran Dokumen RC maksimal 50 MB.',
        ]);

        unset(
            $validated['dokumen_ded'],
            $validated['dokumen_rc'],
        );

        return $validated;
    }
}
