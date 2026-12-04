@extends('layouts.admin')

@section('title', 'Data Paket Kemitraan')

@section('page-heading', 'Data Paket Kemitraan')

@section('content')

<div class="admin-page-heading">
    <div>
        <p class="admin-eyebrow">MANAJEMEN DATA</p>
        <h1>Data Paket Kemitraan</h1>
        <p>Kelola seluruh paket kemitraan PT Master Kuliner Indonesia.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.paket-kemitraan.pdf') }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Cetak PDF
        </a>

        <a href="{{ route('admin.paket-kemitraan.create') }}" class="btn btn-orange">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Paket
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show small">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="mb-3">
    <input type="text"
           id="searchInput"
           class="form-control"
           placeholder="Cari nama brand atau jenis paket..."
           autocomplete="off">
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-1">Daftar Paket Kemitraan</h6>
                <small class="text-secondary">
                    Total {{ $paketKemitraans->total() }} paket terdaftar
                </small>
            </div>

            <span class="badge rounded-pill" style="background: #fff0e5; color: #F05A2C;">
                Paket Kemitraan
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-3 text-center">No.</th>
                    <th class="text-center">Foto</th>
                    <th class="text-center">Nama Brand</th>
                    <th class="text-center">Jenis Paket</th>
                    <th class="text-center">Harga Normal</th>
                    <th class="text-center">Harga Promo</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="paketTableBody">
                @forelse ($paketKemitraans as $index => $paket)
                    <tr class="paket-row">
                        <td class="px-3 text-center">
                            {{ $paketKemitraans->firstItem() + $index }}
                        </td>

                        <td class="text-center">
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

                        <td class="text-center">
                            <span class="fw-semibold text-dark">
                                {{ $paket->brand->nama_brand ?? '-' }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge rounded-pill" style="background: #fff0e5; color: #F05A2C;">
                                {{ $paket->jenis_paket }}
                            </span>
                        </td>

                        <td class="text-center">
                            Rp {{ number_format($paket->harga_normal, 0, ',', '.') }}
                        </td>

                        <td class="text-center fw-semibold text-success">
                            Rp {{ number_format($paket->harga_promo, 0, ',', '.') }}
                        </td>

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

                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Paket">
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

    <div class="card-footer bg-white py-3" id="pagination">
        {{ $paketKemitraans->links('pagination::bootstrap-5') }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('paketTableBody');
    const pagination = document.getElementById('pagination');

    let timer;

    searchInput.addEventListener('input', function () {
        clearTimeout(timer);

        const keyword = this.value.trim();

        timer = setTimeout(function () {
            fetch(`{{ route('admin.paket-kemitraan.index') }}?search=${encodeURIComponent(keyword)}`)
                .then(response => response.text())
                .then(html => {
                    if (keyword === '') {
                        window.location.reload();
                        return;
                    }

                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const rows = doc.querySelectorAll('tbody tr');

                    tableBody.innerHTML = '';

                    rows.forEach(row => {
                        tableBody.appendChild(row);
                    });

                    pagination.style.display = 'none';
                })
                .catch(error => {
                    console.error('Search error:', error);
                });
        }, 300);
    });
});
</script>

@endsection