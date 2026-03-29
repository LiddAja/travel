@extends('layouts.admin')
@section('title', 'Dashboard Admin - Bintang Pelangi')
@section('page-title', 'Dashboard')

@section('content')

{{-- STAT CARDS --}}
<div class="row g-4 mb-5">
    @php
    $cards = [
        ['icon'=>'bi-bus-front',       'bg'=>'var(--bp-orange-dim)', 'color'=>'var(--bp-orange)', 'num'=>$stats['total_packages'],   'lbl'=>'Total Paket'],
        ['icon'=>'bi-journal-text',     'bg'=>'rgba(59,130,246,.15)', 'color'=>'#3b82f6',          'num'=>$stats['total_bookings'],    'lbl'=>'Total Booking'],
        ['icon'=>'bi-people-fill',      'bg'=>'rgba(34,197,94,.15)',  'color'=>'#22c55e',          'num'=>$stats['total_users'],       'lbl'=>'Total Penumpang'],
        ['icon'=>'bi-currency-dollar',  'bg'=>'rgba(245,158,11,.15)', 'color'=>'#f59e0b',          'num'=>'Rp '.number_format($stats['total_pendapatan'],0,',','.'), 'lbl'=>'Total Pendapatan'],
    ];
    @endphp

    @foreach($cards as $c)
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:{{ $c['bg'] }};color:{{ $c['color'] }};">
                <i class="bi {{ $c['icon'] }}"></i>
            </div>
            <div class="stat-num" style="color:{{ $c['color'] }};">{{ $c['num'] }}</div>
            <div class="stat-lbl">{{ $c['lbl'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- STATUS BOOKING --}}
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="bp-card p-4 h-100">
            <h5 class="section-title mb-4">Status Booking</h5>
            <div class="d-flex flex-column gap-3">
                @php
                $statusList = [
                    ['label'=>'Menunggu Pembayaran', 'key'=>'pending',      'color'=>'#f59e0b', 'icon'=>'bi-hourglass-split'],
                    ['label'=>'Dikonfirmasi',         'key'=>'dikonfirmasi', 'color'=>'var(--bp-orange)', 'icon'=>'bi-check2-circle'],
                ];
                @endphp
                @foreach($statusList as $s)
                <div class="d-flex align-items-center justify-content-between p-3 rounded"
                     style="background:var(--bp-dark-2);border:1px solid var(--bp-border);">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi {{ $s['icon'] }}" style="color:{{ $s['color'] }};font-size:1.2rem;"></i>
                        <span style="font-family:'Barlow Condensed',sans-serif;font-weight:700;">{{ $s['label'] }}</span>
                    </div>
                    <span style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.5rem;color:{{ $s['color'] }};">
                        {{ $stats[$s['key']] }}
                    </span>
                </div>
                @endforeach
            </div>
            <div class="mt-3">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-bp w-100">
                    <i class="bi bi-list-ul me-2"></i>Kelola Semua Booking
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="bp-card p-4 h-100">
            <h5 class="section-title mb-4">Aksi Cepat</h5>
            <div class="d-flex flex-column gap-3">
                <a href="{{ route('admin.packages.create') }}" class="btn btn-bp d-flex align-items-center gap-2 py-3">
                    <i class="bi bi-plus-circle-fill fs-5"></i>
                    Tambah Paket Travel Baru
                </a>
                <a href="{{ route('admin.packages.index') }}" class="btn btn-bp-outline d-flex align-items-center gap-2 py-3">
                    <i class="bi bi-pencil-square fs-5"></i>
                    Kelola Paket Travel
                </a>
                <a href="{{ route('admin.bookings.index') }}?status=pending" class="d-flex align-items-center justify-content-between p-3 rounded text-decoration-none"
                   style="background:var(--bp-dark-2);border:1px solid var(--bp-border);color:var(--bp-white);">
                    <span><i class="bi bi-bell-fill me-2" style="color:#f59e0b;"></i>Booking Pending</span>
                    @if($stats['pending'] > 0)
                    <span class="badge rounded-pill" style="background:#f59e0b;color:#000;">{{ $stats['pending'] }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</div>

{{-- RECENT BOOKINGS --}}
<div class="bp-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="section-title mb-0">Booking Terbaru</h5>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-bp-outline btn-sm">Lihat Semua</a>
    </div>

    <div class="table-responsive">
        <table class="table table-borderless mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Penumpang</th>
                    <th>Paket</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBookings as $b)
                <tr>
                    <td class="text-secondary" style="font-size:.8rem;">{{ str_pad($b->id,5,'0',STR_PAD_LEFT) }}</td>
                    <td>
                        <div style="font-weight:600;">{{ $b->user->name }}</div>
                        <small class="text-secondary">{{ $b->user->email }}</small>
                    </td>
                    <td>
                        <div>{{ $b->package->title }}</div>
                        <small class="text-secondary">{{ $b->package->origin }} → {{ $b->package->destination }}</small>
                    </td>
                    <td style="font-family:'Barlow Condensed',sans-serif;font-weight:700;color:var(--bp-orange);">
                        Rp {{ number_format($b->total_price,0,',','.') }}
                    </td>
                    <td>
                        <span class="badge {{ $b->statusBadgeClass() }} px-2 py-1" style="border-radius:50px;font-size:.78rem;">
                            {{ $b->statusLabel() }}
                        </span>
                    </td>
                    <td class="text-secondary" style="font-size:.8rem;">{{ $b->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-bp-outline">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-secondary py-4">Belum ada booking.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
