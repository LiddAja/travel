@extends('layouts.app')
@section('title', 'Bintang Pelangi Travel - Beranda')

@push('styles')
<style>
.hero {
    min-height: 90vh;
    background: linear-gradient(135deg, #0a0a0a 0%, #1a0a00 50%, #0a0a0a 100%);
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
}
.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 70% 70% at 60% 50%, rgba(255,107,0,0.12) 0%, transparent 70%);
    pointer-events: none;
}
.hero-badge {
    display: inline-block;
    background: var(--bp-orange-dim);
    color: var(--bp-orange);
    border: 1px solid var(--bp-orange);
    border-radius: 50px;
    padding: .25rem 1rem;
    font-size: .85rem;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
}
.hero h1 { font-size: clamp(2.5rem, 6vw, 5rem); line-height: 1.05; }
.hero h1 span { color: var(--bp-orange); }
.hero-stat {
    background: var(--bp-dark-2);
    border: 1px solid var(--bp-border);
    border-radius: 8px;
    padding: 1rem 1.5rem;
    text-align: center;
}
.hero-stat .num {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 800;
    font-size: 2rem;
    color: var(--bp-orange);
}
.hero-stat .lbl { color: var(--bp-gray); font-size: .8rem; }

.feature-icon {
    width: 52px; height: 52px;
    background: var(--bp-orange-dim);
    border: 1px solid var(--bp-orange);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: var(--bp-orange);
    flex-shrink: 0;
}

.price-tag {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 800;
    font-size: 1.4rem;
    color: var(--bp-orange);
}
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="hero-badge"><i class="bi bi-star-fill me-1"></i> Travel Terpercaya</div>
                <h1>PERJALANAN<br><span>NYAMAN</span><br>HARGA BERSAHABAT</h1>
                <p class="text-secondary mt-3 mb-4" style="font-size:1.05rem;max-width:480px;">
                    Pesan tiket travel antar kota dengan mudah, cepat, dan aman. Bintang Pelangi hadir untuk menemani setiap perjalanan Anda.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('packages.index') }}" class="btn btn-bp">
                        <i class="bi bi-search me-2"></i>Lihat Paket
                    </a>
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-bp-outline">
                        Daftar Sekarang
                    </a>
                    @endguest
                </div>

                <div class="row g-3 mt-4">
                    <div class="col-4"><div class="hero-stat"><div class="num">500+</div><div class="lbl">Penumpang</div></div></div>
                    <div class="col-4"><div class="hero-stat"><div class="num">50+</div><div class="lbl">Rute</div></div></div>
                    <div class="col-4"><div class="hero-stat"><div class="num">24/7</div><div class="lbl">Layanan</div></div></div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-flex justify-content-end">
                <div style="font-size:18rem;opacity:.06;line-height:1;user-select:none;">✈</div>
            </div>
        </div>
    </div>
</section>

{{-- KEUNGGULAN --}}
<section class="py-5" style="background:var(--bp-dark);">
    <div class="container">
        <h2 class="section-title mb-4">Kenapa Pilih Kami?</h2>
        <div class="row g-4">
            @foreach([
                ['bi-shield-check','Aman & Terpercaya','Armada terawat dan pengemudi berpengalaman untuk perjalanan Anda.'],
                ['bi-clock-history','Tepat Waktu','Keberangkatan sesuai jadwal, kami menghargai waktu Anda.'],
                ['bi-phone','Booking Online','Pesan kapan saja dan di mana saja melalui website kami.'],
                ['bi-headset','CS 24/7','Tim kami siap membantu perjalanan Anda sepanjang waktu.'],
            ] as [$icon,$title,$desc])
            <div class="col-sm-6 col-lg-3">
                <div class="d-flex gap-3 align-items-start">
                    <div class="feature-icon"><i class="bi {{ $icon }}"></i></div>
                    <div>
                        <h6 class="mb-1 fw-700" style="font-family:'Barlow Condensed',sans-serif;font-size:1.05rem;">{{ $title }}</h6>
                        <p class="text-secondary mb-0" style="font-size:.875rem;">{{ $desc }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PAKET POPULER --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h2 class="section-title mb-0">Paket Tersedia</h2>
            <a href="{{ route('packages.index') }}" class="btn-bp-outline btn" style="font-size:.875rem;">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($packages->isEmpty())
        <div class="text-center py-5 text-secondary">
            <i class="bi bi-inbox" style="font-size:3rem;"></i>
            <p class="mt-2">Belum ada paket tersedia.</p>
        </div>
        @else
        <div class="row g-4">
            @foreach($packages as $pkg)
            <div class="col-md-6 col-lg-4">
                <div class="bp-card h-100 d-flex flex-column">
                    @if($pkg->image)
                        <img src="{{ asset('storage/'.$pkg->image) }}" class="card-img-top" alt="{{ $pkg->title }}">
                    @else
                        <div class="card-img-top d-flex align-items-center justify-content-center" style="background:var(--bp-dark-2);">
                            <i class="bi bi-image" style="font-size:3rem;color:var(--bp-gray);"></i>
                        </div>
                    @endif
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.3rem;">
                            {{ $pkg->title }}
                        </h5>
                        <p class="text-secondary mb-2" style="font-size:.875rem;">
                            <i class="bi bi-geo-alt-fill me-1" style="color:var(--bp-orange);"></i>
                            {{ $pkg->origin }} &rarr; {{ $pkg->destination }}
                        </p>
                        <p class="text-secondary mb-3" style="font-size:.875rem;">
                            <i class="bi bi-calendar-event me-1" style="color:var(--bp-orange);"></i>
                            {{ \Carbon\Carbon::parse($pkg->departure_date)->translatedFormat('d M Y, H:i') }}
                        </p>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <div>
                                <div class="price-tag">Rp {{ number_format($pkg->price,0,',','.') }}</div>
                                <small class="text-secondary">/ kursi &bull; {{ $pkg->seatTersedia() }} tersisa</small>
                            </div>
                            <a href="{{ route('packages.show', $pkg) }}" class="btn btn-bp btn-sm">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- CTA --}}
@guest
<section class="py-5" style="background: linear-gradient(90deg, var(--bp-dark) 0%, #1a0a00 100%);">
    <div class="container text-center">
        <h2 style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:2.5rem;">
            SIAP BERANGKAT?
        </h2>
        <p class="text-secondary mb-4">Daftar sekarang dan dapatkan kemudahan pesan tiket travel online.</p>
        <a href="{{ route('register') }}" class="btn btn-bp">
            <i class="bi bi-person-plus-fill me-2"></i>Buat Akun Gratis
        </a>
    </div>
</section>
@endguest

@endsection
