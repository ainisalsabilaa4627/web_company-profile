<?php

namespace App\Http\Controllers\Admin;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\PaketKemitraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PaketKemitraanController extends Controller
{
    // Menampilkan semua data paket kemitraan
    public function index(Request $request)
    {
        $query = PaketKemitraan::with('brand')
            ->orderBy('brand_id')
            ->orderBy('jenis_paket');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('jenis_paket', 'like', "%{$search}%")
                ->orWhereHas('brand', function ($brandQuery) use ($search) {
                    $brandQuery->where('nama_brand', 'like', "%{$search}%");
                });
            });

            // AJAX: tampilkan seluruh hasil pencarian
            if ($request->ajax()) {
                $paketKemitraans = $query->get();

                return view(
                    'admin.paket-kemitraan.partials.table',
                    compact('paketKemitraans')
                );
            }
        }

        // Tampilan biasa: tetap menggunakan pagination
        $paketKemitraans = $query->paginate(10)->withQueryString();

        return view('admin.paket-kemitraan.index', compact('paketKemitraans'));
    }

    // Menampilkan form tambah paket
    public function create()
    {
        $brands = Brand::orderBy('nama_brand')->get();

        return view('admin.paket-kemitraan.create', compact('brands'));
    }

    // Menyimpan paket baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'jenis_paket' => 'required|string|max:100',
            'label_hemat' => 'nullable|string|max:255',
            'harga_normal' => 'required|integer|min:0',
            'harga_promo' => 'required|integer|min:0|lte:harga_normal',
            'deskripsi_paket' => 'required|string',
            'benefit' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'harga_promo.lte' => 'Harga promo tidak boleh lebih besar dari harga normal.',
            'foto.required' => 'Foto paket wajib diunggah.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $validated['benefit'] = $this->formatBenefit($validated['benefit']);
        $validated['foto'] = $this->storeFoto($request);

        PaketKemitraan::create($validated);

        return redirect()
            ->route('admin.paket-kemitraan.index')
            ->with('success', 'Paket kemitraan berhasil ditambahkan.');
    }

    // Menampilkan form edit paket
    public function edit(PaketKemitraan $paketKemitraan)
    {
        $brands = Brand::orderBy('nama_brand')->get();

        return view('admin.paket-kemitraan.edit', compact('paketKemitraan', 'brands'));
    }

    // Memperbarui data paket
    public function update(Request $request, PaketKemitraan $paketKemitraan)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'jenis_paket' => 'required|string|max:100',
            'label_hemat' => 'nullable|string|max:255',
            'harga_normal' => 'required|integer|min:0',
            'harga_promo' => 'required|integer|min:0|lte:harga_normal',
            'deskripsi_paket' => 'required|string',
            'benefit' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'harga_promo.lte' => 'Harga promo tidak boleh lebih besar dari harga normal.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $validated['benefit'] = $this->formatBenefit($validated['benefit']);

        if ($request->hasFile('foto')) {
            $fotoBaru = $this->storeFoto($request);

            $this->deleteUploadedFoto($paketKemitraan->foto);

            $validated['foto'] = $fotoBaru;
        } else {
            unset($validated['foto']);
        }

        $paketKemitraan->update($validated);

        return redirect()
            ->route('admin.paket-kemitraan.index')
            ->with('success', 'Paket kemitraan berhasil diperbarui.');
    }

    // Menghapus paket
    public function destroy(PaketKemitraan $paketKemitraan)
    {
        $this->deleteUploadedFoto($paketKemitraan->foto);

        $paketKemitraan->delete();

        return redirect()
            ->route('admin.paket-kemitraan.index')
            ->with('success', 'Paket kemitraan berhasil dihapus.');
    }

    // Mengubah teks benefit menjadi array
    private function formatBenefit(string $benefit): array
    {
        $items = preg_split('/\r\n|\r|\n/', $benefit) ?: [];

        return array_values(array_filter(array_map('trim', $items)));
    }

    // Menyimpan foto ke folder public
    private function storeFoto(Request $request): string
    {
        $file = $request->file('foto');
        $directory = public_path('images/paket/uploads');

        File::ensureDirectoryExists($directory);

        $filename = 'paket-' . Str::uuid() . '.' . $file->extension();

        $file->move($directory, $filename);

        return 'images/paket/uploads/' . $filename;
    }

    // Menghapus foto yang diunggah melalui halaman admin
    private function deleteUploadedFoto(?string $foto): void
    {
        if (!$foto || !str_starts_with($foto, 'images/paket/uploads/')) {
            return;
        }

        $filename = basename($foto);
        $path = public_path('images/paket/uploads/' . $filename);

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public function exportPdf()
    {
        $paketKemitraans = PaketKemitraan::with('brand')
            ->orderBy('brand_id')
            ->orderBy('jenis_paket')
            ->get();

        $pdf = Pdf::loadView('admin.paket-kemitraan.pdf', [
            'paketKemitraans' => $paketKemitraans
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-paket-kemitraan.pdf');
    }
}