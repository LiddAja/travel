@extends('layouts.app')
@section('title', $package->title . ' - Bintang Pelangi')

@section('content')
<div class="container py-5">

    <a href="{{ route('packages.index') }}" class="btn btn-bp-outline btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>

    <div class="row g-5">
        {{-- KIRI: Info Paket --}}
        <div class="col-lg-7">
            @if($package->image)
            <img src="{{ asset('storage/'.$package->image) }}" alt="{{ $package->title }}"
                 class="img-fluid rounded mb-4" style="width:100%;height:320px;object-fit:cover;">
            @endif

            <h1 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:2.2rem;">
                {{ $package->title }}
            </h1>

            <div class="d-flex flex-wrap gap-3 mt-3 mb-4">
                <span class="d-flex align-items-center gap-1 text-secondary">
                    <i class="bi bi-geo-alt-fill" style="color:var(--bp-orange);"></i>
                    {{ $package->origin }} &rarr; {{ $package->destination }}
                </span>
                <span class="d-flex align-items-center gap-1 text-secondary">
                    <i class="bi bi-calendar-event-fill" style="color:var(--bp-orange);"></i>
                    {{ \Carbon\Carbon::parse($package->departure_date)->translatedFormat('d F Y, H:i') }}
                </span>
                <span class="d-flex align-items-center gap-1 {{ $package->seatTersedia() > 0 ? 'text-success' : 'text-danger' }}">
                    <i class="bi bi-people-fill"></i>
                    {{ $package->seatTersedia() }} / {{ $package->seat }} kursi tersedia
                </span>
            </div>

            @if($package->description)
            <div style="background:var(--bp-dark);border:1px solid var(--bp-border);border-radius:8px;padding:1.5rem;">
                <h5 style="font-family:'Barlow Condensed',sans-serif;color:var(--bp-orange);">Deskripsi</h5>
                <p class="text-secondary mb-0">{{ $package->description }}</p>
            </div>
            @endif
        </div>

        {{-- KANAN: Box Pesan --}}
        <div class="col-lg-5">
            <div class="bp-card p-4" style="position:sticky;top:80px;">
                <h4 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.5rem;">
                    Pesan Tiket
                </h4>
                <hr style="border-color:var(--bp-border);">

                <div class="mb-3">
                    <div class="text-secondary mb-1">Harga per kursi</div>
                    <div style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:2rem;color:var(--bp-orange);">
                        Rp {{ number_format($package->price,0,',','.') }}
                    </div>
                </div>

                @if($package->seatTersedia() <= 0)
                    <div class="alert alert-danger text-center">
                        <i class="bi bi-x-circle-fill me-2"></i>Kursi Sudah Penuh
                    </div>
                @elseif(auth()->check())
                    <a href="{{ route('bookings.create', $package) }}" class="btn btn-bp w-100 py-3">
                        <i class="bi bi-ticket-perforated-fill me-2"></i>
                        PESAN SEKARANG
                    </a>
                @else
                    <div class="alert-bp p-3 rounded mb-3 text-center" style="font-size:.9rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        Silakan login untuk melakukan pemesanan.
                    </div>
                    <a href="{{ route('login') }}" class="btn btn-bp w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login & Pesan
                    </a>
                @endif

                <div class="mt-4 d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between text-secondary" style="font-size:.875rem;">
                        <span><i class="bi bi-shield-check me-1"></i>Pemesanan Aman</span>
                        <span><i class="bi bi-telephone me-1"></i>Bantuan 24/7</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
