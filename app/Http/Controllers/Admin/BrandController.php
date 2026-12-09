<?php

namespace App\Http\Controllers\Admin;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    // Menampilkan daftar brand
    public function index(Request $request)
    {
        $search = $request->search;

        $brands = Brand::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_brand', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%")
                ->orWhere('deskripsi_singkat', 'like', "%{$search}%")
                ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('admin.brands.index', compact('brands', 'search'));
    }

    // Menampilkan form tambah brand
    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_brand' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi_singkat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
        ]);

        $slug = $this->makeUniqueSlug($request->nama_brand);

       $foto = $request->hasFile('foto')
        ? $this->storeFoto($request)
        : null;

        Brand::create([
            'nama_brand' => $request->nama_brand,
            'slug' => $slug,
            'kategori' => $request->kategori,
            'foto' => $foto,
            'deskripsi_singkat' => $request->deskripsi_singkat,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand berhasil ditambahkan.');
    }
    // Menampilkan form edit brand
    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    // Memperbarui data brand
    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'nama_brand' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi_singkat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['slug'] = $this->makeUniqueSlug(
            $validated['nama_brand'],
            $brand->id
        );

        if ($request->hasFile('foto')) {
            $this->deleteUploadedFoto($brand->foto);

            $validated['foto'] = $this->storeFoto($request);
        }

        $brand->update($validated);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand berhasil diperbarui.');
    }

    // Menghapus brand
    public function destroy(Brand $brand)
    {
        // Mencegah paket kemitraan ikut terhapus
        if ($brand->paketKemitraan()->exists()) {
            return back()->with(
                'error',
                'Brand masih memiliki paket kemitraan. Hapus paketnya terlebih dahulu.'
            );
        }

        $this->deleteUploadedFoto($brand->foto);

        $brand->delete();

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand berhasil dihapus.');
    }

    // Mencetak laporan data brand ke PDF
    public function exportPdf()
    {
        $brands = Brand::withCount('paketKemitraan')
            ->orderBy('nama_brand', 'asc')
            ->get();

        $pdf = Pdf::loadView('admin.brands.pdf', [
            'brands' => $brands,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-brand-mki.pdf');
    }

    // Membuat slug unik berdasarkan nama brand
    private function makeUniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($nama) ?: 'brand';
        $slug = $baseSlug;
        $counter = 1;

        while (true) {
            $query = Brand::where('slug', $slug);

            if ($ignoreId !== null) {
                $query->where('id', '!=', $ignoreId);
            }

            if (!$query->exists()) {
                break;
            }

            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    // Menyimpan foto brand
    private function storeFoto(Request $request): string
    {
        $file = $request->file('foto');

        $directory = public_path('images/Brands');

        File::ensureDirectoryExists($directory);

        $filename = 'brand-' . Str::uuid() . '.' . $file->extension();

        $file->move($directory, $filename);

        return 'images/Brands/' . $filename;
    }

    // Menghapus foto yang diunggah melalui dashboard
    private function deleteUploadedFoto(?string $foto): void
    {
        if (!$foto) {
            return;
        }

        $filename = basename($foto);

        // Tidak menghapus gambar bawaan Seeder
        if (!str_starts_with($filename, 'brand-')) {
            return;
        }

        $path = public_path('images/Brands/' . $filename);

        if (File::exists($path)) {
            File::delete($path);
        }
    }
}