<div {{ $attributes->merge(['class' => 'card border shadow-sm rounded-3 admin-table-card']) }}>
    @if (isset($header))
        <div class="card-body p-3 border-bottom">
            {{ $header }}
        </div>
    @endif
    <div class="card-body p-0">
        <p class="table-scroll-hint d-md-none mb-0 px-3 pt-2">Geser tabel untuk melihat kolom lainnya.</p>
        <div class="table-responsive">
            {{ $slot }}
        </div>
    </div>
</div>
