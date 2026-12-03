@extends('layouts.admin')

@section('title', 'Data Paket Kemitraan')

@section('page-heading', 'Data Paket Kemitraan')

@section('content')

<!-- Judul Halaman -->
<div class="admin-page-heading">
    <div>
        <p class="admin-eyebrow">MANAJEMEN DATA</p>
        <h1>Data Paket Kemitraan</h1>
        <p>Kelola seluruh paket kemitraan PT Master Kuliner Indonesia.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">

        <!-- Tombol Cetak PDF -->
        <a href="{{ route('admin.paket-kemitraan.pdf') }}"
           class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Cetak PDF
        </a>

        <!-- Tombol Tambah Paket -->
        <a href="{{ route('admin.paket-kemitraan.create') }}"
           class="btn btn-orange">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Paket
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

<!-- Pencarian Paket Kemitraan -->
<div class="mb-3">
    <input
        type="text"
        id="searchInput"
        class="form-control"
        placeholder="Cari nama brand atau jenis paket..."
        autocomplete="off"
    >
</div>

<!-- Tabel Paket Kemitraan -->
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h6 class="fw-bold mb-1">Daftar Paket Kemitraan</h6>

                <small class="text-secondary">
                    Total {{ $paketKemitraans->total() }} paket terdaftar
                </small>
            </div>

            <span class="badge rounded-pill"
                  style="background: #fff0e5; color: #F05A2C;">
                Paket Kemitraan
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
                    <th>Jenis Paket</th>
                    <th>Harga Normal</th>
                    <th>Harga Promo</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="paketTableBody">
                @forelse ($paketKemitraans as $index => $paket)

                    <tr class="paket-row">
                        <!-- Nomor -->
                        <td class="px-3">
                            {{ $paketKemitraans->firstItem() + $index }}
                        </td>

                        <!-- Foto -->
                        <td>
                            @if ($paket->foto)
                                <img src="{{ asset($paket->foto) }}"
                                     alt="{{ $paket->jenis_paket }}"
                                     width="65"
                                     height="55"
                                     class="rounded border"
                                     style="object-fit: cover; background: white;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="width:65px; height:55px;">
                                    <i class="bi bi-image text-secondary"></i>
                                </div>
                            @endif
                        </td>

                        <!-- Nama Brand -->
                        <td>
                            <span class="fw-semibold text-dark">
                                {{ $paket->brand->nama_brand ?? '-' }}
                            </span>
                        </td>

                        <!-- Jenis Paket -->
                        <td>
                            <span class="badge rounded-pill"
                                  style="background: #fff0e5; color: #F05A2C;">
                                {{ $paket->jenis_paket }}
                            </span>
                        </td>

                        <!-- Harga Normal -->
                        <td>
                            Rp {{ number_format($paket->harga_normal, 0, ',', '.') }}
                        </td>

                        <!-- Harga Promo -->
                        <td class="fw-semibold text-success">
                            Rp {{ number_format($paket->harga_promo, 0, ',', '.') }}
                        </td>

                        <!-- Aksi -->
                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                <a href="{{ route('admin.paket-kemitraan.edit', $paket->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit Paket">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.paket-kemitraan.destroy', $paket->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus paket ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Paket">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-secondary"></i>

                            <p class="text-secondary mt-2 mb-0">
                                Belum ada data paket kemitraan.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <!-- Pagination -->
    <div class="card-footer bg-white py-3" id="pagination">
        {{ $paketKemitraans->links('pagination::bootstrap-5') }}
    </div>

</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('paketTableBody');
    const pagination = document.getElementById('pagination');

    const originalRows = tableBody.innerHTML;

    let typingTimer;
    let controller;

    searchInput.addEventListener('input', function () {
        clearTimeout(typingTimer);

        const keyword = this.value.trim();

        if (keyword === '') {
            if (controller) controller.abort();

            tableBody.innerHTML = originalRows;
            pagination.style.display = '';
            return;
        }

        pagination.style.display = 'none';

        typingTimer = setTimeout(async function () {
            if (controller) controller.abort();

            controller = new AbortController();

            try {
                const response = await fetch(
                    `{{ route('admin.paket-kemitraan.index') }}?search=${encodeURIComponent(keyword)}`,
                    {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html'
                        },
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Gagal mengambil data.');
                }

                const html = await response.text();
                tableBody.innerHTML = html;

            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            }
        }, 300);
    });
</script>

@endsection