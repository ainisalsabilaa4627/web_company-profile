<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class PaketUsahaController extends Controller
{
    public function index()
    {
        $brands = Brand::with('paketKemitraan')
            ->orderBy('nama_brand')
            ->get();

        return view('paketusaha', compact('brands'));
    }
}
