@extends('layouts.app')
@section('title', 'Daftar Paket Travel - Bintang Pelangi')

@section('content')
<div class="container py-5">

    {{-- HEADER --}}
    <div class="mb-4">
        <h1 class="section-title">Paket Travel</h1>
        <p class="text-secondary">Temukan rute perjalanan yang sesuai dengan tujuan Anda.</p>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('packages.index') }}" class="row g-2 mb-5">
        <div class="col-md-7">
            <input type="text" name="search" class="form-control" placeholder="Cari paket, asal, atau tujuan..."
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <input type="text" name="origin" class="form-control" placeholder="Kota asal..."
                   value="{{ request('origin') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-bp w-100"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
    </form>

    {{-- RESULTS --}}
    @if($packages->isEmpty())
    <div class="text-center py-5 text-secondary">
        <i class="bi bi-search" style="font-size:3rem;opacity:.4;"></i>
        <p class="mt-3">Tidak ada paket ditemukan.</p>
        <a href="{{ route('packages.index') }}" class="btn btn-bp-outline mt-2">Reset Pencarian</a>
    </div>
    @else
    <div class="row g-4">
        @foreach($packages as $pkg)
        <div class="col-md-6 col-lg-4">
            <div class="bp-card h-100 d-flex flex-column">
                @if($pkg->image)
                    <img src="{{ asset('storage/'.$pkg->image) }}" class="card-img-top"
                         alt="{{ $pkg->title }}" style="height:190px;object-fit:cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center" style="height:190px;background:var(--bp-dark-2);">
                        <i class="bi bi-bus-front" style="font-size:3.5rem;color:var(--bp-gray);"></i>
                    </div>
                @endif
                <div class="p-4 flex-grow-1 d-flex flex-column">
                    <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.25rem;">
                        {{ $pkg->title }}
                    </h5>

                    <div class="d-flex flex-column gap-1 mb-3">
                        <small class="text-secondary">
                            <i class="bi bi-geo-alt me-1" style="color:var(--bp-orange);"></i>
                            <strong style="color:var(--bp-white);">{{ $pkg->origin }}</strong>
                            <i class="bi bi-arrow-right mx-1"></i>
                            <strong style="color:var(--bp-white);">{{ $pkg->destination }}</strong>
                        </small>
                        <small class="text-secondary">
                            <i class="bi bi-calendar3 me-1" style="color:var(--bp-orange);"></i>
                            {{ \Carbon\Carbon::parse($pkg->departure_date)->translatedFormat('d M Y') }}
                            <span class="ms-2">
                                <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($pkg->departure_date)->format('H:i') }}
                            </span>
                        </small>
                        <small>
                            <i class="bi bi-people me-1" style="color:var(--bp-orange);"></i>
                            <span class="{{ $pkg->seatTersedia() > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $pkg->seatTersedia() }} kursi tersisa
                            </span>
                        </small>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-auto">
                        <div>
                            <div style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.35rem;color:var(--bp-orange);">
                                Rp {{ number_format($pkg->price,0,',','.') }}
                            </div>
                            <small class="text-secondary">per kursi</small>
                        </div>
                        <a href="{{ route('packages.show', $pkg) }}" class="btn btn-bp btn-sm">
                            Pesan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $packages->links() }}
    </div>
    @endif
</div>
@endsection
