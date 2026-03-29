@extends('layouts.app')
@section('title', 'Dashboard - Bintang Pelangi')

@section('content')
<div class="container py-5">

    <h2 class="section-title mb-1">Dashboard</h2>
    <p class="text-secondary mb-5">Selamat datang, <strong style="color:var(--bp-orange);">{{ auth()->user()->name }}</strong>!</p>

    <div class="row g-4">
        {{-- Quick Links --}}
        <div class="col-md-4">
            <div class="bp-card p-4 text-center">
                <i class="bi bi-ticket-perforated-fill" style="font-size:2.5rem;color:var(--bp-orange);"></i>
                <h5 class="mt-3" style="font-family:'Barlow Condensed',sans-serif;font-weight:800;">Booking Baru</h5>
                <p class="text-secondary" style="font-size:.875rem;">Cari dan pesan paket travel favoritmu.</p>
                <a href="{{ route('packages.index') }}" class="btn btn-bp w-100 mt-2">Lihat Paket</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bp-card p-4 text-center">
                <i class="bi bi-clock-history" style="font-size:2.5rem;color:var(--bp-orange);"></i>
                <h5 class="mt-3" style="font-family:'Barlow Condensed',sans-serif;font-weight:800;">Riwayat Booking</h5>
                <p class="text-secondary" style="font-size:.875rem;">Lihat semua pemesanan yang pernah kamu buat.</p>
                <a href="{{ route('bookings.index') }}" class="btn btn-bp w-100 mt-2">Lihat Riwayat</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bp-card p-4 text-center">
                <i class="bi bi-person-circle" style="font-size:2.5rem;color:var(--bp-orange);"></i>
                <h5 class="mt-3" style="font-family:'Barlow Condensed',sans-serif;font-weight:800;">Profil Saya</h5>
                <p class="text-secondary" style="font-size:.875rem;">Kelola informasi akun dan kata sandimu.</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-bp-outline w-100 mt-2">Edit Profil</a>
            </div>
        </div>
    </div>

    {{-- Info Akun --}}
    <div class="bp-card p-4 mt-5">
        <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;color:var(--bp-orange);font-size:1.2rem;">
            <i class="bi bi-person-badge me-2"></i>Informasi Akun
        </h5>
        <hr style="border-color:var(--bp-border);">
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="text-secondary" style="font-size:.8rem;">Nama Lengkap</div>
                <div class="fw-600">{{ auth()->user()->name }}</div>
            </div>
            <div class="col-sm-6">
                <div class="text-secondary" style="font-size:.8rem;">Email</div>
                <div class="fw-600">{{ auth()->user()->email }}</div>
            </div>
            <div class="col-sm-6">
                <div class="text-secondary" style="font-size:.8rem;">No. HP</div>
                <div class="fw-600">{{ auth()->user()->phone ?? '-' }}</div>
            </div>
            <div class="col-sm-6">
                <div class="text-secondary" style="font-size:.8rem;">Bergabung Sejak</div>
                <div class="fw-600">{{ auth()->user()->created_at->translatedFormat('d F Y') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
