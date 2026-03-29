@extends('layouts.app')
@section('title', 'Detail Booking #' . $booking->id . ' - Bintang Pelangi')

@section('content')
<div class="container py-5" style="max-width:720px;">

    <a href="{{ route('bookings.index') }}" class="btn btn-bp-outline btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i> Riwayat Booking
    </a>

    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <h2 class="section-title mb-0">Detail Booking</h2>
        <span class="badge {{ $booking->statusBadgeClass() }} px-3 py-2" style="font-size:.9rem;border-radius:50px;">
            {{ $booking->statusLabel() }}
        </span>
    </div>

    {{-- Info Paket --}}
    <div class="bp-card p-4 mb-4">
        <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;color:var(--bp-orange);font-size:1.2rem;">
            <i class="bi bi-bus-front me-2"></i>Informasi Perjalanan
        </h5>
        <hr style="border-color:var(--bp-border);">
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="text-secondary" style="font-size:.8rem;">Nama Paket</div>
                <div class="fw-600">{{ $booking->package->title }}</div>
            </div>
            <div class="col-sm-6">
                <div class="text-secondary" style="font-size:.8rem;">Rute</div>
                <div class="fw-600">{{ $booking->package->origin }} → {{ $booking->package->destination }}</div>
            </div>
            <div class="col-sm-6">
                <div class="text-secondary" style="font-size:.8rem;">Tanggal Berangkat</div>
                <div class="fw-600">{{ \Carbon\Carbon::parse($booking->package->departure_date)->translatedFormat('d F Y, H:i') }}</div>
            </div>
            <div class="col-sm-6">
                <div class="text-secondary" style="font-size:.8rem;">Jumlah Kursi</div>
                <div class="fw-600">{{ $booking->qty }} kursi</div>
            </div>
        </div>
    </div>

    {{-- Info Pembayaran --}}
    <div class="bp-card p-4 mb-4">
        <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;color:var(--bp-orange);font-size:1.2rem;">
            <i class="bi bi-credit-card me-2"></i>Informasi Pembayaran
        </h5>
        <hr style="border-color:var(--bp-border);">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="text-secondary">Harga Satuan</span>
            <span>Rp {{ number_format($booking->package->price,0,',','.') }}</span>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="text-secondary">Jumlah Kursi</span>
            <span>{{ $booking->qty }} kursi</span>
        </div>
        <hr style="border-color:var(--bp-border);">
        <div class="d-flex justify-content-between align-items-center">
            <span style="font-family:'Barlow Condensed',sans-serif;font-weight:700;">Total</span>
            <span style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.5rem;color:var(--bp-orange);">
                Rp {{ number_format($booking->total_price,0,',','.') }}
            </span>
        </div>

        {{-- Bukti Pembayaran --}}
        @if($booking->bukti_pembayaran)
        <div class="mt-4">
            <div class="text-secondary mb-2" style="font-size:.85rem;">Bukti Pembayaran</div>
            <img src="{{ asset('storage/'.$booking->bukti_pembayaran) }}"
                 alt="Bukti Pembayaran"
                 class="img-fluid rounded" style="max-height:220px;border:2px solid var(--bp-orange);">
        </div>
        @endif
    </div>

    {{-- Upload Bukti Pembayaran (jika pending) --}}
    @if($booking->status === 'pending')
    <div class="bp-card p-4" style="border-color:var(--bp-orange);">
        <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;color:var(--bp-orange);font-size:1.2rem;">
            <i class="bi bi-upload me-2"></i>Upload Bukti Pembayaran
        </h5>
        <p class="text-secondary" style="font-size:.875rem;">
            Selesaikan pembayaran dan upload bukti transfer untuk konfirmasi booking Anda.
        </p>
        <form action="{{ route('bookings.bukti', $booking) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih File (JPG/PNG, maks 2MB)</label>
                <input type="file" name="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                       accept="image/*">
                @error('bukti_pembayaran')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-bp">
                <i class="bi bi-cloud-upload me-2"></i>Upload Bukti
            </button>
        </form>
    </div>
    @endif

    {{-- No ID --}}
    <div class="mt-3 text-secondary text-center" style="font-size:.8rem;">
        Booking ID: #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }} &bull;
        Dibuat: {{ $booking->created_at->translatedFormat('d M Y, H:i') }}
    </div>
</div>
@endsection
