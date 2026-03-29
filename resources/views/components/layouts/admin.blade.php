<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Bintang Pelangi')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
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
            --sidebar-w:     240px;
        }

        * { box-sizing: border-box; }
        body {
            background: var(--bp-black);
            color: var(--bp-white);
            font-family: 'Barlow', sans-serif;
            font-size: 15px;
        }
        h1,h2,h3,h4,h5,h6 {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--bp-dark);
            border-right: 2px solid var(--bp-orange);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--bp-border);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--bp-white);
            text-decoration: none;
        }
        .sidebar-brand span { color: var(--bp-orange); }
        .sidebar-label {
            padding: .5rem 1.5rem .25rem;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--bp-gray);
        }
        .sidebar-nav { list-style: none; padding: 0; margin: 0; }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .65rem 1.5rem;
            color: var(--bp-gray);
            text-decoration: none;
            font-weight: 600;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1rem;
            letter-spacing: .3px;
            transition: color .2s, background .2s;
        }
        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            color: var(--bp-white);
            background: var(--bp-orange-dim);
        }
        .sidebar-nav a.active {
            border-right: 3px solid var(--bp-orange);
            color: var(--bp-orange);
        }
        .sidebar-nav a i { font-size: 1rem; width: 20px; text-align: center; }
        .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--bp-border);
        }

        /* ── MAIN AREA ── */
        .admin-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            background: var(--bp-dark);
            border-bottom: 1px solid var(--bp-border);
            padding: .75rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .admin-content { padding: 2rem; flex: 1; }

        /* ── STAT CARD ── */
        .stat-card {
            background: var(--bp-dark);
            border: 1px solid var(--bp-border);
            border-radius: 8px;
            padding: 1.5rem;
            transition: border-color .2s;
        }
        .stat-card:hover { border-color: var(--bp-orange); }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            margin-bottom: .75rem;
        }
        .stat-card .stat-num {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            line-height: 1;
        }
        .stat-card .stat-lbl { color: var(--bp-gray); font-size: .875rem; }

        /* ── BUTTONS ── */
        .btn-bp {
            background: var(--bp-orange); color: #fff; border: none;
            font-family: 'Barlow Condensed', sans-serif; font-weight: 700;
            font-size: 1rem; letter-spacing: .5px;
            padding: .45rem 1.3rem; border-radius: 4px;
            transition: background .2s;
        }
        .btn-bp:hover { background: var(--bp-orange-lt); color: #fff; }
        .btn-bp-outline {
            background: transparent; color: var(--bp-orange);
            border: 2px solid var(--bp-orange);
            font-family: 'Barlow Condensed', sans-serif; font-weight: 700;
            font-size: 1rem; padding: .4rem 1.3rem; border-radius: 4px;
            transition: all .2s;
        }
        .btn-bp-outline:hover { background: var(--bp-orange); color: #fff; }

        /* ── FORMS ── */
        .form-control, .form-select {
            background: var(--bp-dark-2);
            border: 1px solid var(--bp-border);
            color: var(--bp-white); border-radius: 4px;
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
            font-family: 'Barlow Condensed', sans-serif; font-size: 1rem;
        }
        .table tbody tr { border-color: var(--bp-border); }
        .table tbody tr:hover td { background: rgba(255,107,0,.04); }
        .table td { vertical-align: middle; }

        /* ── BADGE ── */
        .badge-pending      { background: #f59e0b; color: #000; }
        .badge-dibayar      { background: #3b82f6; color: #fff; }
        .badge-dikonfirmasi { background: var(--bp-orange); color: #fff; }
        .badge-selesai      { background: #22c55e; color: #fff; }
        .badge-dibatalkan   { background: #ef4444; color: #fff; }

        /* ── MISC ── */
        .bp-card {
            background: var(--bp-dark);
            border: 1px solid var(--bp-border);
            border-radius: 8px;
        }
        .section-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800; font-size: 1.8rem;
            color: var(--bp-white);
        }
        .section-title::after {
            content: ''; display: block; width: 40px; height: 3px;
            background: var(--bp-orange); margin-top: .3rem;
        }
        .alert-bp {
            background: var(--bp-orange-dim);
            border: 1px solid var(--bp-orange);
            color: var(--bp-orange-lt); border-radius: 6px;
        }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--bp-black); }
        ::-webkit-scrollbar-thumb { background: var(--bp-orange); border-radius: 3px; }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.show { transform: translateX(0); }
            .admin-main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand d-flex align-items-center gap-2">
        <i class="bi bi-compass" style="color:var(--bp-orange);"></i>
        BINTANG <span>PELANGI</span>
    </a>

    <div class="sidebar-label mt-3">Menu</div>
    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="sidebar-label mt-2">Kelola Data</div>
    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('admin.packages.index') }}"
               class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                <i class="bi bi-bus-front"></i> Paket Travel
            </a>
        </li>
        <li>
            <a href="{{ route('admin.bookings.index') }}"
               class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Booking
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <div class="text-secondary mb-2" style="font-size:.8rem;">
            <i class="bi bi-person-fill me-1" style="color:var(--bp-orange);"></i>
            {{ auth()->user()->name }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-bp-outline btn-sm w-100">
                <i class="bi bi-box-arrow-left me-1"></i> Keluar
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<div class="admin-main">
    <div class="admin-topbar">
        <button class="btn btn-sm d-lg-none" style="color:var(--bp-orange);border:1px solid var(--bp-orange);"
                onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div style="font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:1.1rem;">
            @yield('page-title', 'Admin Panel')
        </div>
        <a href="{{ route('home') }}" class="text-secondary text-decoration-none" style="font-size:.875rem;">
            <i class="bi bi-arrow-left me-1"></i> Ke Website
        </a>
    </div>

    <div class="admin-content">
        @if(session('success'))
        <div class="alert alert-bp mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>{{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
