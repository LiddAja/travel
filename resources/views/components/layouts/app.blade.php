<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bintang Pelangi Travel')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bp-black:      #0a0a0a;
            --bp-dark:       #141414;
            --bp-dark-2:     #1e1e1e;
            --bp-orange:     #FF6B00;
            --bp-orange-lt:  #FF8C35;
            --bp-orange-dim: rgba(255,107,0,0.15);
            --bp-white:      #f5f5f5;
            --bp-gray:       #9a9a9a;
            --bp-border:     rgba(255,255,255,0.08);
        }

        * { box-sizing: border-box; }

        body {
            background-color: var(--bp-black);
            color: var(--bp-white);
            font-family: 'Barlow', sans-serif;
            font-size: 15px;
        }

        h1,h2,h3,h4,h5,h6,.display-1,.display-2,.navbar-brand {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: rgba(10,10,10,0.96) !important;
            border-bottom: 2px solid var(--bp-orange);
            backdrop-filter: blur(12px);
            padding: 0.75rem 0;
        }
        .navbar-brand {
            font-size: 1.6rem;
            color: var(--bp-white) !important;
        }
        .navbar-brand span { color: var(--bp-orange); }
        .nav-link {
            color: var(--bp-gray) !important;
            font-weight: 600;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1rem;
            letter-spacing: 0.5px;
            padding: 0.4rem 0.8rem !important;
            transition: color .2s;
        }
        .nav-link:hover, .nav-link.active { color: var(--bp-orange) !important; }
        .navbar-toggler { border-color: var(--bp-orange); }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,107,0,1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* ── BUTTONS ── */
        .btn-bp {
            background: var(--bp-orange);
            color: #fff;
            border: none;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            padding: 0.5rem 1.4rem;
            border-radius: 4px;
            transition: background .2s, transform .15s;
        }
        .btn-bp:hover { background: var(--bp-orange-lt); color: #fff; transform: translateY(-1px); }
        .btn-bp-outline {
            background: transparent;
            color: var(--bp-orange);
            border: 2px solid var(--bp-orange);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            padding: 0.45rem 1.4rem;
            border-radius: 4px;
            transition: all .2s;
        }
        .btn-bp-outline:hover { background: var(--bp-orange); color: #fff; }

        /* ── CARDS ── */
        .bp-card {
            background: var(--bp-dark);
            border: 1px solid var(--bp-border);
            border-radius: 8px;
            overflow: hidden;
            transition: transform .2s, border-color .2s;
        }
        .bp-card:hover { transform: translateY(-4px); border-color: var(--bp-orange); }
        .bp-card .card-img-top { height: 180px; object-fit: cover; }

        /* ── BADGE STATUS ── */
        .badge-pending      { background: #f59e0b; color: #000; }
        .badge-dibayar      { background: #3b82f6; color: #fff; }
        .badge-dikonfirmasi { background: var(--bp-orange); color: #fff; }
        .badge-selesai      { background: #22c55e; color: #fff; }
        .badge-dibatalkan   { background: #ef4444; color: #fff; }

        /* ── FORM CONTROLS ── */
        .form-control, .form-select {
            background: var(--bp-dark-2);
            border: 1px solid var(--bp-border);
            color: var(--bp-white);
            border-radius: 4px;
        }
        .form-control:focus, .form-select:focus {
            background: var(--bp-dark-2);
            border-color: var(--bp-orange);
            color: var(--bp-white);
            box-shadow: 0 0 0 3px var(--bp-orange-dim);
        }
        .form-label { color: var(--bp-gray); font-size: .875rem; font-weight: 600; }

        /* ── TABLES ── */
        .table { color: var(--bp-white); }
        .table thead th {
            background: var(--bp-dark-2);
            color: var(--bp-orange);
            border-bottom: 2px solid var(--bp-orange);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }
        .table tbody tr { border-color: var(--bp-border); }
        .table tbody tr:hover td { background: rgba(255,107,0,.04); }
        .table td { vertical-align: middle; }

        /* ── SECTION TITLE ── */
        .section-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            color: var(--bp-white);
            position: relative;
            padding-bottom: .5rem;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 48px;
            height: 3px;
            background: var(--bp-orange);
            margin-top: .4rem;
        }

        /* ── FOOTER ── */
        footer {
            background: var(--bp-dark);
            border-top: 2px solid var(--bp-orange);
            color: var(--bp-gray);
            font-size: .875rem;
        }

        /* ── ALERT ── */
        .alert-bp {
            background: var(--bp-orange-dim);
            border: 1px solid var(--bp-orange);
            color: var(--bp-orange-lt);
            border-radius: 6px;
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bp-black); }
        ::-webkit-scrollbar-thumb { background: var(--bp-orange); border-radius: 3px; }
    </style>

    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-compass" style="color:var(--bp-orange);font-size:1.5rem;"></i>
            BINTANG <span>PELANGI</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('packages.*') ? 'active' : '' }}" href="{{ route('packages.index') }}">Paket Travel</a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">Booking Saya</a>
                </li>
                @endauth
            </ul>
            <ul class="navbar-nav ms-auto gap-2 align-items-center">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-bp btn-sm" href="{{ route('register') }}">Daftar</a></li>
                @else
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-shield-fill me-1"></i>Admin
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="background:var(--bp-dark-2);border:1px solid var(--bp-border);">
                            <li><a class="dropdown-item text-light" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2 text-warning"></i>Dashboard
                            </a></li>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

{{-- FLASH MESSAGE --}}
@if(session('success'))
<div class="container mt-3">
    <div class="alert alert-bp d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="container mt-3">
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
    </div>
</div>
@endif

{{-- CONTENT --}}
@yield('content')

{{-- FOOTER --}}
<footer class="py-4 mt-5">
    <div class="container text-center">
        <p class="mb-1">
            <strong style="color:var(--bp-orange);font-family:'Barlow Condensed',sans-serif;font-size:1.1rem;">
                BINTANG PELANGI
            </strong> &mdash; Perjalanan Nyaman, Harga Terjangkau
        </p>
        <p class="mb-0">&copy; {{ date('Y') }} Bintang Pelangi Travel. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
