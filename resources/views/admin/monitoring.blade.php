@extends('layouts.app')

@section('title', 'Pemantauan Keseluruhan Admin')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Pemantauan Admin</li>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="small fw-bold text-primary mb-1">Khusus Admin</div>
            <h1 class="h3 fw-bold mb-1">Dasbor Pemantauan Keseluruhan</h1>
            <p class="text-muted mb-0">Statistik lintas modul untuk memantau infrastruktur, pelaksanaan paket pekerjaan, serapan anggaran, dan layanan publik.</p>
        </div>
        <form method="GET" action="{{ route('admin.monitoring.index') }}" class="d-flex flex-wrap align-items-center gap-2">
            <label for="monitoring-tahun" class="form-label fw-semibold mb-0">Filter Tahun Anggaran</label>
            <select id="monitoring-tahun" name="tahun" class="form-select w-auto" style="min-width: 170px;">
                <option value="">Semua Tahun</option>
                @foreach ($availableYears as $year)
                    <option value="{{ $year }}" @selected($selectedYear === $year)>Tahun {{ $year }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Terapkan</button>
            @if ($selectedYear !== null)
                <a href="{{ route('admin.monitoring.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card monitoring-kpi-card h-100">
                <div class="card-body">
                    <div class="small text-muted fw-semibold">Total Infrastruktur SDA</div>
                    <div class="display-6 fw-bold text-primary my-1">{{ number_format($totalInfrastructure, 0, ',', '.') }}</div>
                    <div class="small text-muted">
                        Publik: <strong class="text-success">{{ $totalPublishedInfrastructure }}</strong> ({{ $publicationRate }}%)
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card monitoring-kpi-card monitoring-kpi-card--gold h-100">
                <div class="card-body">
                    <div class="small text-muted fw-semibold">
                        Paket Pekerjaan {{ $selectedYear ? "({$selectedYear})" : '(Semua)' }}
                    </div>
                    <div class="display-6 fw-bold my-1">{{ number_format($paketSummary['total'], 0, ',', '.') }}</div>
                    <div class="small text-muted">
                        Pagu: <strong>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah($paketSummary['total_pagu']) }}</strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card monitoring-kpi-card monitoring-kpi-card--green h-100">
                <div class="card-body">
                    <div class="small text-muted fw-semibold">Serapan Keuangan &amp; Fisik</div>
                    <div class="display-6 fw-bold text-success my-1">{{ $realisasiSummary['serapan_persen'] }}%</div>
                    <div class="small text-muted">
                        Rata-rata fisik: <strong>{{ $realisasiSummary['avg_fisik'] }}%</strong> &middot;
                        Realisasi: <strong>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah($realisasiSummary['total_realisasi']) }}</strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card monitoring-kpi-card monitoring-kpi-card--red h-100">
                <div class="card-body">
                    <div class="small text-muted fw-semibold">Antrean Layanan Aktif</div>
                    <div class="display-6 fw-bold text-danger my-1">{{ number_format($pengaduanTerbuka + $permintaanTerbuka, 0, ',', '.') }}</div>
                    <div class="small text-muted">
                        Pengaduan aktif: <strong>{{ $pengaduanTerbuka }}/{{ $totalPengaduan }}</strong> &middot;
                        Permintaan data: <strong>{{ $permintaanTerbuka }}/{{ $totalPermintaan }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted fw-semibold mb-1">Perencanaan {{ $selectedYear ? "({$selectedYear})" : '' }}</div>
                    <div class="h4 fw-bold mb-2">{{ $perencanaanSummary['total'] }} Usulan</div>
                    <div class="small text-muted">
                        Dokumen DED terunggah: <strong>{{ $perencanaanSummary['with_ded'] }}</strong><br>
                        Dokumen RC terunggah: <strong>{{ $perencanaanSummary['with_rc'] }}</strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted fw-semibold mb-1">Cakupan Pengamat Kewenangan</div>
                    <div class="h4 fw-bold mb-2">{{ $pengamatSummary['cakupan_persen'] }}% Wilayah</div>
                    <div class="small text-muted">
                        Pengamat aktif: <strong>{{ $pengamatSummary['aktif'] }}/{{ $pengamatSummary['total'] }}</strong><br>
                        Kecamatan terpetakan: <strong>{{ $pengamatSummary['mapped_kecamatan'] }}/{{ $pengamatSummary['total_kecamatan'] }}</strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted fw-semibold mb-1">Pengguna Terdaftar</div>
                    <div class="h4 fw-bold mb-2">{{ $userStats['total'] }} Akun</div>
                    <div class="small text-muted">
                        Admin: <strong>{{ $userStats['admin'] }}</strong> &middot;
                        Operator: <strong>{{ $userStats['operator'] }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-primary mb-0"><i class="fas fa-chart-column me-2" aria-hidden="true"></i>Kondisi Infrastruktur (Seluruh Data)</h2>
                    <span class="badge text-bg-light">Embung &amp; Bendungan</span>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 280px;">
                        <canvas id="monitoringConditionChart" role="img" aria-label="Grafik kondisi embung dan bendungan"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-primary mb-0"><i class="fas fa-coins me-2" aria-hidden="true"></i>Realisasi Keuangan Kumulatif per Triwulan</h2>
                    <span class="badge text-bg-light">{{ $selectedYear ? "Tahun {$selectedYear}" : 'Semua Tahun' }}</span>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 280px;">
                        <canvas id="monitoringQuarterChart" role="img" aria-label="Grafik realisasi keuangan per triwulan"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold text-primary mb-0"><i class="fas fa-layer-group me-2" aria-hidden="true"></i>Ringkasan Publikasi &amp; Kelengkapan Infrastruktur</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Modul</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Publik</th>
                                <th class="text-center">Draft</th>
                                <th class="text-center">Rasio Publik</th>
                                <th class="text-center">Rata-rata Kelengkapan</th>
                                <th class="text-end">Tautan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($infrastructureSummary as $key => $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row['label'] }}</td>
                                    <td class="text-center">{{ $row['total'] }}</td>
                                    <td class="text-center text-success fw-semibold">{{ $row['published'] }}</td>
                                    <td class="text-center text-muted">{{ $row['draft'] }}</td>
                                    <td class="text-center">{{ $row['rate'] }}%</td>
                                    <td class="text-center">
                                        @if ($key === 'daerah_irigasi')
                                            {{ $avgCompletenessDi }}%
                                        @elseif ($key === 'bendungan')
                                            {{ $avgCompletenessBendungan }}%
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ $row['url'] }}" class="btn btn-sm btn-outline-primary">Buka</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold text-primary mb-0"><i class="fas fa-headset me-2" aria-hidden="true"></i>Distribusi Status Layanan</h2>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 240px;">
                        <canvas id="monitoringServiceChart" role="img" aria-label="Grafik distribusi status pengaduan dan permintaan data"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-primary mb-0"><i class="fas fa-triangle-exclamation me-2" aria-hidden="true"></i>Pengaduan Bencana Belum Selesai</h2>
                    <a href="{{ route('admin.pengaduan-bencana.index') }}" class="btn btn-sm btn-outline-primary">Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode Tiket</th>
                                <th>Wilayah</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOpenPengaduan as $pengaduan)
                                <tr>
                                    <td class="fw-semibold text-nowrap">{{ $pengaduan->kode_tiket }}</td>
                                    <td>
                                        <div>{{ $pengaduan->kabupaten }}</div>
                                        <div class="small text-muted">{{ $pengaduan->kecamatan }} / {{ $pengaduan->kelurahan }}</div>
                                    </td>
                                    <td><span class="badge text-bg-warning text-dark">{{ ucfirst($pengaduan->status) }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.pengaduan-bencana.show', $pengaduan) }}" class="btn btn-sm btn-outline-primary">Tindak Lanjut</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Tidak ada pengaduan aktif yang menunggu penyelesaian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-primary mb-0"><i class="fas fa-file-lines me-2" aria-hidden="true"></i>Permintaan Data Masih Terbuka</h2>
                    <a href="{{ route('permintaan-data.index') }}" class="btn btn-sm btn-outline-primary">Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Pemohon</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOpenPermintaan as $permintaan)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $permintaan->pemohon_data }}</div>
                                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($permintaan->permintaan_data ?: $permintaan->kebutuhan_data, 50) }}</div>
                                    </td>
                                    <td class="text-nowrap">{{ $permintaan->tanggal?->format('d/m/Y') ?? '-' }}</td>
                                    <td><span class="badge text-bg-info text-dark">{{ ucfirst($permintaan->status) }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('permintaan-data.show', $permintaan) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Semua permintaan data telah selesai diproses.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-primary mb-0"><i class="fas fa-gauge-high me-2" aria-hidden="true"></i>Paket Pekerjaan dengan Realisasi Fisik Terendah</h2>
                    <a href="{{ route('realisasi.index') }}" class="btn btn-sm btn-outline-primary">Buka Realisasi</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Paket Pekerjaan</th>
                                <th class="text-center">Tahun</th>
                                <th class="text-center">Fisik</th>
                                <th class="text-end">Serapan Keuangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowestProgressRealisasi as $realisasi)
                                <tr>
                                    <td>
                                        <a href="{{ route('realisasi.show', $realisasi) }}" class="fw-semibold text-decoration-none">
                                            {{ $realisasi->subKegiatan?->nama_sub_kegiatan ?? '-' }}
                                        </a>
                                    </td>
                                    <td class="text-center">{{ $realisasi->tahun }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $realisasi->realisasi_fisik_persen < 50 ? 'text-bg-danger' : 'text-bg-warning text-dark' }}">
                                            {{ number_format((float) $realisasi->realisasi_fisik_persen, 1, ',', '.') }}%
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">{{ number_format($realisasi->realisasi_keuangan_persen, 1, ',', '.') }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data realisasi untuk dipantau.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold text-primary mb-0"><i class="fas fa-users me-2" aria-hidden="true"></i>Daftar Akun Pengelola</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Peran</th>
                                <th class="text-end">Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $account)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $account->name }}</div>
                                        <div class="small text-muted">{{ $account->email }}</div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill {{ $account->isAdmin() ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                            {{ $account->role?->label() ?? 'Operator' }}
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap small text-muted">{{ $account->created_at?->format('d/m/Y') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.Chart) {
            return;
        }

        const data = @json($chartPayload);

        const conditionCanvas = document.getElementById('monitoringConditionChart');
        if (conditionCanvas) {
            new window.Chart(conditionCanvas, {
                type: 'bar',
                data: {
                    labels: data.condition.labels,
                    datasets: [
                        {
                            label: 'Embung',
                            data: data.condition.embung,
                            backgroundColor: '#1b3f8b',
                            borderRadius: 6,
                        },
                        {
                            label: 'Bendungan',
                            data: data.condition.bendungan,
                            backgroundColor: '#d89f12',
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } },
                    },
                    plugins: {
                        legend: { position: 'bottom' },
                    },
                },
            });
        }

        const quarterCanvas = document.getElementById('monitoringQuarterChart');
        if (quarterCanvas) {
            new window.Chart(quarterCanvas, {
                type: 'bar',
                data: {
                    labels: data.quarters.labels,
                    datasets: [
                        {
                            label: 'Realisasi Kumulatif (Rp)',
                            data: data.quarters.values,
                            backgroundColor: ['#2b5bc0', '#1b3f8b', '#0284c7', '#0f8a4b'],
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return 'Rp ' + Number(value).toLocaleString('id-ID');
                                },
                            },
                        },
                    },
                    plugins: {
                        legend: { position: 'bottom' },
                    },
                },
            });
        }

        const serviceCanvas = document.getElementById('monitoringServiceChart');
        if (serviceCanvas) {
            new window.Chart(serviceCanvas, {
                type: 'doughnut',
                data: {
                    labels: [
                        ...data.services.pengaduanLabels.map((label) => 'Pengaduan: ' + label),
                        ...data.services.permintaanLabels.map((label) => 'Permintaan: ' + label),
                    ],
                    datasets: [
                        {
                            data: [
                                ...data.services.pengaduanValues,
                                ...data.services.permintaanValues,
                            ],
                            backgroundColor: ['#c81e3a', '#d89f12', '#0284c7', '#0f8a4b', '#6366f1', '#1b3f8b', '#14b8a6'],
                            borderWidth: 0,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12 } },
                    },
                },
            });
        }
    });
</script>
@endpush
