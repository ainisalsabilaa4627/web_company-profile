@extends('layouts.app')

@section('title', 'Cara Bergabung')

@section('content')

    <!-- Cara Bergabung -->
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

                <!-- Langkah 1 -->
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

                <!-- Langkah 2 -->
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

                <!-- Langkah 3 -->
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

                <!-- Langkah 4 -->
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

@endsection