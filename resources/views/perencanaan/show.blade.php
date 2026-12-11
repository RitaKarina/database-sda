@extends('layouts.app')

@section('title', 'Detail Perencanaan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="admin-page-title mb-0">{{ $perencanaan->usulan_kegiatan }}</h1>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('perencanaan.edit', $perencanaan) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('perencanaan.print', $perencanaan) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm"><i class="fas fa-print me-1"></i>Cetak</a>
        <a href="{{ route('perencanaan.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-borderless">
            <tr><th style="width: 30%">Usulan Kegiatan</th><td>{{ $perencanaan->usulan_kegiatan }}</td></tr>
            <tr><th>Sumber Dana</th><td>{{ $perencanaan->sumber_dana ?: '-' }}</td></tr>
            <tr><th>Tahun</th><td>{{ $perencanaan->tahun_perencanaan }}</td></tr>
            <tr><th>Status DED</th><td>{{ $perencanaan->status_ded }}</td></tr>
            <tr><th>Status RC</th><td>{{ $perencanaan->status_rc }}</td></tr>
            @foreach ([
                'pdf' => ['path' => 'dokumen_pdf_path', 'name' => 'dokumen_pdf_nama_asli', 'label' => 'Dokumen PDF'],
                'ded' => ['path' => 'dokumen_ded_path', 'name' => 'dokumen_ded_nama', 'label' => 'Dokumen DED'],
                'rc' => ['path' => 'dokumen_rc_path', 'name' => 'dokumen_rc_nama', 'label' => 'Dokumen RC'],
            ] as $type => $document)
                <tr>
                    <th>{{ $document['label'] }}</th>
                    <td>
                        @if ($perencanaan->{$document['path']} && Storage::disk('public')->exists($perencanaan->{$document['path']}))
                            <span class="me-2">{{ $perencanaan->{$document['name']} ?: basename($perencanaan->{$document['path']}) }}</span>
                            @if ($type === 'pdf')
                                <a href="{{ route('perencanaan.download', ['perencanaan' => $perencanaan, 'type' => $type, 'inline' => true]) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Lihat PDF</a>
                            @endif
                            <a href="{{ route('perencanaan.download', ['perencanaan' => $perencanaan, 'type' => $type]) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-download me-1" aria-hidden="true"></i>{{ $type === 'pdf' ? 'Unduh PDF' : 'Unduh' }}
                            </a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
        </div>
    </div>
</div>
@endsection
