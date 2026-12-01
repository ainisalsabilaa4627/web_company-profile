
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Kuliner Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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

    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <div class="company-label">
                        PT. MASTER KULINER INDONESIA
                    </div>
                    <h1>Kemitraan Bisnis Kuliner <span>Tanpa Biaya Franchise & Siap Jualan!</span></h1>
                    <p class="text-secondary my-4">
                        Miliki bisnis kuliner viral yang terbukti laris dan mudah dijalankan. Investasi 
                        sangat terjangkau, lengkap dengan peralatan usaha, bahan baku awal, serta pelatihan 
                        memasak langsung oleh Chef berpengalaman.
                    </p>
                    <div class="button-group">
                        <a href="https://wa.me/6289637595976?text=Halo%20Admin%20Master%20Kuliner%20Indonesia%2C%20saya%20ingin%20konsultasi%20kemitraan."
                            class="btn btn-orange11"
                            target="_blank"
                            rel="noopener noreferrer">
                            Konsultasi Kemitraan Gratis
                        </a>

                        <a href="{{ url('/paket-usaha') }}" class="btn btn-orange22">
                            Lihat Pilihan Paket
                        </a>
                    </div>
                </div>

                <div class="col-md-5 offset-md-1">
                    <img src="{{ asset('images/MKI.png') }}" alt="Cover">
                </div>
            </div>
        </div>
    </section>

    
    <section class="container py-5">

    <div class="text-center mb-5">
        <p class="section-label">TANTANGAN BISNIS</p>
        <h2 class="section-title">
            Mengapa Banyak Bisnis Kuliner Pemula Gagal?
        </h2>
            <p class="section-description">
                Tantangan terbesar yang sering dihadapi calon pengusaha kuliner di Indonesia:
            </p>
        </div>
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="problem-card h-100">
                    <h5>Modal Terlalu Besar</h5>
                    <p>
                        Franchise kuliner biasa membebankan biaya lisensi
                        (franchise fee) hingga puluhan juta rupiah, belum
                        termasuk peralatan masak.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="problem-card h-100">
                    <h5>Operasional yang Rumit</h5>
                    <p>
                        Kebingungan membuat resep bumbu rahasia dari nol,
                        mengatur SOP dapur, serta melatih karyawan agar
                        rasa masakan tetap stabil.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="problem-card h-100">
                    <h5>Suplai Bahan Baku Tersendat</h5>
                    <p>
                        Keterlambatan pasokan bahan baku dari supplier
                        dapat menyebabkan gerai Anda tutup dan
                        mengecewakan pelanggan setia.
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center mb-5 mt-5">
            <p class="section-label">SOLUSI DARI KAMI</p>
            <h2 class="section-title">
                PT. Master Kuliner Indonesia Adalah Jawaban Terbaik Anda
            </h2>
            <p class="section-description">
                Kami memotong seluruh kerumitan bisnis dengan sistem kemitraan siap jualan:
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="solution-card h-100">
                    <h5>Modal Ringan &amp; Tanpa Royalti</h5>
                    <p>
                        Investasi mulai Rp 3 Juta tanpa franchise fee atau
                        bagi hasil bulanan. 100% keuntungan bersih milik
                        Anda sepenuhnya.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="solution-card h-100">
                    <h5>SOP Praktis &amp; Bimbingan Chef</h5>
                    <p>
                        Kami kirimkan booth &amp; alat masak lengkap, SOP
                        teruji, serta training masak dibimbing langsung
                        oleh Chef MKI sampai Anda mahir.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="solution-card h-100">
                    <h5>Suplai Bahan Baku Terjamin</h5>
                    <p>
                        Jaminan pasokan bumbu rahasia instan MKI dan bahan
                        baku pendukung murah, aman, dan siap kirim tepat
                        waktu ke seluruh Indonesia.
                    </p>
                </div>
            </div>

        </div>

    </section>

    <section class="mengapa-mki py-5">
        <div class="container">
            <div id="mengapamki" class="text-center mb-5">
                <p class="section-label">MENGAPA MEMILIH KAMI</p>
                <h2 class="section-title">
                    6 Alasan Utama Bermitra Bersama Master Kuliner
                </h2>

                <p class="section-description">
                    Kami berkomitmen memberikan ekosistem bisnis kuliner
                    terbaik dan paling menguntungkan untuk Anda.
                </p>
            </div>

            <!-- Daftar Alasan -->
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="alasan-card h-100">
                        <img src="{{ asset('images/investasi.jpeg') }}"
                            alt="Biaya Investasi Terjangkau">

                        <div class="alasan-content">
                            <h5>Biaya Investasi Terjangkau</h5>
                            <p>
                                Mulai memiliki outlet kuliner siap saji mandiri
                                dengan paket modal super bersahabat mulai dari
                                Rp 2 Juta saja.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="alasan-card h-100">
                        <img src="{{ asset('images/royalti.jpg') }}"
                            alt="Tanpa Franchise Fee dan Royalti">

                        <div class="alasan-content">
                            <h5>Tanpa Franchise Fee &amp; Royalti</h5>
                            <p>
                                Bebas potongan biaya bulanan atau biaya lisensi
                                tahunan. 100% omzet dan keuntungan bersih gerai
                                menjadi milik Anda sepenuhnya.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="alasan-card h-100">
                        <img src="{{ asset('images/paket lengkap.jpeg') }}"
                            alt="Paket Usaha Lengkap dan Praktis">

                        <div class="alasan-content">
                            <h5>Paket Usaha Lengkap &amp; Praktis</h5>
                            <p>
                                Sistem terima beres: daftar, dikirim paket booth
                                dan alat lengkap, training memasak langsung oleh
                                Chef, dan siap jualan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="alasan-card h-100">
                        <img src="{{ asset('images/pembinann.jpeg') }}"
                            alt="Pembinaan Bisnis Berkelanjutan">

                        <div class="alasan-content">
                            <h5>Pembinaan Bisnis Berkelanjutan</h5>
                            <p>
                                Didampingi dan ditemani terus dari awal merintis
                                gerai pertama, mengoptimalkan profit harian,
                                hingga sukses membuka cabang baru.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="alasan-card h-100">
                        <img src="{{ asset('images/produk viral.jpeg') }}"
                            alt="Banyak Pilihan Produk Viral">

                        <div class="alasan-content">
                            <h5>Banyak Pilihan Produk Viral</h5>
                            <p>
                                Beragam brand produk kuliner viral seperti
                                Fried Chicken, Sempol, Crunchy Roll, dan lainnya
                                yang disukai pasar luas.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="alasan-card h-100">
                        <img src="{{ asset('images/bahan baku.png') }}"
                            alt="Pasokan Bahan Baku Aman">

                        <div class="alasan-content">
                            <h5>Pasokan Bahan Baku Aman</h5>
                            <p>
                                Bahan baku utama diproduksi secara higienis
                                di pabrik MKI, memastikan rasa stabil dengan
                                harga grosir pabrik yang murah.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-mki text-center py-3">
        <p class="small mb-0">
            &copy; {{ date('Y') }} Master Kuliner Indonesia
        </p>
    </footer>

</body>
</html>
