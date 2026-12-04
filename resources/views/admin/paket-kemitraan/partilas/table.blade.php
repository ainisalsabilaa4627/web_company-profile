@forelse ($paketKemitraans as $index => $paket)
    <tr>
        <td class="px-3 text-center">{{ $index + 1 }}</td>

        <td class="text-center">
            @if ($paket->foto)
                <img src="{{ asset($paket->foto) }}"
                     width="65"
                     height="55"
                     class="rounded border"
                     style="object-fit: cover;">
            @else
                -
            @endif
        </td>

        <td class="text-center">
            {{ $paket->brand->nama_brand ?? '-' }}
        </td>

        <td class="text-center">
            <span class="badge rounded-pill"
                  style="background: #fff0e5; color: #F05A2C;">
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
                   class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil-square"></i>
                </a>

                <form action="{{ route('admin.paket-kemitraan.destroy', $paket->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center py-4">
            Paket kemitraan tidak ditemukan.
        </td>
    </tr>
@endforelse