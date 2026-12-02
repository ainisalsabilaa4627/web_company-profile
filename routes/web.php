<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PaketKemitraanController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaketUsahaController;
use App\Http\Controllers\DetailKemitraanController;

// Halaman Beranda
Route::get('/', function () {
    return view('beranda');
});

// Halaman Cara Bergabung
Route::get('/caragabung', function () {
    return view('caragabung');
});

// Halaman Paket Usaha
Route::get('/paket-usaha', [PaketUsahaController::class, 'index'])
    ->name('paketusaha.index');

// Detail Kemitraan
Route::get('/kemitraan/{slug}', [DetailKemitraanController::class, 'show'])
    ->name('kemitraan.detail');


// ===============================
// ROUTE ADMINISTRATOR
// ===============================

// Halaman Login Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->name('admin.login');

// Proses Login Admin
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');

// Halaman yang wajib login

Route::middleware('admin')->prefix('admin')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD Brand
    Route::resource('brands', BrandController::class)
        ->except(['show'])
        ->names([
            'index' => 'admin.brands.index',
            'create' => 'admin.brands.create',
            'store' => 'admin.brands.store',
            'edit' => 'admin.brands.edit',
            'update' => 'admin.brands.update',
            'destroy' => 'admin.brands.destroy',
        ]);

    // CRUD Paket Kemitraan
    Route::resource('paket-kemitraan', PaketKemitraanController::class)
        ->except(['show'])
        ->names([
            'index' => 'admin.paket-kemitraan.index',
            'create' => 'admin.paket-kemitraan.create',
            'store' => 'admin.paket-kemitraan.store',
            'edit' => 'admin.paket-kemitraan.edit',
            'update' => 'admin.paket-kemitraan.update',
            'destroy' => 'admin.paket-kemitraan.destroy',
        ]);

    // Logout Admin
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    Route::resource('users', UserController::class)
    ->except(['show'])
    ->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);

    // Cetak Laporan Brand PDF
    Route::get('/brands/cetak-pdf', [
        BrandController::class,
        'exportPdf'
    ])->name('admin.brands.pdf');

    Route::get('/paket-kemitraan/cetak-pdf',
        [PaketKemitraanController::class, 'exportPdf']
    )->name('admin.paket-kemitraan.pdf');

    Route::get('/users/cetak-pdf', [UserController::class, 'exportPdf'])
    ->name('admin.users.pdf');

});