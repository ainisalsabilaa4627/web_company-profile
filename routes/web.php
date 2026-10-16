<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PaketUsahaController;
use App\Http\Controllers\DetailKemitraanController;

Route::get('/', function () {
    return view('beranda');
});

Route::get('/caragabung', function () {
    return view('caragabung');
});

Route::get('/paket-usaha', [PaketUsahaController::class, 'index'])
    ->name('paketusaha.index');

Route::get('/kemitraan/{slug}', [DetailKemitraanController::class, 'show'])
    ->name('kemitraan.detail');
