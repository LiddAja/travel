@extends('layouts.admin')
@section('title', 'Kelola Paket - Admin Bintang Pelangi')
@section('page-title', 'Kelola Paket Travel')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title mb-0">Paket Travel</h2>
    <a href="{{ route('admin.packages.create') }}" class="btn btn-bp">
        <i class="bi bi-plus-lg me-1"></i> Tambah Paket
    </a>
</div>

<div class="bp-card">
    <div class="table-responsive">
        <table class="table table-borderless mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Rute</th>
                    <th>Harga</th>
                    <th>Keberangkatan</th>
                    <th>Kursi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($packages as $pkg)
                <tr>
                    <td class="text-secondary" style="font-size:.8rem;">{{ $loop->iteration }}</td>
                    <td>
                        <div style="font-weight:600;">{{ $pkg->title }}</div>
                    </td>
                    <td>
                        <small class="text-secondary">{{ $pkg->origin }}<br>→ {{ $pkg->destination }}</small>
                    </td>
                    <td style="font-family:'Barlow Condensed',sans-serif;font-weight:700;color:var(--bp-orange);">
                        Rp {{ number_format($pkg->price,0,',','.') }}
                    </td>
                    <td style="font-size:.875rem;">
                        {{ \Carbon\Carbon::parse($pkg->departure_date)->format('d/m/Y H:i') }}
                    </td>
                    <td>
                        <span class="{{ $pkg->seatTersedia() > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $pkg->seatTersedia() }}/{{ $pkg->seat }}
                        </span>
                    </td>
                    <td>
                        @if($pkg->is_active)
                            <span class="badge" style="background:rgba(34,197,94,.2);color:#22c55e;border-radius:50px;">Aktif</span>
                        @else
                            <span class="badge" style="background:rgba(239,68,68,.2);color:#ef4444;border-radius:50px;">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.packages.edit', $pkg) }}"
                               class="btn btn-sm btn-bp-outline"
                               title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.packages.destroy', $pkg) }}" method="POST"
                                  onsubmit="return confirm('Hapus paket ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm" style="background:rgba(239,68,68,.15);color:#ef4444;border:1px solid #ef4444;" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-secondary py-5">
                        <i class="bi bi-inbox" style="font-size:2rem;opacity:.4;display:block;margin-bottom:.5rem;"></i>
                        Belum ada paket. <a href="{{ route('admin.packages.create') }}" style="color:var(--bp-orange);">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($packages->hasPages())
    <div class="p-4 border-top" style="border-color:var(--bp-border)!important;">
        {{ $packages->links() }}
    </div>
    @endif
</div>
@endsection
