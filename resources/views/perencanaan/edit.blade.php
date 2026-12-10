@extends('layouts.app')

@section('title', 'Edit Perencanaan')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header :title="'Ubah Perencanaan: '.$perencanaan->usulan_kegiatan">
        <a href="{{ route('perencanaan.show', $perencanaan) }}" class="btn btn-outline-secondary">Batal</a>
    </x-admin.page-header>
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
    <form action="{{ route('perencanaan.update', $perencanaan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('perencanaan.partials.form-fields')
        <div class="d-flex justify-content-end gap-2 mb-5">
            <a href="{{ route('perencanaan.show', $perencanaan) }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i>Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
