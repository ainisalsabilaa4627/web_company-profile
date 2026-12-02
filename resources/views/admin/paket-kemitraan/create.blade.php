@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Paket Kemitraan</h3>
        <p class="text-muted mb-0">Tambahkan paket kemitraan baru ke database MKI.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.paket-kemitraan.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- Pilih Brand --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Brand</label>
                    <select name="brand_id"
                            class="form-select @error('brand_id') is-invalid @enderror">
                        <option value="">-- Pilih Brand --</option>

                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}"
                                {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->nama_brand }}
                            </option>
                        @endforeach
                    </select>

                    @error('brand_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jenis Paket --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Paket</label>
                    <input type="text"
                           name="jenis_paket"
                           class="form-control @error('jenis_paket') is-invalid @enderror"
                           value="{{ old('jenis_paket') }}"
                           placeholder="Contoh: Silver, Gold, Platinum">

                    @error('jenis_paket')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Label Hemat --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Label Hemat</label>
                    <input type="text"
                           name="label_hemat"
                           class="form-control @error('label_hemat') is-invalid @enderror"
                           value="{{ old('label_hemat') }}"
                           placeholder="Contoh: Hemat Rp2 Juta (opsional)">

                    @error('label_hemat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga Normal</label>
                        <input type="number"
                               name="harga_normal"
                               class="form-control @error('harga_normal') is-invalid @enderror"
                               value="{{ old('harga_normal') }}"
                               min="0"
                               placeholder="Contoh: 13000000">

                        @error('harga_normal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga Promo</label>
                        <input type="number"
                               name="harga_promo"
                               class="form-control @error('harga_promo') is-invalid @enderror"
                               value="{{ old('harga_promo') }}"
                               min="0"
                               placeholder="Contoh: 11000000">

                        @error('harga_promo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Paket</label>
                    <textarea name="deskripsi_paket"
                              rows="4"
                              class="form-control @error('deskripsi_paket') is-invalid @enderror"
                              placeholder="Masukkan deskripsi paket...">{{ old('deskripsi_paket') }}</textarea>

                    @error('deskripsi_paket')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Benefit --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Benefit Paket</label>
                    <textarea name="benefit"
                              rows="5"
                              class="form-control @error('benefit') is-invalid @enderror"
                              placeholder="Masukkan satu benefit per baris&#10;Contoh:&#10;Booth usaha&#10;Bahan baku awal&#10;Pelatihan usaha">{{ old('benefit') }}</textarea>

                    <small class="text-muted">
                        Tulis setiap benefit pada baris yang berbeda.
                    </small>

                    @error('benefit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Foto --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Paket</label>
                    <input type="file"
                           name="foto"
                           class="form-control @error('foto') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-orange">
                        Simpan Paket
                    </button>

                    <a href="{{ route('admin.paket-kemitraan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection