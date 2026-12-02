@extends('layouts.app')

@section('title', $produk->nama)

@section('content')

<div class="container py-5">

    <!-- Tombol Kembali -->
    <a href="{{ route('produk.index') }}"
       class="btn btn-outline-secondary mb-4">
        &larr; Kembali ke Produk
    </a>

    <div class="row align-items-center g-5">

        <!-- Gambar Produk -->
        <div class="col-md-6">

            <img
                src="{{ asset($produk->gambar) }}"
                alt="{{ $produk->nama }}"
                class="img-fluid rounded shadow-sm w-100"
                style="max-height: 450px; object-fit: cover;"
            >

        </div>

        <!-- Informasi Produk -->
        <div class="col-md-6">

            <p class="section-label">DETAIL PRODUK</p>

            <h2 class="fw-bold mb-3">
                {{ $produk->nama }}
            </h2>

            <p class="text-secondary">
                {{ $produk->deskripsi }}
            </p>

            <h4 class="text-warning fw-bold my-4">
                Mulai dari Rp
                {{ number_format($produk->harga, 0, ',', '.') }}
            </h4>

            <a
                href="https://wa.me/6289637595976"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-warning px-4"
            >
                Hubungi Kami
            </a>

        </div>

    </div>

</div>

@endsection