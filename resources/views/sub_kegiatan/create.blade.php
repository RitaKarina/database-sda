@extends('layouts.app')

@section('title', 'Tambah Paket Pekerjaan')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header title="Tambah Paket Pekerjaan" />

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan input:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <form action="{{ route('paket-pekerjaan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('sub_kegiatan.partials.form-fields')
        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-circle-check me-1"></i>Simpan</button>
        <a href="{{ route('paket-pekerjaan.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection