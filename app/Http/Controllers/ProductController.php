<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $produks = Product::orderBy('nama', 'asc')->get();

        return view('produk.index', compact('produks'));
    }

    // Menampilkan detail produk
    public function show($id)
    {
        $produk = Product::findOrFail($id);

        return view('produk.show', compact('produk'));
    }
}
