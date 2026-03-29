@extends('layouts.app')
@section('title', 'Riwayat Booking - Bintang Pelangi')

@section('content')
<div class="container py-5">

    <h2 class="section-title mb-4">Riwayat Booking</h2>

    @if($bookings->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-journal-x" style="font-size:3.5rem;color:var(--bp-gray);"></i>
        <p class="mt-3 text-secondary">Belum ada booking. Yuk, pesan sekarang!</p>
        <a href="{{ route('packages.index') }}" class="btn btn-bp mt-2">Lihat Paket</a>
    </div>
    @else
    <div class="d-flex flex-column gap-3">
        @foreach($bookings as $booking)
        <div class="bp-card p-4">
            <div class="row align-items-center gy-3">
                <div class="col-md-6">
                    <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.2rem;margin-bottom:.25rem;">
                        {{ $booking->package->title }}
                    </h5>
                    <p class="text-secondary mb-1" style="font-size:.875rem;">
                        <i class="bi bi-geo-alt me-1" style="color:var(--bp-orange);"></i>
                        {{ $booking->package->origin }} → {{ $booking->package->destination }}
                    </p>
                    <p class="text-secondary mb-0" style="font-size:.875rem;">
                        <i class="bi bi-calendar3 me-1" style="color:var(--bp-orange);"></i>
                        {{ \Carbon\Carbon::parse($booking->package->departure_date)->translatedFormat('d M Y, H:i') }}
                    </p>
                </div>
                <div class="col-md-3">
                    <div class="text-secondary" style="font-size:.8rem;">Total Pembayaran</div>
                    <div style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.3rem;color:var(--bp-orange);">
                        Rp {{ number_format($booking->total_price,0,',','.') }}
                    </div>
                    <small class="text-secondary">{{ $booking->qty }} kursi</small>
                </div>
                <div class="col-md-3 text-md-end">
                    <span class="badge {{ $booking->statusBadgeClass() }} px-3 py-2 mb-2 d-inline-block" style="font-size:.8rem;border-radius:50px;">
                        {{ $booking->statusLabel() }}
                    </span>
                    <br>
                    <a href="{{ route('bookings.show', $booking) }}" class="btn btn-bp-outline btn-sm">
                        Detail <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $bookings->links() }}
    </div>
    @endif
</div>
@endsection
