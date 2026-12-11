@extends('layouts.app')

@section('title', 'Edit Paket Pekerjaan')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header :title="'Ubah Paket Pekerjaan: '.$subKegiatan->nama_sub_kegiatan" />

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan input:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <form action="{{ route('paket-pekerjaan.update', $subKegiatan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('sub_kegiatan.partials.form-fields')
        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-circle-check me-1"></i>Simpan Perubahan</button>
        <a href="{{ route('paket-pekerjaan.show', $subKegiatan) }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
