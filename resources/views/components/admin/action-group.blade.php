@props([
    'viewUrl' => null,
    'editUrl' => null,
    'printUrl' => null,
    'exportUrl' => null,
    'deleteUrl' => null,
    'deleteConfirm' => 'Apakah Anda yakin ingin menghapus data ini?',
])

<div class="btn-group btn-group-sm" role="group" aria-label="Aksi">
    @if ($viewUrl)
        <a href="{{ $viewUrl }}" class="btn btn-outline-info" title="Lihat" aria-label="Lihat">
            <i class="fas fa-eye" aria-hidden="true"></i>
        </a>
    @endif
    @if ($editUrl)
        <a href="{{ $editUrl }}" class="btn btn-outline-secondary" title="Ubah" aria-label="Ubah">
            <i class="fas fa-pen" aria-hidden="true"></i>
        </a>
    @endif
    @if ($printUrl)
        <a href="{{ $printUrl }}" target="_blank" rel="noopener" class="btn btn-outline-dark" title="Cetak" aria-label="Cetak">
            <i class="fas fa-print" aria-hidden="true"></i>
        </a>
    @endif
    @if ($exportUrl)
        <a href="{{ $exportUrl }}" class="btn btn-outline-success" title="Ekspor Excel" aria-label="Ekspor Excel">
            <i class="fas fa-file-excel" aria-hidden="true"></i>
        </a>
    @endif
    @if ($deleteUrl)
        <form action="{{ $deleteUrl }}" method="POST" class="d-inline" onsubmit="return confirm(@js($deleteConfirm))">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger rounded-0 rounded-end" title="Hapus" aria-label="Hapus">
                <i class="fas fa-trash" aria-hidden="true"></i>
            </button>
        </form>
    @endif
</div>
