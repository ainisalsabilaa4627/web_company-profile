
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Brand | Master Kuliner Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a href="/" class="navbar-brand">
                <img src="{{ asset('images/logomki.png') }}"
                    alt="Logo Master Kuliner" height="45">
            </a>
            <div class="navbar-nav mx-auto">
                <a href="/" class="nav-link">Beranda</a>
                <a href="/#mengapamki" class="nav-link">Mengapa MKI</a>
                <a href="{{ url('/paket-usaha') }}" class="nav-link">Paket Usaha</a>
                <a href="{{ url('/caragabung') }}" class="nav-link">Cara Bergabung</a>
            </div>
            <a href="https://wa.me/6289637595976?text=Halo%20Admin%20Master%20Kuliner%20Indonesia%2C%20saya%20ingin%20konsultasi%20kemitraan."
                class="btn btn-orange"
                target="_blank"
                rel="noopener noreferrer">
                    Hubungi Kami
            </a>
        </div>
    </nav>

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
            <div class="empty-state d-none" id="filterEmpty">
                <h5>Brand tidak ditemukan</h5>
                <p>Belum ada brand dalam kategori ini.</p>
            </div>
        </div>
    </section>

    <footer class="footer-mki text-center py-3">
        <p class="small mb-0">
            &copy; {{ date('Y') }} Master Kuliner Indonesia
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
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
</body>
</html>
