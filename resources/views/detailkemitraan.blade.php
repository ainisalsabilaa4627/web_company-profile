<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $brand->nama_brand }} | Paket Kemitraan MKI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                <a href="#mengapamki" class="nav-link">Mengapa MKI</a>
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

<section class="detail-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="detail-brand-label">
                    🍃 {{ $brand->nama_brand }} — Peluang Usaha Kuliner
                </span>
                <h1 class="detail-hero-title">
                    Ubah Modal Kecil Jadi
                    <span>Peluang Usaha Menguntungkan!</span>
                </h1>
                <p class="detail-hero-description">
                    {{ $brand->deskripsi_singkat }}
                    Mulai perjalanan bisnis kuliner kamu bersama Master
                    Kuliner Indonesia dengan pilihan paket kemitraan
                    yang dapat disesuaikan dengan kebutuhan.
                </p>
                <div class="detail-hero-buttons">
                    <a href="https://wa.me/6289637595976?text={{ rawurlencode('Halo Admin Master Kuliner Indonesia, saya ingin mendaftar kemitraan brand ' . $brand->nama_brand . '. Mohon informasi lebih lanjut.') }}"
                       class="detail-btn-primary"
                       target="_blank"
                       rel="noopener noreferrer">
                        Daftar Mitra Sekarang
                    </a>
                    <a href="#paket-kemitraan" class="detail-btn-secondary">
                        Lihat Paket Kemitraan
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="detail-hero-image">
                    <img src="{{ asset($brand->foto) }}"
                         alt="{{ $brand->nama_brand }}">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="package-section" id="paket-kemitraan">
    <div class="container">
        <div class="package-heading">
            <span class="section-label">PILIH PAKETMU</span>
            <h2>Pilihan Paket {{ $brand->nama_brand }}</h2>
            <p>
                Pilih paket kemitraan sesuai kebutuhan dan rencana usaha kamu.
            </p>
        </div>
        <div class="row g-4">
            @forelse ($brand->paketKemitraan as $paket)
                @php
                    $namaPaket = strtolower($paket->jenis_paket);
                    $isDCC = $brand->slug === 'd-celup-chicken-crispy';

                    $isPopular = $isDCC
                        ? in_array($namaPaket, ['gold', 'platinum'])
                        : $namaPaket === 'gold';
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="package-card {{ $isPopular ? 'popular' : '' }}">
                        @if ($isPopular)
                            <span class="popular-badge">
                                PALING POPULER
                            </span>
                        @endif
                        <div class="package-photo">
                            <img
                                src="{{ asset($paket->foto) }}"
                                alt="{{ $brand->nama_brand }} Paket {{ $paket->jenis_paket }}"
                                loading="lazy"
                            >
                        </div>
                        <div class="package-body">
                            <h3 class="package-name">
                                Paket {{ $paket->jenis_paket }}
                            </h3>
                            @if ($paket->label_hemat)
                                <span class="saving-label">
                                    {{ $paket->label_hemat }}
                                </span>
                            @endif
                            <div class="old-price">
                                Rp {{ number_format($paket->harga_normal, 0, ',', '.') }}
                            </div>

                            <div class="new-price">
                                Rp {{ number_format($paket->harga_promo, 0, ',', '.') }}
                            </div>

                            <p class="package-desc">
                                {{ $paket->deskripsi_paket }}
                            </p>

                            <ul class="benefit-list">
                                @foreach ($paket->benefit ?? [] as $benefit)
                                    <li>
                                        <span>✓</span>
                                        <span>{{ $benefit }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <a
                                href="https://wa.me/6289637595976?text={{ rawurlencode('Halo Admin Master Kuliner Indonesia, saya tertarik dengan Paket ' . $paket->jenis_paket . ' ' . $brand->nama_brand . '. Mohon informasi lebih lanjut.') }}"
                                class="btn-package"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Ambil Paket Ini
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-package">
                        <h5>Paket belum tersedia</h5>
                        <p>Belum ada data paket untuk brand ini.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<footer class="footer-mki text-center py-3">
    <p class="small mb-0">
        &copy; {{ date('Y') }} Master Kuliner Indonesia
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
