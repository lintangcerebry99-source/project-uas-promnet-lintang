<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Cery Coffee — Dessert & Drinks')</title>
  <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('css/cafe-cery-theme.css') }}">
  <style>
    .site-navigation {
      background-color: #eaeaea !important;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    }
  </style>
  @stack('styles')
  @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

  {{-- NAVBAR POV USER --}}
  <nav class="navbar navbar-expand-lg site-navigation sticky-top py-3">
    <div class="container">
      <a class="navbar-brand fw-bold text-cery-brown" href="{{ route('user.beranda') }}">
        <i class="bi bi-cup-hot-fill me-1"></i> Cery Coffee
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUser">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navUser">
        <ul class="navbar-nav mx-auto gap-lg-3">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.beranda') ? 'fw-bold text-cery-brown' : '' }}"
               href="{{ route('user.beranda') }}">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.katalog-menu') ? 'fw-bold text-cery-brown' : '' }}"
               href="{{ route('user.katalog-menu') }}">Menu Dessert & Drinks</a>
          </li>

          @auth
            @if (! Auth::user()->isAdmin())
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user.reservasi.*') ? 'fw-bold text-cery-brown' : '' }}"
                   href="{{ route('user.reservasi.index') }}">Reservasi Saya</a>
              </li>
              <li class="nav-item">
                @php
                  $totalItem = array_sum(array_column(session('keranjang', []), 'jumlah'));
                @endphp
                <a class="nav-link {{ request()->routeIs('user.keranjang.*') ? 'fw-bold text-cery-brown' : '' }}"
                   href="{{ route('user.keranjang.index') }}">
                  <i class="bi bi-bag"></i> Keranjang
                  @if ($totalItem > 0)
                    <span class="badge rounded-pill bg-danger">{{ $totalItem }}</span>
                  @endif
                </a>
              </li>
            @endif
          @endauth
        </ul>

        <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
          @guest
            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Sign In</a>
            <a href="{{ route('register') }}" class="btn btn_one btn-sm px-3">Sign Up</a>
          @endguest

          @auth
            @if (Auth::user()->isAdmin())
              <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Dashboard Admin</a>
            @else
              <span class="small fw-semibold text-cery-brown me-1">
                Halo, {{ Str::before(Auth::user()->name, ' ') }}
              </span>
            @endif

            <form action="{{ route('logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn_one btn-sm px-3">Logout</button>
            </form>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  {{-- KONTEN UTAMA --}}
  <main class="flex-grow-1">
    @yield('content')
  </main>

{{-- FOOTER --}}
  <footer class="py-3 mt-5 border-top" style="background-color: #eaeaea; color: #555555;">
    <div class="container text-center">
      <p class="small mb-0">
        &copy; 2026 Cery Coffee. Sistem Reservasi &amp; Pemesanan Menu Kafe.
      </p>
    </div>
  </footer>

  <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  @stack('scripts')
</body>
</html>