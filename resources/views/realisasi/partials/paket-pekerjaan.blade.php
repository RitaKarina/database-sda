<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <h6 class="m-0 fw-bold text-primary"><i class="fas fa-briefcase me-2"></i>Paket Pekerjaan per Tahun</h6>
        @if ($paketPekerjaanByYear->isNotEmpty())
            <div>
                <label class="form-label fw-semibold mb-1" for="package-year-search">Cari nama paket</label>
            <div class="input-group" style="max-width: 260px">
                <span class="input-group-text"><i class="fas fa-search" aria-hidden="true"></i></span>
                <input type="search" id="package-year-search" class="form-control" placeholder="Cari nama paket..." aria-label="Cari nama Paket Pekerjaan">
            </div>
            </div>
        @endif
    </div>
    <div class="card-body">
        @forelse ($paketPekerjaanByYear as $tahun => $paketPekerjaanTahun)
            @if ($loop->first)<div class="accordion" id="package-year-accordion">@endif
            @php $tahunAccordionId = 'realisasi-package-year-'.$tahun; @endphp
            <div class="accordion-item" data-package-year-item>
                <h2 class="accordion-header" id="{{ $tahunAccordionId }}-heading">
                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $tahunAccordionId }}-content">
                        <span class="d-flex flex-column flex-md-row align-items-md-center gap-2">
                            <span class="fw-bold">{{ $tahun }} • {{ $paketPekerjaanTahun->count() }} paket</span>
                            <span class="text-muted ms-md-auto">Total pagu: Rp {{ number_format((float) $paketPekerjaanTahun->sum('pagu_anggaran'), 0, ',', '.') }}</span>
                        </span>
                    </button>
                </h2>
                <div id="{{ $tahunAccordionId }}-content" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}">
                    <div class="accordion-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle text-nowrap mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th><th>Nama Paket Pekerjaan</th><th>Kabupaten</th><th>Pagu (Rp)</th>
                                        <th>Status Realisasi</th><th>Realisasi Keuangan</th><th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($paketPekerjaanTahun as $paketPekerjaan)
                                        @php
                                            $realisasiPaket = $paketPekerjaan->realisasis
                                                ->first(fn ($item) => (int) $item->tahun === (int) $tahun);
                                        @endphp
                                        <tr data-package-row>
                                            <td>{{ $loop->iteration }}</td>
                                            <td data-package-name>
                                                <a href="{{ route('paket-pekerjaan.show', $paketPekerjaan) }}" class="text-primary text-decoration-none fw-semibold">{{ $paketPekerjaan->nama_sub_kegiatan }}</a>
                                            </td>
                                            <td>{{ $paketPekerjaan->kabupaten_label }}</td>
                                            <td>Rp {{ number_format((float) $paketPekerjaan->pagu_anggaran, 0, ',', '.') }}</td>
                                            <td>
                                                @if ($realisasiPaket)
                                                    <span class="badge text-bg-success">Ada</span>
                                                @else
                                                    <span class="badge text-bg-secondary">Belum ada</span>
                                                @endif
                                            </td>
                                            <td>{{ $realisasiPaket ? number_format($realisasiPaket->realisasi_keuangan_persen, 2, ',', '.').'%' : '-' }}</td>
                                            <td>
                                                @if ($realisasiPaket)
                                                    <a href="{{ route('realisasi.edit', $realisasiPaket) }}" class="btn btn-sm btn-outline-primary">Lihat/Edit Realisasi</a>
                                                @else
                                                    <a href="{{ route('realisasi.create', ['sub_kegiatan_id' => $paketPekerjaan->id, 'anggaran_rp' => $paketPekerjaan->pagu_anggaran, 'tahun' => $tahun]) }}" class="btn btn-sm btn-primary">Input Realisasi</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @if ($loop->last)</div>@endif
        @empty
            <p class="text-center text-muted py-4 mb-0">Belum ada data paket pekerjaan.</p>
        @endforelse
        <p id="package-year-no-results" class="text-center text-muted py-4 mb-0 d-none">Tidak ada paket yang cocok dengan pencarian.</p>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('package-year-search');
    const accordion = document.getElementById('package-year-accordion');
    const noResults = document.getElementById('package-year-no-results');
    if (!input || !accordion || !noResults) return;
    input.addEventListener('input', function () {
        const query = input.value.trim().toLocaleLowerCase();
        let visible = 0;
        accordion.querySelectorAll('[data-package-year-item]').forEach(function (item) {
            let matches = 0;
            item.querySelectorAll('[data-package-row]').forEach(function (row) {
                const matched = row.querySelector('[data-package-name]').textContent.toLocaleLowerCase().includes(query);
                row.classList.toggle('d-none', !matched);
                matches += matched ? 1 : 0;
            });
            item.classList.toggle('d-none', matches === 0);
            visible += matches > 0 ? 1 : 0;
        });
        noResults.classList.toggle('d-none', visible > 0);
    });
});
</script>
@endpush
