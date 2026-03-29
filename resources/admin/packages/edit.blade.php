@extends('layouts.admin')
@section('title', 'Edit Paket - Admin Bintang Pelangi')
@section('page-title', 'Edit Paket Travel')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.packages.index') }}" class="btn btn-bp-outline btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="bp-card p-4">
            <h5 class="section-title mb-4">Edit: {{ $package->title }}</h5>

            <form action="{{ route('admin.packages.update', $package) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Judul Paket <span style="color:var(--bp-orange);">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $package->title) }}">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kota Asal <span style="color:var(--bp-orange);">*</span></label>
                        <input type="text" name="origin" class="form-control @error('origin') is-invalid @enderror"
                               value="{{ old('origin', $package->origin) }}">
                        @error('origin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kota Tujuan <span style="color:var(--bp-orange);">*</span></label>
                        <input type="text" name="destination" class="form-control @error('destination') is-invalid @enderror"
                               value="{{ old('destination', $package->destination) }}">
                        @error('destination')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Harga per Kursi (Rp) <span style="color:var(--bp-orange);">*</span></label>
                        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price', $package->price) }}" min="0">
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jumlah Kursi <span style="color:var(--bp-orange);">*</span></label>
                        <input type="number" name="seat" class="form-control @error('seat') is-invalid @enderror"
                               value="{{ old('seat', $package->seat) }}" min="1">
                        @error('seat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Tanggal & Waktu Berangkat <span style="color:var(--bp-orange);">*</span></label>
                        <input type="datetime-local" name="departure_date"
                               class="form-control @error('departure_date') is-invalid @enderror"
                               value="{{ old('departure_date', \Carbon\Carbon::parse($package->departure_date)->format('Y-m-d\TH:i')) }}">
                        @error('departure_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                  rows="4">{{ old('description', $package->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Foto Paket</label>
                        @if($package->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$package->image) }}" alt="Foto Paket"
                                 style="max-height:140px;border-radius:6px;border:2px solid var(--bp-orange);">
                            <small class="d-block text-secondary mt-1">Upload baru untuk mengganti.</small>
                        </div>
                        @endif
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                               accept="image/*" onchange="previewImage(this)">
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div id="imgPreview" class="mt-2 d-none">
                            <img id="previewEl" src="" alt="preview" style="max-height:140px;border-radius:6px;border:2px solid var(--bp-orange);">
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                   value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }}
                                   style="accent-color:var(--bp-orange);">
                            <label class="form-check-label" for="is_active">Aktifkan paket ini</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn btn-bp">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-bp-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewEl').src = e.target.result;
            document.getElementById('imgPreview').classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
