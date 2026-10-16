<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Bergabung - Master Kuliner Indonesia</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a href="/" class="navbar-brand">
                <img src="{{ asset('images/logomki.png') }}"
                     alt="Logo Master Kuliner"
                     height="45">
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

    <section id="caragabung" class="cara-gabung py-5">
        <div class="container">
            <div class="text-center mb-5">
                <p class="judul-cara-gabung">
                    Langkah Mudah Memulai Bisnis Bersama MKI
                </p>
                <p class="section-description">
                    Proses bergabung yang transparan dan dibantu sepenuhnya
                    oleh tim konsultan kami.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="langkah-card h-100">
                        <div class="nomor-langkah nomor-marun">1</div>
                        <h5>Pilih Paket Usaha</h5>
                        <p class="deskripsi-langkah">
                            Tentukan pilihan menu kuliner dan jenis
                            booth/outlet yang sesuai dengan anggaran
                            modal Anda.
                        </p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="langkah-card h-100">
                        <div class="nomor-langkah nomor-oranye">2</div>
                        <h5>Konsultasi Bisnis</h5>
                        <p class="deskripsi-langkah">
                            Hubungi admin via WhatsApp untuk memverifikasi
                            ketersediaan slot kota dan pendaftaran kemitraan.
                        </p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="langkah-card h-100">
                        <div class="nomor-langkah nomor-marun">3</div>
                        <h5>Pelatihan &amp; Pengiriman</h5>
                        <p class="deskripsi-langkah">
                            Tim Chef kami akan memberikan training memasak
                            intensif dan mengirim paket perlengkapan
                            ke alamat Anda.
                        </p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="langkah-card h-100">
                        <div class="nomor-langkah nomor-oranye">4</div>
                        <h5>Mulai Berjualan!</h5>
                        <p class="deskripsi-langkah">
                            Gerai Anda resmi dibuka, dan 100% keuntungan
                            harian langsung masuk ke rekening pribadi Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
<!-- Panah Animasi -->
<div class="panah-konsultasi">
    <span></span>
</div>

    <!-- Tombol Konsultasi -->
    <div class="konsultasi-wrapper text-center">
        <a href="https://wa.me/6289637595976?text=Halo%20Admin%20Master%20Kuliner%20Indonesia%2C%20saya%20ingin%20konsultasi%20kemitraan."
        class="btn-konsultasi"
        target="_blank"
        rel="noopener noreferrer">
            KONSULTASI GRATIS DENGAN TIM KAMI DISINI!
        </a>
    </div>

    <!-- Footer -->
    <footer class="footer-mki text-center py-3">
        <p class="small mb-0">
            &copy; {{ date('Y') }} Master Kuliner Indonesia
        </p>
    </footer>

</body>
</html>
