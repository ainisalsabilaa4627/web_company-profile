<form action="{{ $action }}" method="POST" enctype="multipart/form-data">

    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                Informasi Brand
            </h6>
        </div>

        <div class="card-body p-4">

            <!-- Nama Brand -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Nama Brand <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama_brand"
                       class="form-control @error('nama_brand') is-invalid @enderror"
                       value="{{ old('nama_brand', $brand->nama_brand ?? '') }}"
                       placeholder="Contoh: D'Celup Chicken Crispy"
                       required>

                @error('nama_brand')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <!-- Kategori -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Kategori <span class="text-danger">*</span>
                </label>

                <select name="kategori"
                        class="form-select @error('kategori') is-invalid @enderror"
                        required>

                    <option value="">Pilih Kategori</option>

                    @foreach ([
                        'Ayam & Olahan Ayam',
                        'Jajanan & Camilan',
                        'Minuman',
                        'Roti & Bakery',
                        'Kentang & Snack'
                    ] as $kategori)

                        <option value="{{ $kategori }}"
                            {{ old('kategori', $brand->kategori ?? '') == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>

                    @endforeach

                </select>

                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <!-- Foto Brand -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Foto Brand
                </label>

                @if (!empty($brand?->foto))
                    <div class="mb-2">

                        <img src="{{ asset($brand->foto) }}"
                             alt="{{ $brand->nama_brand }}"
                             width="120"
                             class="rounded border p-2"
                             style="object-fit: contain;">

                        <div class="small text-secondary mt-1">
                            Foto saat ini
                        </div>

                    </div>
                @endif

                <input type="file"
                       name="foto"
                       class="form-control @error('foto') is-invalid @enderror"
                       accept="image/jpeg,image/png,image/jpg,image/webp">

                <small class="text-secondary">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti foto.
                </small>

                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <!-- Deskripsi Singkat -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Deskripsi Singkat
                </label>

                <textarea name="deskripsi_singkat"
                          rows="3"
                          class="form-control @error('deskripsi_singkat') is-invalid @enderror"
                          placeholder="Masukkan deskripsi singkat brand">{{ old('deskripsi_singkat', $brand->deskripsi_singkat ?? '') }}</textarea>

                @error('deskripsi_singkat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <!-- Deskripsi Lengkap -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Deskripsi Lengkap
                </label>

                <textarea name="deskripsi"
                          rows="5"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          placeholder="Masukkan deskripsi lengkap brand">{{ old('deskripsi', $brand->deskripsi ?? '') }}</textarea>

                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

        </div>

        <!-- Tombol -->
        <div class="card-footer bg-white p-3">

            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('admin.brands.index') }}"
                   class="btn btn-outline-secondary">

                    Batal

                </a>

                <button type="submit" class="btn btn-orange">

                    <i class="bi bi-save me-1"></i>
                    {{ $buttonText }}

                </button>

            </div>

        </div>

    </div>

</form>