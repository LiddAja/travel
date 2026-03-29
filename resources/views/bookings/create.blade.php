@extends('layouts.app')
@section('title', 'Buat Booking - Bintang Pelangi')

@section('content')
<div class="container py-5" style="max-width:640px;">

    <a href="{{ route('packages.show', $package) }}" class="btn btn-bp-outline btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Paket
    </a>

    <h2 class="section-title mb-4">Form Pemesanan</h2>

    {{-- Ringkasan Paket --}}
    <div class="bp-card p-4 mb-4">
        <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.3rem;color:var(--bp-orange);">
            {{ $package->title }}
        </h5>
        <div class="d-flex flex-wrap gap-3 mt-2 text-secondary" style="font-size:.875rem;">
            <span><i class="bi bi-geo-alt me-1"></i>{{ $package->origin }} → {{ $package->destination }}</span>
            <span><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($package->departure_date)->translatedFormat('d M Y, H:i') }}</span>
            <span><i class="bi bi-people me-1"></i>{{ $package->seatTersedia() }} kursi tersedia</span>
        </div>
        <div class="mt-3" style="font-family:'Barlow Condensed',sans-serif;font-size:1.5rem;font-weight:800;color:var(--bp-orange);">
            Rp {{ number_format($package->price,0,',','.') }} <small class="text-secondary" style="font-size:1rem;">/kursi</small>
        </div>
    </div>

    {{-- Form --}}
    <form action="{{ route('bookings.store', $package) }}" method="POST"
          style="background:var(--bp-dark);border:1px solid var(--bp-border);border-radius:8px;padding:2rem;">
        @csrf

        <div class="mb-4">
            <label class="form-label">Jumlah Kursi</label>
            <input type="number" name="qty" id="qty"
                   class="form-control @error('qty') is-invalid @enderror"
                   min="1" max="{{ $package->seatTersedia() }}"
                   value="{{ old('qty', 1) }}"
                   oninput="hitungTotal()">
            @error('qty')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-secondary">Maks. {{ $package->seatTersedia() }} kursi</small>
        </div>

        {{-- Preview Total --}}
        <div class="p-3 mb-4 rounded" style="background:var(--bp-dark-2);border:1px solid var(--bp-border);">
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-secondary">Total Pembayaran</span>
                <span id="totalHarga" style="font-family:'Barlow Condensed',sans-serif;font-size:1.6rem;font-weight:800;color:var(--bp-orange);">
                    Rp {{ number_format($package->price,0,',','.') }}
                </span>
            </div>
        </div>

        <button type="submit" class="btn btn-bp w-100 py-3">
            <i class="bi bi-check-circle-fill me-2"></i>Konfirmasi Pemesanan
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
const hargaSatuan = {{ $package->price }};
function hitungTotal() {
    const qty = parseInt(document.getElementById('qty').value) || 0;
    const total = qty * hargaSatuan;
    document.getElementById('totalHarga').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
@endpush
