@extends('layouts.admin')

@section('title', 'Data Administrator')

@section('page-heading', 'Data Administrator')

@section('content')

<div class="admin-page-heading">
    <div>
        <p class="admin-eyebrow">MANAJEMEN DATA</p>
        <h1>Data Administrator</h1>
        <p>Kelola seluruh akun administrator PT Master Kuliner Indonesia.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.users.pdf') }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Cetak PDF
        </a>

        <a href="{{ route('admin.users.create') }}" class="btn btn-orange">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Administrator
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
    <input
        type="text"
        id="searchInput"
        class="form-control"
        placeholder="Cari nama atau email administrator..."
        autocomplete="off"
    >
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-1">Daftar Administrator</h6>
                <small class="text-secondary">
                    Total {{ $users->total() }} administrator terdaftar
                </small>
            </div>

            <span class="badge rounded-pill" style="background: #fff0e5; color: #F05A2C;">
                Data Administrator
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-3 text-center">No.</th>
                    <th class="text-center">Nama Administrator</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Tanggal Terdaftar</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $index => $user)
                    <tr class="user-row">
                        <td class="px-3 text-center">
                            {{ $users->firstItem() + $index }}
                        </td>

                        <td class="text-center">
                            <span class="fw-semibold text-dark">
                                {{ $user->name }}
                            </span>

                            @if (session('admin_id') == $user->id)
                                <br>
                                <span class="badge bg-success mt-1">
                                    Akun Saya
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            {{ $user->email }}
                        </td>

                        <td class="text-center">
                            {{ $user->created_at->format('d/m/Y') }}
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a
                                    href="{{ route('admin.users.edit', $user->id) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Edit Administrator"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                @if (session('admin_id') != $user->id)
                                    <form
                                        action="{{ route('admin.users.destroy', $user->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus administrator ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Administrator"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        disabled
                                        title="Tidak bisa menghapus akun sendiri"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-secondary"></i>

                            <p class="text-secondary mt-2 mb-0">
                                @if (!empty($search))
                                    Administrator dengan kata kunci "{{ $search }}" tidak ditemukan.
                                @else
                                    Belum ada data administrator.
                                @endif
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white py-3">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.user-row');

        rows.forEach(row => {
            const nama = row.cells[1].innerText.toLowerCase();
            const email = row.cells[2].innerText.toLowerCase();

            row.style.display =
                nama.includes(keyword) || email.includes(keyword) ? '' : 'none';
        });
    });
</script>

@endsection