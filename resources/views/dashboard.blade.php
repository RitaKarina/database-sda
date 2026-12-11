@extends('layouts.app')

@section('title', 'Dashboard SDA')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
<div class="admin-page-header mb-4">
    <h1 class="admin-page-title fw-bold mb-1">Dashboard</h1>
    <p class="admin-page-description mb-0">Ringkasan data infrastruktur sumber daya air dan status publikasi.</p>
</div>
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm text-white dashboard-irrigation-stat-card" style="--card-bg-image: url('{{ asset('images/daerah-irigasi.jpg') }}')">
            <div class="card-body p-4 d-flex align-items-center">
                <div>
                    <h6 class="fw-semibold mb-2">Total Daerah Irigasi</h6>
                    <h2 class="display-6 fw-bold mb-0">{{ $totalIrigasi }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm text-white dashboard-embung-stat-card" style="--card-bg-image: url('{{ asset('images/embung.jpg') }}')">
            <div class="card-body p-4 d-flex align-items-center">
                <div>
                    <h6 class="fw-semibold mb-2">Total Embung</h6>
                    <h2 class="display-6 fw-bold mb-0">{{ $totalEmbung }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm text-white dashboard-bendungan-stat-card" style="--card-bg-image: url('{{ asset('images/bendungan.jpg') }}')">
            <div class="card-body p-4 d-flex align-items-center">
                <div>
                    <h6 class="fw-semibold mb-2">Total Bendungan</h6>
                    <h2 class="display-6 fw-bold mb-0">{{ $totalBendungan }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    @foreach ($publicationSummaries as $module => $summary)
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-primary fw-bold">{{ $module }}</h6>
                    <div class="d-flex flex-wrap gap-3 small">
                        <span>Total: <strong>{{ $summary['total'] }}</strong></span>
                        <span class="text-success">Publik: <strong>{{ $summary['published'] }}</strong></span>
                        <span class="text-secondary">Draft: <strong>{{ $summary['draft'] }}</strong></span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary"><i class="fas fa-chart-bar me-2"></i> Grafik Kondisi Infrastruktur SDA</h6>
            </div>
            <div class="card-body">
                <div id="kondisiChartPanel" data-url="{{ route('dashboard.chart-data') }}">
                    <div id="kondisiChartLoading" class="d-flex flex-column align-items-center justify-content-center py-5" role="status" aria-live="polite">
                        <span class="spinner-border text-primary mb-2" aria-hidden="true"></span>
                        <span class="text-muted">Memuat grafik...</span>
                    </div>
                    <p id="kondisiChartEmpty" class="text-center text-muted py-5 d-none" role="status">Belum ada data</p>
                    <div id="kondisiChartError" class="text-center py-5 d-none" role="alert">
                        <p class="text-danger mb-3">Gagal memuat data</p>
                        <button id="kondisiChartRetry" type="button" class="btn btn-outline-primary">Coba lagi</button>
                    </div>
                    <div id="kondisiChartContainer" class="kondisi-chart-container d-none">
                        <canvas id="kondisiChart" role="img" aria-label="Grafik kondisi infrastruktur SDA per kategori"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i> Ringkasan Sistem</h6>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">Sistem Informasi Database Sumber Daya Air (SI SDA) menyediakan data terintegrasi mencakup Daerah Irigasi, Embung, Bendungan, Paket Pekerjaan, Perencanaan, dan Realisasi secara terpadu.</p>
                @can('view-admin-monitoring')
                    <a href="{{ route('admin.monitoring.index') }}" class="btn btn-primary w-100">
                        <i class="fas fa-chart-pie me-1" aria-hidden="true"></i> Buka Pemantauan Keseluruhan Admin
                    </a>
                @endcan
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const panel = document.getElementById('kondisiChartPanel');

        if (!panel) {
            return;
        }

        const states = {
            loading: document.getElementById('kondisiChartLoading'),
            empty: document.getElementById('kondisiChartEmpty'),
            error: document.getElementById('kondisiChartError'),
            chart: document.getElementById('kondisiChartContainer'),
        };
        const retryButton = document.getElementById('kondisiChartRetry');
        const canvas = document.getElementById('kondisiChart');
        let chartInstance;

        function showState(stateName) {
            Object.entries(states).forEach(function ([name, element]) {
                element.classList.toggle('d-none', name !== stateName);
            });
        }

        function loadChartLibrary() {
            if (window.Chart) {
                return Promise.resolve(window.Chart);
            }

            return Promise.reject(new Error('Chart.js lokal tidak tersedia.'));
        }

        async function loadChart() {
            if (chartInstance) {
                chartInstance.destroy();
                chartInstance = undefined;
            }

            showState('loading');

            try {
                const [ChartLibrary, response] = await Promise.all([
                    loadChartLibrary(),
                    fetch(panel.dataset.url, {
                        headers: {
                            Accept: 'application/json',
                        },
                    }),
                ]);

                if (!response.ok) {
                    throw new Error(`Permintaan data grafik gagal (${response.status}).`);
                }

                const payload = await response.json();
                const hasValidData = Array.isArray(payload.labels)
                    && Array.isArray(payload.values)
                    && payload.labels.length === payload.values.length
                    && payload.values.every(function (value) {
                        return Number.isFinite(value) && value >= 0;
                    });

                if (!hasValidData) {
                    throw new Error('Format data grafik tidak valid.');
                }

                if (payload.values.every(function (value) { return value === 0; })) {
                    showState('empty');
                    return;
                }

                chartInstance = new ChartLibrary(canvas, {
                    type: 'doughnut',
                    data: {
                        labels: payload.labels,
                        datasets: [{
                            label: 'Jumlah Unit Infrastruktur',
                            data: payload.values,
                            backgroundColor: ['#0f8a4b', '#d89f12', '#f97316', '#c81e3a'],
                            borderWidth: 0,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 18,
                                },
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return `${context.label}: ${context.formattedValue} unit`;
                                    },
                                },
                            },
                        },
                    },
                });

                showState('chart');
            } catch (error) {
                console.error('Gagal memuat grafik kondisi infrastruktur SDA.', error);
                showState('error');
            }
        }

        retryButton.addEventListener('click', loadChart);
        loadChart();
    });
</script>
@endpush