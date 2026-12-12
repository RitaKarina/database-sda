@extends('layouts.app')

@section('title', 'Realisasi Fisik & Keuangan')

@section('content')
<div class="container-fluid py-4">
<x-admin.page-header
    title="Realisasi Fisik & Keuangan"
    description="Pantau paket pekerjaan dan catat realisasi fisik serta keuangan per tahun."
    :add-url="route('realisasi.create')"
    add-label="Tambah Data"
/>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@include('realisasi.partials.paket-pekerjaan')

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <form action="{{ route('realisasi.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="tahun-filter" class="form-label fw-semibold">Tahun</label>
                <input type="number" name="tahun" id="tahun-filter" class="form-control" value="{{ request('tahun') }}" placeholder="Semua tahun">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('realisasi.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<x-admin.table-card>
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center mb-0">
            <thead class="bg-light align-middle">
                <tr>
                    <th>No</th>
                    <th>Paket Pekerjaan</th>
                    <th>Anggaran</th>
                    <th>Realisasi Fisik</th>
                    <th>TW 1</th>
                    <th>TW 2</th>
                    <th>TW 3</th>
                    <th>TW 4</th>
                    <th>Total Realisasi</th>
                    <th>Realisasi Keuangan (%)</th>
                    <th>Sisa Anggaran</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($realisasiList as $index => $item)
                    <tr>
                        <td>{{ $realisasiList->firstItem() + $index }}</td>
                        <td>
                            @if ($item->subKegiatan)
                                <a href="{{ route('paket-pekerjaan.show', $item->subKegiatan) }}" class="text-primary text-decoration-none fw-semibold">
                                    {{ $item->subKegiatan->nama_sub_kegiatan }}
                                </a>
                                <div class="text-muted small">
                                    {{ $item->subKegiatan->kabupaten_label }} / {{ $item->subKegiatan->kecamatan_label }}
                                </div>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah((float) $item->anggaran_rp) }}</td>
                        <td>{{ $item->realisasi_fisik_persen !== null ? number_format($item->realisasi_fisik_persen, 2, '.', ',').'%' : '-' }}</td>
                        @foreach ([$item->tw_1_rp, $item->tw_2_rp, $item->tw_3_rp, $item->tw_4_rp] as $nilaiTriwulan)
                            <td>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah((float) $nilaiTriwulan) }}</td>
                        @endforeach
                        <td>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah((float) $item->total_realisasi_keuangan_rp) }}</td>
                        <td>{{ number_format($item->realisasi_keuangan_persen, 2, '.', ',') }}%</td>
                        <td>{{ $item->sisa_anggaran_rp !== null ? \App\Models\RealisasiFisikKeuangan::formatRupiah($item->sisa_anggaran_rp) : '' }}</td>
                        <td>{{ $item->tahun ?? '-' }}</td>
                        <td class="text-nowrap">
                            <x-admin.action-group
                                :view-url="route('realisasi.show', $item)"
                                :edit-url="route('realisasi.edit', $item)"
                                :print-url="route('realisasi.print', $item)"
                                :export-url="route('realisasi.export', $item)"
                                :delete-url="route('realisasi.destroy', $item)"
                                delete-confirm="Apakah Anda yakin ingin menghapus data ini?"
                            />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="13" class="text-center text-muted py-4">Belum ada data realisasi fisik & keuangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.table-card>
@if ($realisasiList->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $realisasiList->links() }}
    </div>
@endif
</div>
@endsection
