@props([
    'viewUrl' => null,
    'editUrl' => null,
    'printUrl' => null,
    'deleteUrl' => null,
    'deleteConfirm' => 'Yakin ingin menghapus data ini?',
])

<div class="btn-group btn-group-sm" role="group" aria-label="Aksi">
    @if ($viewUrl)
        <a href="{{ $viewUrl }}" class="btn btn-outline-info" title="Lihat" aria-label="Lihat">
            <i class="bi bi-eye" aria-hidden="true"></i>
        </a>
    @endif
    @if ($editUrl)
        <a href="{{ $editUrl }}" class="btn btn-outline-secondary" title="Ubah" aria-label="Ubah">
            <i class="bi bi-pencil" aria-hidden="true"></i>
        </a>
    @endif
    @if ($printUrl)
        <a href="{{ $printUrl }}" target="_blank" rel="noopener" class="btn btn-outline-dark" title="Cetak" aria-label="Cetak">
            <i class="bi bi-printer" aria-hidden="true"></i>
        </a>
    @endif
    @if ($deleteUrl)
        <form action="{{ $deleteUrl }}" method="POST" class="d-inline" onsubmit="return confirm(@js($deleteConfirm))">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger rounded-0 rounded-end" title="Hapus" aria-label="Hapus">
                <i class="bi bi-trash" aria-hidden="true"></i>
            </button>
        </form>
    @endif
</div>
