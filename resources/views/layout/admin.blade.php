<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Cery Coffee')</title>
    <link rel="icon" type="image/png" href="{{ asset('assetsAdmin/images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">
    @stack('styles')
</head>
<body>
    @include('layout.sidebar-admin')

    <div class="main-wrapper">
        <header class="navbar-custom">
            <div class="navbar-left">
                <button class="sidebar-toggle-btn" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <span class="fw-bold">Cery Coffee</span>
            </div>
            <div></div>
            <div class="navbar-actions">
                <span class="navbar-profile-name">Halo, Admin</span>
            </div>
        </header>

        <div class="page-header">
            <div>
                <h1 class="page-title">@yield('title')</h1>
                <p class="page-subtitle">@yield('subtitle')</p>
            </div>
        </div>

        <main>
            @yield('content')
        </main>

        <footer class="footer-custom mt-5">
            <div class="footer-left">
                <span class="footer-logo"><i class="bi bi-cup-hot"></i> Cery Coffee</span>
                <span>&copy; 2026 UAS Pemrograman Internet</span>
            </div>
        </footer>
    </div>

    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/dashboard.js') }}"></script>
    @stack('scripts')
</body>
</html>