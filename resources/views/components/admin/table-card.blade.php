<div {{ $attributes->merge(['class' => 'card border-0 shadow-sm rounded-3']) }}>
    @if (isset($header))
        <div class="card-body p-3 border-bottom">
            {{ $header }}
        </div>
    @endif
    <div class="card-body p-0">
        <div class="table-responsive">
            {{ $slot }}
        </div>
    </div>
</div>
