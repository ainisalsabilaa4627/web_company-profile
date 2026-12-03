@forelse ($paketKemitraans as $index => $paket)
    <tr>
        <td class="px-3">{{ $index + 1 }}</td>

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

        <td>
            <span class="fw-semibold text-dark">
                {{ $paket->brand->nama_brand ?? '-' }}
            </span>
        </td>

        <td>
            <span class="badge rounded-pill"
                  style="background: #fff0e5; color: #F05A2C;">
                {{ $paket->jenis_paket }}
            </span>
        </td>

        <td>
            Rp {{ number_format($paket->harga_normal, 0, ',', '.') }}
        </td>

        <td class="fw-semibold text-success">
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
                Paket kemitraan tidak ditemukan.
            </p>
        </td>
    </tr>
@endforelse