@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Paket Kemitraan</h4>
            <p class="text-muted mb-0">Ubah informasi paket kemitraan.</p>
        </div>

        <a href="{{ route('admin.paket-kemitraan.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.paket-kemitraan.update', $paketKemitraan->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Pilih Brand --}}
                <div class="mb-3">
                    <label class="form-label">Brand</label>
                    <select name="brand_id"
                            class="form-select @error('brand_id') is-invalid @enderror">
                        <option value="">-- Pilih Brand --</option>

                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}"
                                {{ old('brand_id', $paketKemitraan->brand_id) == $brand->id ? 'selected' : '' }}>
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
                    <label class="form-label">Jenis Paket</label>
                    <input type="text"
                           name="jenis_paket"
                           class="form-control @error('jenis_paket') is-invalid @enderror"
                           value="{{ old('jenis_paket', $paketKemitraan->jenis_paket) }}"
                           placeholder="Contoh: Silver, Gold, Platinum">
                    @error('jenis_paket')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Label Hemat --}}
                <div class="mb-3">
                    <label class="form-label">Label Hemat</label>
                    <input type="text"
                           name="label_hemat"
                           class="form-control @error('label_hemat') is-invalid @enderror"
                           value="{{ old('label_hemat', $paketKemitraan->label_hemat) }}"
                           placeholder="Contoh: Hemat 2 Juta">
                    @error('label_hemat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga Normal --}}
                <div class="mb-3">
                    <label class="form-label">Harga Normal</label>
                    <input type="number"
                           name="harga_normal"
                           class="form-control @error('harga_normal') is-invalid @enderror"
                           value="{{ old('harga_normal', $paketKemitraan->harga_normal) }}"
                           min="0">
                    @error('harga_normal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga Promo --}}
                <div class="mb-3">
                    <label class="form-label">Harga Promo</label>
                    <input type="number"
                           name="harga_promo"
                           class="form-control @error('harga_promo') is-invalid @enderror"
                           value="{{ old('harga_promo', $paketKemitraan->harga_promo) }}"
                           min="0">
                    @error('harga_promo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label">Deskripsi Paket</label>
                    <textarea name="deskripsi_paket"
                              rows="4"
                              class="form-control @error('deskripsi_paket') is-invalid @enderror"
                              placeholder="Masukkan deskripsi paket">{{ old('deskripsi_paket', $paketKemitraan->deskripsi_paket) }}</textarea>
                    @error('deskripsi_paket')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Benefit --}}
                <div class="mb-3">
                    <label class="form-label">Benefit Paket</label>
                    <textarea name="benefit"
                              rows="5"
                              class="form-control @error('benefit') is-invalid @enderror"
                              placeholder="Masukkan satu benefit pada setiap baris">{{ old('benefit', is_array($paketKemitraan->benefit) ? implode("\n", $paketKemitraan->benefit) : '') }}</textarea>
                    <small class="text-muted">Tulis satu benefit pada setiap baris.</small>
                    @error('benefit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Foto Saat Ini --}}
                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label>
                    <div>
                        <img src="{{ asset($paketKemitraan->foto) }}"
                             alt="Foto Paket"
                             style="width: 150px; height: 110px; object-fit: cover;"
                             class="rounded border">
                    </div>
                </div>

                {{-- Upload Foto Baru --}}
                <div class="mb-4">
                    <label class="form-label">Ganti Foto Paket (Opsional)</label>
                    <input type="file"
                           name="foto"
                           class="form-control @error('foto') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.</small>
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.paket-kemitraan.index') }}"
                   class="btn btn-light">
                    Batal
                </a>

            </form>
        </div>
    </div>
</div>
@endsection