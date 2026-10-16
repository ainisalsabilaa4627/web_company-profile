<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class DetailKemitraanController extends Controller
{
    public function show($slug)
    {
        $brand = Brand::with('paketKemitraan')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('detailkemitraan', compact('brand'));
    }
}
