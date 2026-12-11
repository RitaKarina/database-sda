<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1b3f8b">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ntb.png') }}">
    <title>@yield('title', 'Database Sumber Daya Air') | PUPR NTB</title>
    @vite(['resources/css/theme.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="public-layout">
    <a class="skip-link" href="#public-content">Lewati ke konten</a>
    <header class="public-header">
        <nav class="container py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 gap-md-3" aria-label="Navigasi utama">
            <a href="{{ route('public.home') }}" class="d-flex align-items-center gap-2 gap-md-3 text-decoration-none min-w-0">
                <x-logo size="52" class="brand-logo" />
                <span class="brand-title">
                    <span class="d-block fw-bold">Database Sumber Daya Air</span>
                    <span class="brand-description small text-secondary">Dinas PUPR Provinsi Nusa Tenggara Barat</span>
                </span>
            </a>
            <div class="public-nav d-flex flex-wrap align-items-center justify-content-end gap-2 gap-md-4">
                @yield('navigation')
                @unless (request()->routeIs('login'))
                    <a href="{{ route('login') }}" class="btn btn-login-header rounded-pill px-3 px-md-4">
                        <i class="fa-solid fa-lock me-2" aria-hidden="true"></i>Login Pengelola Data
                    </a>
                @endunless
            </div>
        </nav>
    </header>

    <main id="public-content" tabindex="-1">
        @yield('content')
    </main>

    <footer class="public-footer mt-5 py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>Database Sumber Daya Air &mdash; PUPR Provinsi Nusa Tenggara Barat</span>
            <span class="text-white-50">Informasi publik infrastruktur sumber daya air</span>
        </div>
    </footer>
    <script>
        document.querySelectorAll('.btn-login-header').forEach(function (button) {
            button.addEventListener('click', function () {
                this.classList.add('is-pressed');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
