<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111111">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ntb.png') }}">
    <title>@yield('title', 'SI SDA') - Sistem Informasi SDA</title>
    @vite(['resources/css/theme.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="admin-layout">
<a class="skip-link" href="#admin-content">Lewati ke konten</a>

<div class="admin-shell">
    <aside class="admin-sidebar offcanvas-lg offcanvas-start d-flex flex-column text-white" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header d-lg-none px-3 py-3">
            <a href="{{ route('dashboard') }}" class="admin-sidebar-brand" id="adminSidebarLabel">
                <x-logo size="40" class="flex-shrink-0" shadow />
                <span>
                    <span class="d-block admin-sidebar-brand-title">Database SDA</span>
                    <span class="d-block admin-sidebar-brand-sub">PUPR Provinsi NTB</span>
                </span>
            </a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup menu"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column p-3 flex-grow-1">
            <a href="{{ route('dashboard') }}" class="admin-sidebar-brand d-none d-lg-flex mb-3">
                <x-logo size="46" class="flex-shrink-0" shadow />
                <span>
                    <span class="d-block admin-sidebar-brand-title">Database Sumber Daya Air</span>
                    <span class="d-block admin-sidebar-brand-sub">PUPR Provinsi NTB</span>
                </span>
            </a>
            <hr class="border-light opacity-25 d-none d-lg-block my-2">

            <nav aria-label="Menu pengelola data" class="flex-grow-1">
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-chart-line" aria-hidden="true"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    @can('view-admin-monitoring')
                        <li class="nav-item">
                            <a href="{{ route('admin.monitoring.index') }}" class="nav-link {{ request()->routeIs('admin.monitoring.*') ? 'active' : '' }}">
                                <i class="fas fa-chart-pie" aria-hidden="true"></i>
                                <span>Pemantauan Admin</span>
                            </a>
                        </li>
                    @endcan

                    <li class="admin-sidebar-section">Infrastruktur SDA</li>
                    <li class="nav-item">
                        <a href="{{ route('daerah-irigasi.index') }}" class="nav-link {{ request()->is('daerah-irigasi*') ? 'active' : '' }}">
                            <i class="fas fa-water" aria-hidden="true"></i>
                            <span>Daerah Irigasi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('embung.index') }}" class="nav-link {{ request()->is('embung*') ? 'active' : '' }}">
                            <i class="fas fa-hand-holding-water" aria-hidden="true"></i>
                            <span>Embung &amp; Tampungan Air</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('bendungan.index') }}" class="nav-link {{ request()->is('bendungan*') ? 'active' : '' }}">
                            <i class="fas fa-archway" aria-hidden="true"></i>
                            <span>Data Bendungan</span>
                        </a>
                    </li>

                    <li class="admin-sidebar-section">Manajemen &amp; Kegiatan</li>
                    <li class="nav-item">
                        <a href="{{ route('paket-pekerjaan.index') }}" class="nav-link {{ request()->is('paket-pekerjaan*', 'sub-kegiatan*') ? 'active' : '' }}">
                            <i class="fas fa-briefcase" aria-hidden="true"></i>
                            <span>Paket Pekerjaan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('perencanaan.index') }}" class="nav-link {{ request()->is('perencanaan*') ? 'active' : '' }}">
                            <i class="fas fa-clipboard-list" aria-hidden="true"></i>
                            <span>Data Perencanaan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('realisasi.index') }}" class="nav-link {{ request()->is('realisasi*') ? 'active' : '' }}">
                            <i class="fas fa-coins" aria-hidden="true"></i>
                            <span>Realisasi Fisik &amp; Keuangan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('permintaan-data.index') }}" class="nav-link {{ request()->is('permintaan-data*') ? 'active' : '' }}">
                            <i class="fas fa-file-lines" aria-hidden="true"></i>
                            <span>Permintaan Data</span>
                        </a>
                    </li>

                    <li class="admin-sidebar-section">Layanan Publik</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.pengaduan-bencana.index') }}" class="nav-link {{ request()->is('pengelola/pengaduan-bencana*') ? 'active' : '' }}">
                            <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
                            <span>Pengaduan Bencana</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.pengamat-pengairan.index') }}" class="nav-link {{ request()->is('pengelola/pengamat-kewenangan*') ? 'active' : '' }}">
                            <i class="fas fa-user-shield" aria-hidden="true"></i>
                            <span>Pengamat Kewenangan</span>
                        </a>
                    </li>
                </ul>
            </nav>

            @auth
                <div class="admin-sidebar-footer mt-4 pt-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small admin-sidebar-footer-label">Masuk sebagai</span>
                        <span class="badge rounded-pill {{ auth()->user()->role?->badgeClass() ?? 'text-bg-light text-dark' }}">
                            {{ auth()->user()->role?->label() ?? 'Operator' }}
                        </span>
                    </div>
                    <div class="fw-semibold text-truncate mb-3" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</div>
                    <a href="{{ route('public.home') }}" class="btn btn-outline-light w-100 mb-2">
                        <i class="fas fa-globe me-1" aria-hidden="true"></i> Halaman Publik
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-warning text-dark fw-semibold w-100">
                            <i class="fas fa-arrow-right-from-bracket me-1" aria-hidden="true"></i> Keluar
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar d-lg-none d-print-none px-3 py-2 d-flex align-items-center justify-content-between gap-2">
            <button
                class="btn btn-menu d-inline-flex align-items-center justify-content-center"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#adminSidebar"
                aria-controls="adminSidebar"
                aria-label="Buka menu navigasi"
            >
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none min-w-0">
                <x-logo size="34" class="flex-shrink-0" />
                <span class="fw-bold small text-truncate">Database Sumber Daya Air</span>
            </a>
            <span class="badge rounded-pill {{ auth()->user()?->role?->badgeClass() ?? 'text-bg-light text-dark' }}">
                {{ auth()->user()?->role?->label() ?? 'Operator' }}
            </span>
        </header>

        @hasSection('breadcrumb')
            <nav aria-label="Breadcrumb" class="admin-breadcrumb-bar d-print-none px-3 px-lg-4 py-2">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Beranda</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        @endif

        <main id="admin-content" class="admin-content p-3 p-md-4 p-lg-4" tabindex="-1">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
