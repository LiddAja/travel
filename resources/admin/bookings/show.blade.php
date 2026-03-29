@extends('layouts.admin')
@section('title', 'Detail Booking #' . $booking->id . ' - Admin')
@section('page-title', 'Detail Booking')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-bp-outline btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-4">

    {{-- Kiri: Info --}}
    <div class="col-lg-7">

        {{-- Data Penumpang --}}
        <div class="bp-card p-4 mb-4">
            <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;color:var(--bp-orange);font-size:1.2rem;">
                <i class="bi bi-person-fill me-2"></i>Data Penumpang
            </h5>
            <hr style="border-color:var(--bp-border);">
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="text-secondary" style="font-size:.8rem;">Nama</div>
                    <div class="fw-600">{{ $booking->user->name }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-secondary" style="font-size:.8rem;">Email</div>
                    <div class="fw-600">{{ $booking->user->email }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-secondary" style="font-size:.8rem;">No. HP</div>
                    <div class="fw-600">{{ $booking->user->phone ?? '-' }}</div>
                </div>
            </div>
        </div>

        {{-- Data Paket --}}
        <div class="bp-card p-4 mb-4">
            <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;color:var(--bp-orange);font-size:1.2rem;">
                <i class="bi bi-bus-front me-2"></i>Data Perjalanan
            </h5>
            <hr style="border-color:var(--bp-border);">
            <div class="row g-3">
                <div class="col-12">
                    <div class="text-secondary" style="font-size:.8rem;">Paket</div>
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
                <div class="col-sm-6">
                    <div class="text-secondary" style="font-size:.8rem;">Total Bayar</div>
                    <div style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.3rem;color:var(--bp-orange);">
                        Rp {{ number_format($booking->total_price,0,',','.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Bukti Pembayaran --}}
        @if($booking->bukti_pembayaran)
        <div class="bp-card p-4">
            <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;color:var(--bp-orange);font-size:1.2rem;">
                <i class="bi bi-image me-2"></i>Bukti Pembayaran
            </h5>
            <hr style="border-color:var(--bp-border);">
            <img src="{{ asset('storage/'.$booking->bukti_pembayaran) }}"
                 alt="Bukti Pembayaran"
                 class="img-fluid rounded" style="max-height:280px;border:2px solid var(--bp-orange);">
        </div>
        @else
        <div class="bp-card p-4 text-center text-secondary">
            <i class="bi bi-image" style="font-size:2rem;opacity:.3;"></i>
            <p class="mt-2 mb-0" style="font-size:.875rem;">Belum ada bukti pembayaran diunggah.</p>
        </div>
        @endif
    </div>

    {{-- Kanan: Ubah Status --}}
    <div class="col-lg-5">
        <div class="bp-card p-4" style="position:sticky;top:80px;">
            <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.2rem;">
                Status Booking
            </h5>
            <hr style="border-color:var(--bp-border);">

            <div class="mb-4 text-center">
                <span class="badge {{ $booking->statusBadgeClass() }} px-4 py-2"
                      style="font-size:1rem;border-radius:50px;font-family:'Barlow Condensed',sans-serif;font-weight:700;">
                    {{ $booking->statusLabel() }}
                </span>
            </div>

            <form action="{{ route('admin.bookings.status', $booking) }}" method="POST">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="form-label">Ubah Status</label>
                    <select name="status" class="form-select">
                        @foreach(['pending'=>'Menunggu Pembayaran','dibayar'=>'Sudah Dibayar','dikonfirmasi'=>'Dikonfirmasi','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $val=>$lbl)
                        <option value="{{ $val }}" {{ $booking->status==$val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-bp w-100">
                    <i class="bi bi-arrow-repeat me-2"></i>Update Status
                </button>
            </form>

            <hr style="border-color:var(--bp-border);">
            <div class="text-secondary" style="font-size:.8rem;">
                <div class="d-flex justify-content-between mb-1">
                    <span>Booking ID</span>
                    <span>#{{ str_pad($booking->id,5,'0',STR_PAD_LEFT) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Dibuat</span>
                    <span>{{ $booking->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
