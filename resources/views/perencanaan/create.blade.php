@extends('layouts.app')

@section('title', 'Tambah Perencanaan')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header title="Tambah Usulan & Perencanaan" />
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan input:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <form action="{{ route('perencanaan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('perencanaan.partials.form-fields')
        <div class="d-flex justify-content-end gap-2 mb-5">
            <a href="{{ route('perencanaan.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i>Simpan</button>
        </div>
    </form>
</div>
@endsection
