<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengaduanBencanaRequest;
use App\Http\Requests\UpdatePengaduanBencanaStatusRequest;
use App\Models\Kecamatan;
use App\Models\PengaduanBencana;
use App\Models\PengaduanBencanaTanggapan;
use App\Models\PengamatPengairan;
use App\Services\PublicUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class PengaduanBencanaController extends Controller
{
    public function __construct(private PublicUploadService $uploads) {}

    public function create(): View
    {
        $kecamatanByKabupaten = $this->kecamatanByKabupaten();
        $kabupatens = array_keys($kecamatanByKabupaten);

        return view('pengaduan-bencana.create', compact('kabupatens', 'kecamatanByKabupaten'));
    }

    public function store(StorePengaduanBencanaRequest $request): RedirectResponse
    {
        $attributes = $request->validated();
        unset($attributes['foto'], $attributes['website']);

        $pengamat = PengamatPengairan::query()
            ->where('aktif', true)
            ->whereHas('kecamatans', function (Builder $query) use ($attributes): void {
                $query->where('kecamatan', $attributes['kecamatan'])
                    ->where('kabupaten', $attributes['kabupaten']);
            })
            ->orderBy('nama_pengamat')
            ->first();

        $storedPaths = [];

        try {
            $pengaduanBencana = DB::transaction(function () use ($attributes, $pengamat, $request, &$storedPaths): PengaduanBencana {
                $pengaduanBencana = PengaduanBencana::query()->create([
                    ...$attributes,
                    'status' => 'diterima',
                    'waktu_pengaduan' => now(),
                    'pengamat_pengairan_id' => $pengamat?->id,
                    'nama_pengamat' => $pengamat?->nama_pengamat,
                    'no_hp_pengamat' => $pengamat?->no_hp,
                ]);

                foreach ($request->file('foto', []) as $foto) {
                    $path = $this->uploads->store($foto, 'pengaduan-bencana');
                    $storedPaths[] = $path;

                    $pengaduanBencana->fotos()->create([
                        'path' => $path,
                        'nama_asli' => $foto->getClientOriginalName(),
                        'ukuran' => (int) $foto->getSize(),
                    ]);
                }

                return $pengaduanBencana;
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                $this->uploads->delete($path);
            }

            throw $exception;
        }

        return redirect()
            ->route('pengaduan-bencana.create')
            ->with('success', 'Pengaduan berhasil dikirim.')
            ->with('print_url', URL::temporarySignedRoute(
                'public.pengaduan-bencana.print',
                now()->addHour(),
                ['ticket' => $pengaduanBencana->kode_tiket],
            ))
            ->with('ticket', $pengaduanBencana->kode_tiket);
    }

    public function index(Request $request): View
    {
        $query = PengaduanBencana::query()->with('tanggapans')->latest();
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('nama_pelapor', 'like', '%'.$search.'%')
                    ->orWhere('kontak_pelapor', 'like', '%'.$search.'%');
            });
        }

        if (in_array($request->input('status'), PengaduanBencana::STATUSES, true)) {
            $query->where('status', $request->input('status'));
        }

        $pengaduanBencanas = $query->paginate(15)->withQueryString();

        return view('pengaduan-bencana.index', compact('pengaduanBencanas'));
    }

    public function show(PengaduanBencana $pengaduanBencana): View
    {
        $pengaduanBencana->load(['fotos', 'tanggapans.user']);
        $statuses = PengaduanBencana::STATUSES;

        return view('pengaduan-bencana.show', compact('pengaduanBencana', 'statuses'));
    }

    public function print(PengaduanBencana $pengaduanBencana): View
    {
        $pengaduanBencana->load(['fotos', 'pengamatPengairan', 'tanggapans']);

        return view('pengaduan-bencana.print', compact('pengaduanBencana'));
    }

    public function printPublic(Request $request): View
    {
        $ticketCode = strtoupper(trim((string) ($request->query('ticket') ?: $request->session()->get('ticket', ''))));
        abort_if($ticketCode === '', 404);

        $pengaduanBencana = PengaduanBencana::query()
            ->where('kode_tiket', $ticketCode)
            ->firstOrFail();
        $pengaduanBencana->load(['fotos', 'pengamatPengairan', 'tanggapans']);

        return view('pengaduan-bencana.print', compact('pengaduanBencana'));
    }

    public function destroy(Request $request, PengaduanBencana $pengaduanBencana): RedirectResponse
    {
        $id = $pengaduanBencana->id;
        $filters = array_intersect_key($request->query(), array_flip(['search', 'status', 'page']));

        try {
            DB::transaction(function () use ($pengaduanBencana): void {
                $pengaduanBencana->load('fotos');

                foreach ($pengaduanBencana->fotos as $foto) {
                    $this->uploads->delete($foto->path);
                }

                $pengaduanBencana->fotos()->delete();
                $pengaduanBencana->delete();
            });
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->back()->with('error', 'Pengaduan gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('admin.pengaduan-bencana.index', $filters)
            ->with('success', "Pengaduan #{$id} berhasil dihapus.");
    }

    public function updateStatus(
        UpdatePengaduanBencanaStatusRequest $request,
        PengaduanBencana $pengaduanBencana,
    ): RedirectResponse {
        $pengaduanBencana->update($request->validated());

        return redirect()
            ->route('admin.pengaduan-bencana.show', $pengaduanBencana)
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    public function addTanggapan(Request $request, PengaduanBencana $pengaduanBencana): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(PengaduanBencana::STATUSES)],
            'keterangan' => ['required', 'string', 'max:10000'],
            'penjelasan_progres' => ['nullable', 'string', 'max:10000'],
            'progres_persen' => ['nullable', 'integer', 'between:0,100'],
            'tindak_lanjut' => ['nullable', 'string', 'max:10000'],
            'konfirmasi_undur_progress' => ['nullable', 'boolean'],
        ], [
            'keterangan.required' => 'Keterangan tanggapan wajib diisi.',
        ]);

        $previousProgress = (int) ($pengaduanBencana->tanggapans()->latest('created_at')->value('progres_persen') ?? 0);
        $progress = $validated['status'] === 'selesai'
            ? 100
            : (int) ($validated['progres_persen'] ?? $previousProgress);

        if ($progress < $previousProgress && ! $request->boolean('konfirmasi_undur_progress')) {
            throw ValidationException::withMessages([
                'konfirmasi_undur_progress' => 'Penurunan progres memerlukan konfirmasi.',
            ]);
        }

        PengaduanBencanaTanggapan::query()->create([
            ...$validated,
            'progres_persen' => $progress,
            'pengaduan_bencana_id' => $pengaduanBencana->id,
            'user_id' => $request->user()?->id,
        ]);
        $pengaduanBencana->update(['status' => $validated['status']]);

        return redirect()
            ->route('admin.pengaduan-bencana.show', $pengaduanBencana)
            ->with('success', 'Tanggapan berhasil ditambahkan.');
    }

    /**
     * @return array<string, list<string>>
     */
    private function kecamatanByKabupaten(): array
    {
        return Kecamatan::query()
            ->orderBy('nama_kecamatan')
            ->get(['kabupaten', 'nama_kecamatan'])
            ->groupBy('kabupaten')
            ->map(static fn ($kecamatan): array => $kecamatan->pluck('nama_kecamatan')->all())
            ->all();
    }
}
