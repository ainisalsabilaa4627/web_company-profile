@extends('layouts.admin')

@section('title', 'Data Brand')

@section('page-heading', 'Data Brand')

@section('content')

<!-- Judul Halaman -->
<div class="admin-page-heading">

    <div>
        <p class="admin-eyebrow">MANAJEMEN DATA</p>
        <h1>Data Brand Kuliner</h1>
        <p>Kelola seluruh brand kuliner PT Master Kuliner Indonesia.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">

    <!-- Tombol Cetak PDF -->
    <a href="{{ route('admin.brands.pdf') }}"
       class="btn btn-outline-danger">
        <i class="bi bi-file-earmark-pdf me-1"></i>
        Cetak PDF
    </a>

    <!-- Tombol Tambah Brand -->
    <a href="{{ route('admin.brands.create') }}"
       class="btn btn-orange">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah Brand
    </a>

</div>
</div>

<!-- Notifikasi Berhasil -->
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small">
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Notifikasi Error -->
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show small">
        {{ session('error') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Pencarian Brand -->
<div class="mb-3">
    <input
        type="text"
        id="searchInput"
        class="form-control"
        placeholder="Cari nama, kategori, atau deskripsi brand..."
        autocomplete="off"
    >
</div>

<!-- Tabel Brand -->
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h6 class="fw-bold mb-1">
                    Daftar Brand
                </h6>

                <small class="text-secondary">
                    Total {{ $brands->total() }} brand terdaftar
                </small>
            </div>

            <span class="badge rounded-pill"
                  style="background: #fff0e5; color: #F05A2C;">
                Data Brand
            </span>

        </div>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>
                    <th class="px-3">No.</th>
                    <th>Foto</th>
                    <th>Nama Brand</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($brands as $index => $brand)

                    <tr class="brand-row">

                        <!-- Nomor -->
                        <td class="px-3">
                            {{ $brands->firstItem() + $index }}
                        </td>

                        <!-- Foto -->
                        <td>
                            @if ($brand->foto)
                                <img src="{{ asset($brand->foto) }}"
                                     alt="{{ $brand->nama_brand }}"
                                     width="55"
                                     height="55"
                                     class="rounded border"
                                     style="object-fit: contain; background: white;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="width:55px; height:55px;">
                                    <i class="bi bi-image text-secondary"></i>
                                </div>
                            @endif
                        </td>

                        <!-- Nama -->
                        <td>
                            <span class="fw-semibold text-dark">
                                {{ $brand->nama_brand }}
                            </span>

                            <br>
                        </td>

                        <!-- Kategori -->
                        <td>
                            <span class="badge rounded-pill"
                                  style="background: #fff0e5; color: #F05A2C;">
                                {{ $brand->kategori }}
                            </span>
                        </td>

                        <!-- Deskripsi -->
                        <td style="max-width: 250px;">
                            <small class="text-secondary">
                                {{ \Illuminate\Support\Str::limit($brand->deskripsi_singkat ?? '-', 65) }}
                            </small>
                        </td>

                        <!-- Aksi -->
                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                <a href="{{ route('admin.brands.edit', $brand->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit Brand">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form action="{{ route('admin.brands.destroy', $brand->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus brand ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Brand">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-5">

                            <i class="bi bi-inbox fs-1 text-secondary"></i>

                            <p class="text-secondary mt-2 mb-0">
                                Belum ada data brand.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="card-footer bg-white py-3">

        {{ $brands->links('pagination::bootstrap-5') }}

    </div>

</div>

<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.brand-row');

        rows.forEach(row => {
            const nama = row.cells[2].innerText.toLowerCase();
            const kategori = row.cells[3].innerText.toLowerCase();
            const deskripsi = row.cells[4].innerText.toLowerCase();

            row.style.display =
                nama.includes(keyword) ||
                kategori.includes(keyword) ||
                deskripsi.includes(keyword) ? '' : 'none';
        });
    });
</script>

@endsection
