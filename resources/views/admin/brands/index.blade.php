@extends('layouts.admin')

@section('title', 'Data Brand')

@section('page-heading', 'Data Brand')

@section('content')

<div class="admin-page-heading">
    <div>
        <p class="admin-eyebrow">MANAJEMEN DATA</p>
        <h1>Data Brand Kuliner</h1>
        <p>Kelola seluruh brand kuliner PT Master Kuliner Indonesia.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.brands.pdf') }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Cetak PDF
        </a>

        <a href="{{ route('admin.brands.create') }}" class="btn btn-orange">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Brand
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

<form action="{{ route('admin.brands.index') }}" method="GET" id="searchForm">
    <div class="mb-3">
        <input type="text"
               name="search"
               id="searchInput"
               class="form-control"
               placeholder="Cari nama, kategori, atau deskripsi brand..."
               value="{{ $search ?? '' }}"
               autocomplete="off">
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-1">Daftar Brand</h6>
                <small class="text-secondary">
                    Total {{ $brands->total() }} brand terdaftar
                </small>
            </div>

            <span class="badge rounded-pill" style="background: #fff0e5; color: #F05A2C;">
                Data Brand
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
                    <th class="text-center">Kategori</th>
                    <th class="text-center">Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="brandTableBody">
                @forelse ($brands as $index => $brand)
                    <tr class="brand-row">
                        <td class="px-3 text-center">
                            {{ $brands->firstItem() + $index }}
                        </td>

                        <td class="text-center">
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

                        <td class="text-center">
                            <span class="fw-semibold text-dark">
                                {{ $brand->nama_brand }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge rounded-pill" style="background: #fff0e5; color: #F05A2C;">
                                {{ $brand->kategori }}
                            </span>
                        </td>

                        <td style="max-width: 250px;">
                            <small class="text-secondary">
                                {{ \Illuminate\Support\Str::limit($brand->deskripsi_singkat ?? '-', 65) }}
                            </small>
                        </td>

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

    <div class="card-footer bg-white py-3" id="pagination">
        {{ $brands->links('pagination::bootstrap-5') }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('brandTableBody');
    const pagination = document.getElementById('pagination');

    let timer;
    let controller;

    searchInput.addEventListener('input', function () {
        clearTimeout(timer);

        const keyword = this.value.trim();

        if (controller) {
            controller.abort();
        }

        if (keyword === '') {
            window.location.href = "{{ route('admin.brands.index') }}";
            return;
        }

        timer = setTimeout(function () {
            controller = new AbortController();

            fetch("{{ route('admin.brands.index') }}?search=" + encodeURIComponent(keyword), {
                signal: controller.signal
            })
            .then(response => response.text())
            .then(html => {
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
                if (error.name !== 'AbortError') {
                    console.error('Search error:', error);
                }
            });
        }, 300);
    });
});
</script>

@endsection