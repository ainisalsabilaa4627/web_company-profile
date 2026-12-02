@extends('layouts.app')

@section('title', 'Katalog Brand | Master Kuliner Indonesia')

@section('content')

<!-- Header Katalog -->
<section class="catalog-header">
    <div class="container">
        <span class="section-label">BRAND CATALOG</span>

        <h1>Katalog Brand Kemitraan MKI</h1>

        <p>
            Temukan pilihan brand kuliner yang sesuai dengan minat dan
            peluang usaha kamu. Pilih brand favoritmu dan kenali pilihan
            paket kemitraannya bersama Master Kuliner Indonesia.
        </p>
    </div>
</section>

<!-- Filter Kategori -->
<div class="category-filter">
    <div class="container">
        <div class="category-list">

            <button type="button"
                    class="category-filter-btn active"
                    data-category="all">
                Semua <span>15</span>
            </button>

            <button type="button"
                    class="category-filter-btn"
                    data-category="Ayam & Olahan Ayam">
                Ayam & Olahan Ayam <span>6</span>
            </button>

            <button type="button"
                    class="category-filter-btn"
                    data-category="Jajanan & Camilan">
                Jajanan & Camilan <span>4</span>
            </button>

            <button type="button"
                    class="category-filter-btn"
                    data-category="Kentang & Snack">
                Kentang & Snack <span>2</span>
            </button>

            <button type="button"
                    class="category-filter-btn"
                    data-category="Minuman">
                Minuman <span>2</span>
            </button>

            <button type="button"
                    class="category-filter-btn"
                    data-category="Roti & Bakery">
                Roti & Bakery <span>1</span>
            </button>

        </div>
    </div>
</div>

<!-- Daftar Brand -->
<section class="catalog-section">
    <div class="container">

        <div class="row g-4" id="brandCatalog">

            @forelse ($brands as $brand)

                <div class="col-12 col-sm-6 col-lg-4 brand-item"
                     data-category="{{ $brand->kategori }}">

                    <div class="brand-card">

                        <a href="{{ route('kemitraan.detail', $brand->slug) }}"
                           class="brand-image-link"
                           aria-label="Lihat detail {{ $brand->nama_brand }}">

                            <div class="brand-image">
                                <img src="{{ asset($brand->foto) }}"
                                     alt="{{ $brand->nama_brand }}"
                                     loading="lazy">

                                <span class="brand-image-category">
                                    {{ $brand->kategori }}
                                </span>
                            </div>

                        </a>

                        <div class="brand-content">

                            <h5>{{ $brand->nama_brand }}</h5>

                            <p class="brand-description">
                                {{ $brand->deskripsi_singkat }}
                            </p>

                            <div class="brand-features">
                                <span>🏪 Booth Usaha</span>
                                <span>🍳 Alat Masak</span>
                                <span>🌾 Bahan Awal</span>
                                <span>📚 Training</span>
                            </div>

                            <div class="brand-actions">

                                <a href="https://wa.me/6289637595976?text={{ rawurlencode('Halo Admin Master Kuliner Indonesia, saya ingin bertanya tentang kemitraan brand ' . $brand->nama_brand) }}"
                                   class="btn-orange1"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    Tanya Info Kemitraan
                                </a>

                                <a href="{{ route('kemitraan.detail', $brand->slug) }}"
                                   class="btn-orange2">
                                    Lihat Detail Kemitraan
                                </a>

                            </div>
                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="empty-state">
                        <h5>Brand belum tersedia</h5>
                        <p>Data brand belum ditemukan di database.</p>
                    </div>
                </div>

            @endforelse

        </div>

        <!-- Pesan Jika Kategori Kosong -->
        <div class="empty-state d-none" id="filterEmpty">
            <h5>Brand tidak ditemukan</h5>
            <p>Belum ada brand dalam kategori ini.</p>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const filterButtons = document.querySelectorAll('.category-filter-btn');
        const brandItems = document.querySelectorAll('.brand-item');
        const filterEmpty = document.getElementById('filterEmpty');

        filterButtons.forEach(function (button) {

            button.addEventListener('click', function () {

                const selectedCategory = this.dataset.category;
                let visibleCount = 0;

                filterButtons.forEach(function (item) {
                    item.classList.remove('active');
                });

                this.classList.add('active');

                brandItems.forEach(function (item) {

                    const brandCategory = item.dataset.category;

                    const isVisible =
                        selectedCategory === 'all' ||
                        brandCategory === selectedCategory;

                    item.classList.toggle('d-none', !isVisible);

                    if (isVisible) {
                        visibleCount++;
                    }

                });

                filterEmpty.classList.toggle('d-none', visibleCount > 0);

            });

        });

    });
</script>
@endpush