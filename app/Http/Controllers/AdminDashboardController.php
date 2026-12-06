<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Brand;
use App\Models\PaketKemitraan;
use App\Models\Product;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\CompanyProfile;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalAdmin = User::where('is_admin', true)->count();

        $totalBrand = Brand::count();

        $totalPaket = PaketKemitraan::count();


        return view('admin.dashboard', compact(
            'totalAdmin',
            'totalBrand',
            'totalPaket'
        ));
    }
}
