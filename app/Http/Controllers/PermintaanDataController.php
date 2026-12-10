<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePermintaanDataRequest;
use App\Http\Requests\UpdatePermintaanDataRequest;
use App\Http\Requests\UpdatePermintaanDataStatusRequest;
use App\Models\PermintaanData;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PermintaanDataController extends Controller
{
    public function index(Request $request): View
    {
        $query = PermintaanData::query()->latest();
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('pemohon_data', 'like', '%'.$search.'%')
                    ->orWhere('kebutuhan_data', 'like', '%'.$search.'%')
                    ->orWhere('permintaan_data', 'like', '%'.$search.'%')
                    ->orWhere('data_diberikan', 'like', '%'.$search.'%')
                    ->orWhere('pengelola_data', 'like', '%'.$search.'%');
            });
        }

        if (in_array($request->input('status'), PermintaanData::STATUSES, true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', (int) $request->input('tahun'));
        }

        $permintaanDatas = $query->paginate(15)->withQueryString();

        return view('permintaan-data.index', compact('permintaanDatas'));
    }

    public function create(): View
    {
        $users = User::query()->select('name')->distinct()->orderBy('name')->get();
        $permintaanData = null;

        return view('permintaan-data.create', compact('permintaanData', 'users'));
    }

    public function store(StorePermintaanDataRequest $request): RedirectResponse
    {
        $attributes = $request->validated();
        $attributes['kebutuhan_data'] = $attributes['permintaan_data'];
        $lampiran = $attributes['lampiran'] ?? null;
        unset($attributes['lampiran']);
        $lampiranData = $attributes['lampiran_data_diberikan'] ?? null;
        unset($attributes['lampiran_data_diberikan']);
        $lampiranPath = null;
        $lampiranDataPath = null;

        try {
            $permintaanData = DB::transaction(function () use ($attributes, $lampiran, $lampiranData, &$lampiranPath, &$lampiranDataPath): PermintaanData {
                if ($lampiran !== null) {
                    $lampiranPath = $lampiran->store('permintaan-data', 'local');

                    if (! is_string($lampiranPath) || $lampiranPath === '') {
                        throw new RuntimeException('Gagal menyimpan lampiran permintaan data.');
                    }

                    $attributes['lampiran_path'] = $lampiranPath;
                    $attributes['lampiran_nama_asli'] = $lampiran->getClientOriginalName();
                    $attributes['lampiran_ukuran'] = (int) $lampiran->getSize();
                }
                if ($lampiranData !== null) {
                    $lampiranDataPath = $lampiranData->store('permintaan-data/data-diberikan', 'local');
                    $attributes['lampiran_data_diberikan_path'] = $lampiranDataPath;
                    $attributes['lampiran_data_diberikan_nama_asli'] = $lampiranData->getClientOriginalName();
                    $attributes['lampiran_data_diberikan_ukuran'] = (int) $lampiranData->getSize();
                }

                return PermintaanData::query()->create($attributes);
            });
        } catch (Throwable $exception) {
            if ($lampiranPath !== null) {
                $this->deleteLocalFile($lampiranPath);
            }
            if ($lampiranDataPath !== null) {
                $this->deleteLocalFile($lampiranDataPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('permintaan-data.index')
            ->with('success', "Permintaan data #{$permintaanData->id} berhasil ditambahkan.");
    }

    public function show(PermintaanData $permintaanData): View
    {
        return view('permintaan-data.show', compact('permintaanData'));
    }

    public function edit(PermintaanData $permintaanData): View
    {
        $users = User::query()->select('name')->distinct()->orderBy('name')->get();

        return view('permintaan-data.edit', compact('permintaanData', 'users'));
    }

    public function update(UpdatePermintaanDataRequest $request, PermintaanData $permintaanData): RedirectResponse
    {
        $attributes = $request->validated();
        $attributes['kebutuhan_data'] = $attributes['permintaan_data'];
        $lampiran = $attributes['lampiran'] ?? null;
        unset($attributes['lampiran']);
        $lampiranData = $attributes['lampiran_data_diberikan'] ?? null;
        unset($attributes['lampiran_data_diberikan']);
        $oldLampiranPath = $permintaanData->lampiran_path;
        $oldLampiranDataPath = $permintaanData->lampiran_data_diberikan_path;
        $newLampiranPath = null;
        $newLampiranDataPath = null;

        try {
            if ($lampiran !== null) {
                $newLampiranPath = $lampiran->store('permintaan-data', 'local');

                if (! is_string($newLampiranPath) || $newLampiranPath === '') {
                    throw new RuntimeException('Gagal menyimpan lampiran permintaan data.');
                }

                $attributes['lampiran_path'] = $newLampiranPath;
                $attributes['lampiran_nama_asli'] = $lampiran->getClientOriginalName();
                $attributes['lampiran_ukuran'] = (int) $lampiran->getSize();
            }
            if ($lampiranData !== null) {
                $newLampiranDataPath = $lampiranData->store('permintaan-data/data-diberikan', 'local');
                $attributes['lampiran_data_diberikan_path'] = $newLampiranDataPath;
                $attributes['lampiran_data_diberikan_nama_asli'] = $lampiranData->getClientOriginalName();
                $attributes['lampiran_data_diberikan_ukuran'] = (int) $lampiranData->getSize();
            }

            $permintaanData->update($attributes);
        } catch (Throwable $exception) {
            if ($newLampiranPath !== null) {
                $this->deleteLocalFile($newLampiranPath);
            }
            if ($newLampiranDataPath !== null) {
                $this->deleteLocalFile($newLampiranDataPath);
            }

            throw $exception;
        }

        if ($newLampiranPath !== null && $oldLampiranPath !== null) {
            $this->deleteLocalFile($oldLampiranPath);
        }
        if ($newLampiranDataPath !== null && $oldLampiranDataPath !== null) {
            $this->deleteLocalFile($oldLampiranDataPath);
        }

        return redirect()
            ->route('permintaan-data.show', $permintaanData)
            ->with('success', 'Permintaan data berhasil diperbarui.');
    }

    public function updateStatus(
        UpdatePermintaanDataStatusRequest $request,
        PermintaanData $permintaanData,
    ): RedirectResponse {
        $permintaanData->update($request->safe()->only(['status']));

        return redirect()
            ->route('permintaan-data.show', $permintaanData)
            ->with('success', 'Status permintaan data berhasil diperbarui.');
    }

    public function download(PermintaanData $permintaanData, string $type = 'surat'): StreamedResponse
    {
        $fields = $type === 'data'
            ? ['path' => 'lampiran_data_diberikan_path', 'name' => 'lampiran_data_diberikan_nama_asli']
            : ['path' => 'lampiran_path', 'name' => 'lampiran_nama_asli'];
        $path = $permintaanData->{$fields['path']};
        $name = $permintaanData->{$fields['name']};

        abort_if(! is_string($path) || $path === '' || ! is_string($name), 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download(
            $path,
            $name,
        );
    }

    public function destroy(Request $request, PermintaanData $permintaanData): RedirectResponse
    {
        $id = $permintaanData->id;
        $filters = array_intersect_key($request->query(), array_flip(['search', 'status', 'page']));

        try {
            DB::transaction(function () use ($permintaanData): void {
                if ($permintaanData->lampiran_path !== null) {
                    $this->deleteLocalFile($permintaanData->lampiran_path);
                }
                if ($permintaanData->lampiran_data_diberikan_path !== null) {
                    $this->deleteLocalFile($permintaanData->lampiran_data_diberikan_path);
                }

                $permintaanData->delete();
            });
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->back()->with('error', 'Permintaan data gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('permintaan-data.index', $filters)
            ->with('success', "Permintaan data #{$id} berhasil dihapus.");
    }

    public function export(Request $request): StreamedResponse
    {
        $query = PermintaanData::query()->latest();

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', (int) $request->input('tahun'));
        }

        $spreadsheet = new Spreadsheet;
        $worksheet = $spreadsheet->getActiveSheet();
        $worksheet->setTitle('Permintaan Data');
        $worksheet->fromArray([
            ['No', 'Tanggal', 'Pemohon', 'Permintaan Data', 'Pengelola Data', 'Status', 'Lampiran Surat', 'Data Diberikan', 'Keterangan'],
        ]);

        foreach ($query->get() as $index => $permintaanData) {
            $worksheet->fromArray([[
                $index + 1,
                $permintaanData->tanggal?->format('Y-m-d'),
                $permintaanData->pemohon_data,
                $permintaanData->permintaan_data ?: $permintaanData->kebutuhan_data,
                $permintaanData->pengelola_data,
                $permintaanData->status,
                $permintaanData->lampiran_nama_asli ?: '-',
                $permintaanData->lampiran_data_diberikan_nama_asli ?: '-',
                $permintaanData->keterangan,
            ]], null, 'A'.($index + 2));
        }

        foreach (range('A', 'I') as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }

        $tahun = $request->filled('tahun') ? (string) $request->integer('tahun') : 'semua-tahun';

        return response()->streamDownload(
            static function () use ($spreadsheet): void {
                (new Xlsx($spreadsheet))->save('php://output');
            },
            "rekap-permintaan-data-{$tahun}.xlsx",
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        );
    }

    private function deleteLocalFile(string $path): void
    {
        $disk = Storage::disk('local');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException("Gagal menghapus lampiran {$path} dari penyimpanan.");
        }
    }
}
