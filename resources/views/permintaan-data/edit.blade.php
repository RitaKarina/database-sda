@extends('layouts.app')

@section('title', 'Ubah Permintaan Data')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header title="Ubah Permintaan Data" />

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('permintaan-data.update', $permintaanData) }}" method="POST" enctype="multipart/form-data" id="permintaan-data-form">
                @csrf
                @method('PUT')
                @include('permintaan-data.partials.form-fields')

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-circle-check me-1" aria-hidden="true"></i>Simpan Perubahan
                    </button>
                    <a href="{{ route('permintaan-data.show', $permintaanData) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
