@extends('layouts.admin')
@section('title', 'Kelola Booking - Admin Bintang Pelangi')
@section('page-title', 'Kelola Booking')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="section-title mb-0">Semua Booking</h2>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Cari nama atau email penumpang..."
               value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            @foreach(['pending'=>'Pending','dibayar'=>'Sudah Dibayar','dikonfirmasi'=>'Dikonfirmasi','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $val=>$lbl)
            <option value="{{ $val }}" {{ request('status')==$val ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-bp w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
    </div>
    @if(request()->hasAny(['search','status']))
    <div class="col-md-2">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-bp-outline w-100">Reset</a>
    </div>
    @endif
</form>

<div class="bp-card">
    <div class="table-responsive">
        <table class="table table-borderless mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Penumpang</th>
                    <th>Paket</th>
                    <th>Kursi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                <tr>
                    <td class="text-secondary" style="font-size:.8rem;">#{{ str_pad($b->id,5,'0',STR_PAD_LEFT) }}</td>
                    <td>
                        <div style="font-weight:600;">{{ $b->user->name }}</div>
                        <small class="text-secondary">{{ $b->user->email }}</small>
                    </td>
                    <td>
                        <div style="font-size:.875rem;">{{ $b->package->title }}</div>
                        <small class="text-secondary">{{ $b->package->origin }} → {{ $b->package->destination }}</small>
                    </td>
                    <td class="text-center">{{ $b->qty }}</td>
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
                    <td colspan="8" class="text-center text-secondary py-5">
                        <i class="bi bi-journal-x" style="font-size:2rem;opacity:.4;display:block;margin-bottom:.5rem;"></i>
                        Tidak ada data booking.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
    <div class="p-4 border-top" style="border-color:var(--bp-border)!important;">
        {{ $bookings->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
