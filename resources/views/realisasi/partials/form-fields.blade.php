@php
    $anggaranValue = old('anggaran_rp', $realisasi?->anggaran_rp ?? $presetAnggaran ?? 0);
    $storedMonthlyValues = $realisasi?->realisasiKeuanganBulanans
        ?->where('tahun', (int) $realisasi->tahun)
        ->keyBy('bulan') ?? collect();
    $monthlyValues = [];

    foreach (array_keys(\App\Models\RealisasiKeuanganBulanan::NAMA_BULAN) as $month) {
        $monthlyValues[$month] = old(
            "realisasi_bulanan.{$month}",
            $storedMonthlyValues->get($month)?->nilai_rp ?? 0,
        );
    }

    $quarterTotals = \App\Models\RealisasiFisikKeuangan::calculateQuarterTotals($monthlyValues);
    $anggaran = (float) ($anggaranValue ?: 0);
    $totalRealisasi = $quarterTotals[4];
    $realisasiKeuanganPersen = $anggaran > 0 ? round(($totalRealisasi / $anggaran) * 100, 2) : 0;
    $sisaAnggaran = $anggaran > 0 ? $anggaran - $totalRealisasi : null;
@endphp

<x-admin.form-section title="Informasi Realisasi" icon="chart-line">
    <div class="row g-3">
        <div class="col-md-8">
            <label for="sub_kegiatan_id" class="form-label fw-semibold">Pilih Paket Pekerjaan</label>
            <select name="sub_kegiatan_id" id="sub_kegiatan_id" class="form-select" required>
                <option value="">-- Pilih Paket Pekerjaan --</option>
                @foreach ($subKegiatans as $subKegiatan)
                    <option value="{{ $subKegiatan->id }}" {{ (string) old('sub_kegiatan_id', $realisasi?->sub_kegiatan_id ?? $presetSubKegiatanId) === (string) $subKegiatan->id ? 'selected' : '' }}>
                        {{ $subKegiatan->nama_sub_kegiatan }} (Tahun {{ $subKegiatan->tahun_anggaran }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="tahun" class="form-label fw-semibold">Tahun Realisasi</label>
            <input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun', $realisasi?->tahun ?? $presetTahun ?? date('Y')) }}" required>
        </div>
        <div class="col-md-6">
            <label for="anggaran_rp" class="form-label fw-semibold">Anggaran (Rp)</label>
            <input type="number" step="0.01" min="0" name="anggaran_rp" id="anggaran_rp" class="form-control" value="{{ $anggaranValue }}">
        </div>
        <div class="col-md-6">
            <label for="realisasi_fisik_persen" class="form-label fw-semibold">Realisasi Fisik (%)</label>
            <input type="number" step="0.01" min="0" max="100" name="realisasi_fisik_persen" id="realisasi_fisik_persen" class="form-control" value="{{ old('realisasi_fisik_persen', $realisasi?->realisasi_fisik_persen ?? 0) }}" required>
        </div>
        <div class="col-12">
            <label for="keterangan" class="form-label fw-semibold">Keterangan Tambahan</label>
            <textarea name="keterangan" id="keterangan" class="form-control" rows="2">{{ old('keterangan', $realisasi?->keterangan) }}</textarea>
        </div>
    </div>
</x-admin.form-section>

<x-admin.form-section title="Realisasi Keuangan per Triwulan" icon="calendar-days">
    <div class="row g-3">
        @foreach ([1, 2, 3, 4] as $triwulan)
            <div class="col-12 col-lg-6">
                <div class="h-100 rounded-3 border bg-white p-3">
                    <div class="mb-3">
                        <h6 class="mb-1 fw-bold">Triwulan {{ $triwulan }}</h6>
                        <div class="small text-muted">{{ ['Jan - Mar', 'Apr - Jun', 'Jul - Sep', 'Okt - Des'][$triwulan - 1] }}</div>
                    </div>
                    <div class="row g-2">
                        @foreach (range(($triwulan - 1) * 3 + 1, $triwulan * 3) as $month)
                            <div class="col-12 col-sm-4">
                                <label for="realisasi-bulanan-{{ $month }}" class="form-label small fw-semibold mb-1">
                                    {{ \App\Models\RealisasiKeuanganBulanan::NAMA_BULAN[$month] }}
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text px-2">Rp</span>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        name="realisasi_bulanan[{{ $month }}]"
                                        id="realisasi-bulanan-{{ $month }}"
                                        class="form-control text-end"
                                        value="{{ $monthlyValues[$month] }}"
                                        data-month-input="{{ $month }}"
                                    >
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="row align-items-center g-2 border-top mt-3 pt-3">
                        <div class="col-5">
                            <label for="tw-{{ $triwulan }}-rp" class="mb-0 fw-semibold">
                                Total TW {{ $triwulan }}
                            </label>
                        </div>
                        <div class="col-7">
                            <input
                                type="text"
                                name="tw_{{ $triwulan }}_rp"
                                id="tw-{{ $triwulan }}-rp"
                                class="form-control text-end {{ $triwulan === 4 ? 'bg-primary-subtle fw-bold' : 'bg-light fw-semibold' }}"
                                value="{{ \App\Models\RealisasiFisikKeuangan::formatRupiah($quarterTotals[$triwulan]) }}"
                                data-quarter-total="{{ $triwulan }}"
                                readonly
                            >
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="col-12">
            <div class="rounded-3 border bg-light p-3">
                <h6 class="mb-3 fw-bold">Ringkasan Keuangan</h6>
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label for="total_realisasi_keuangan_rp" class="form-label small fw-semibold">Total Realisasi Keuangan (Rp)</label>
                        <input
                            type="text"
                            id="total_realisasi_keuangan_rp"
                            class="form-control text-end bg-primary-subtle fw-bold"
                            value="{{ \App\Models\RealisasiFisikKeuangan::formatRupiah($totalRealisasi) }}"
                            readonly
                        >
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="realisasi_keuangan_persen" class="form-label small fw-semibold">Realisasi Keuangan (%)</label>
                        <input
                            type="number"
                            step="0.01"
                            id="realisasi_keuangan_persen"
                            class="form-control text-end bg-light fw-semibold"
                            value="{{ number_format($realisasiKeuanganPersen, 2, '.', '') }}"
                            readonly
                        >
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="sisa_anggaran_rp" class="form-label small fw-semibold">Sisa Anggaran (Rp)</label>
                        <input
                            type="text"
                            id="sisa_anggaran_rp"
                            class="form-control text-end bg-light fw-semibold"
                            value="{{ $sisaAnggaran === null ? '' : \App\Models\RealisasiFisikKeuangan::formatRupiah($sisaAnggaran) }}"
                            readonly
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.form-section>

<script>
    (() => {
        const anggaranInput = document.getElementById('anggaran_rp');
        const monthlyInputs = document.querySelectorAll('[data-month-input]');
        const totalInput = document.getElementById('total_realisasi_keuangan_rp');
        const percentageInput = document.getElementById('realisasi_keuangan_persen');
        const remainderInput = document.getElementById('sisa_anggaran_rp');
        const formatRupiah = (amount) => `Rp ${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(amount)}`;
        const parseAmount = (value) => {
            const amount = Number.parseFloat(value);

            return Number.isFinite(amount) ? amount : 0;
        };

        const updateFinancialTotals = () => {
            const anggaran = parseAmount(anggaranInput.value);
            const quarterTotals = {};
            let cumulativeTotal = 0;

            for (let quarter = 1; quarter <= 4; quarter++) {
                const firstMonth = (quarter - 1) * 3 + 1;
                cumulativeTotal += [firstMonth, firstMonth + 1, firstMonth + 2]
                    .reduce((total, month) => total + parseAmount(document.getElementById(`realisasi-bulanan-${month}`).value), 0);
                cumulativeTotal = Math.round((cumulativeTotal + Number.EPSILON) * 100) / 100;
                quarterTotals[quarter] = cumulativeTotal;

                document.getElementById(`tw-${quarter}-rp`).value = formatRupiah(quarterTotals[quarter]);
            }

            const realisasi = quarterTotals[4];
            const percentage = anggaran > 0 ? (realisasi / anggaran) * 100 : 0;

            totalInput.value = formatRupiah(realisasi);
            percentageInput.value = percentage.toFixed(2);
            remainderInput.value = anggaran > 0 ? formatRupiah(anggaran - realisasi) : '';
        };

        anggaranInput.addEventListener('input', updateFinancialTotals);
        monthlyInputs.forEach((input) => {
            input.addEventListener('input', updateFinancialTotals);
        });
        updateFinancialTotals();
    })();
</script>
