@extends('layouts.app')

@section('title', 'Produk Kami')

@section('content')

<div class="container py-5">

    <!-- Judul Halaman -->
    <div class="text-center mb-5">
        <p class="section-label">PRODUK KAMI</p>

        <h2 class="section-title">
            Pilihan Produk Master Kuliner Indonesia
        </h2>

        <p class="section-description">
            Temukan produk kuliner unggulan dari PT Master Kuliner Indonesia.
        </p>
    </div>

    <!-- Daftar Produk -->
    <div class="row g-4">

        @forelse ($produks as $produk)

            <div class="col-md-4 col-sm-6">

                <div class="card h-100 shadow-sm border-0">

                    <!-- Gambar Produk -->
                    <img
                        src="{{ asset($produk->gambar) }}"
                        class="card-img-top"
                        alt="{{ $produk->nama }}"
                        style="height: 230px; object-fit: cover;"
                    >

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title fw-bold">
                            {{ $produk->nama }}
                        </h5>

                        <p class="card-text text-secondary">
                            {{ $produk->deskripsi }}
                        </p>

                        <div class="mt-auto">

                            <p class="fw-bold text-warning mb-3">
                                Mulai dari Rp
                                {{ number_format($produk->harga, 0, ',', '.') }}
                            </p>

                            <a
                                href="{{ route('produk.show', $produk->id) }}"
                                class="btn btn-warning w-100"
                            >
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center">
                <p class="text-secondary">
                    Belum ada produk yang tersedia.
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection
