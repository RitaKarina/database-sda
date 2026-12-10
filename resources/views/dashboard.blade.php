@extends('layouts.app')

@section('title', 'Dashboard SDA')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
<style>
    .dashboard-irrigation-stat-card,
    .dashboard-bendungan-stat-card,
    .dashboard-embung-stat-card {
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
    }

    .dashboard-irrigation-stat-card {
        background-image:
            linear-gradient(to right, rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.15) 60%, rgba(0, 0, 0, 0)),
            url("{{ asset('images/daerah-irigasi.jpg') }}");
    }

    .dashboard-bendungan-stat-card {
        background-image:
            linear-gradient(to right, rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.15) 60%, rgba(0, 0, 0, 0)),
            url("{{ asset('images/bendungan.jpg') }}");
    }

    .dashboard-embung-stat-card {
        background-image:
            linear-gradient(to right, rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.15) 60%, rgba(0, 0, 0, 0)),
            url("{{ asset('images/embung.jpg') }}");
    }

    .dashboard-irrigation-stat-card h6,
    .dashboard-irrigation-stat-card h2,
    .dashboard-bendungan-stat-card h6,
    .dashboard-bendungan-stat-card h2,
    .dashboard-embung-stat-card h6,
    .dashboard-embung-stat-card h2 {
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.65);
    }

    .kondisi-chart-container {
        position: relative;
        width: 100%;
        height: 20rem;
    }

    .dashboard-package-search {
        max-width: 20rem;
    }

    .dashboard-package-accordion .accordion-button > span {
        width: 100%;
    }

    @media (max-width: 575.98px) {
        .kondisi-chart-container {
            height: 17rem;
        }

        .dashboard-package-search {
            max-width: 100%;
        }
    }
</style>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm text-white dashboard-irrigation-stat-card">
            <div class="card-body p-4 d-flex align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2">Total Daerah Irigasi</h6>
                    <h2 class="display-6 fw-bold mb-0">{{ $totalIrigasi }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm text-white dashboard-embung-stat-card">
            <div class="card-body p-4 d-flex align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2">Total Embung</h6>
                    <h2 class="display-6 fw-bold mb-0">{{ $totalEmbung }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm text-white dashboard-bendungan-stat-card">
            <div class="card-body p-4 d-flex align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2">Total Bendungan</h6>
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
                    <h6 class="text-uppercase text-primary fw-bold">{{ $module }}</h6>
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
                        <button id="kondisiChartRetry" type="button" class="btn btn-outline-primary btn-sm">Coba lagi</button>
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
                <p class="text-muted small">Sistem Informasi Database Sumber Daya Air (SI SDA) menyediakan data terintegrasi mencakup Irigasi, Embung, Bendungan, serta Sungai/DAS secara real-time.</p>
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

            return new Promise(function (resolve, reject) {
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js';
                script.onload = function () {
                    if (window.Chart) {
                        resolve(window.Chart);
                    } else {
                        reject(new Error('Chart.js tidak tersedia setelah dimuat.'));
                    }
                };
                script.onerror = function () {
                    script.remove();
                    reject(new Error('Chart.js gagal dimuat.'));
                };
                document.head.appendChild(script);
            });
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
                            backgroundColor: ['#198754', '#ffc107', '#fd7e14', '#dc3545'],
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