@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard')

@section('content')

<div class="admin-page-heading">
    <div>
        <p class="admin-eyebrow">OVERVIEW</p>
        <h1>Dashboard</h1>
        <p>
            Selamat datang kembali,
            <strong>{{ session('admin_name') }}</strong>.
        </p>
    </div>

    <div class="admin-date">
        <i class="bi bi-calendar3"></i>
        {{ now()->format('d/m/Y') }}
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="admin-stat-card">
            <div class="admin-stat-icon">
                <i class="bi bi-people"></i>
            </div>

            <div class="admin-stat-info">
                <p>Total Administrator</p>
                <h3>{{ $totalAdmin }}</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-4">
        <div class="admin-stat-card">
            <div class="admin-stat-icon">
                <i class="bi bi-shop"></i>
            </div>

            <div class="admin-stat-info">
                <p>Total Brand</p>
                <h3>{{ $totalBrand }}</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-4">
        <div class="admin-stat-card">
            <div class="admin-stat-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div class="admin-stat-info">
                <p>Total Paket Kemitraan</p>
                <h3>{{ $totalPaket }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="admin-info-card">
            <h6>
                <i class="bi bi-info-circle me-1"></i>
                Informasi Sistem
            </h6>

            <p>
                Selamat datang di halaman Administrator
                PT Master Kuliner Indonesia. Melalui dashboard ini,
                administrator dapat mengelola data brand,
                paket kemitraan, dan produk perusahaan.
            </p>
        </div>
    </div>
</div>

@endsection