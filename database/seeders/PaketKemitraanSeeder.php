<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\PaketKemitraan;

class PaketKemitraanSeeder extends Seeder
{
    public function run(): void
    {
        $paketBrands = [
            'chicken-crunchy-roll' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 6300000, 3300000,
                    'Lisensi brand resmi, resep terstandar & promosi digital.',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat Rp 3 Juta', 7200000, 4200000,
                    'Booth portable bongkar pasang praktis.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat Rp 3 Juta', 7900000, 4900000,
                    'Reguler counter booth modern.',
                    'gold.webp',
                ],
            ],

            'chicken-lup' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 6300000, 3300000,
                    'Cocok untuk memulai dari dapur rumah atau titik jualan yang sudah ada (Tanpa Booth).',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat Rp 3 Juta', 7200000, 4200000,
                    'Booth simpel & kece untuk teras rumah, kantin sekolah, atau area perumahan.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat Rp 3 Juta - Paling Laris', 7900000, 4900000,
                    'Booth portable aluminium modern dengan standing board promosi.',
                    'gold.webp',
                ],
            ],

            'd-barbar-ayam-geprek' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 6300000, 3300000,
                    'Lisensi brand resmi, resep marinasi signature, & promosi digital (Tanpa Booth).',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat Rp 3 Juta', 7200000, 4200000,
                    'Paket starter paling terjangkau khusus 10 mitra tercepat hari ini.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat Rp 3 Juta', 7900000, 4900000,
                    'Solusi booth praktis simpel & kece siap jualan langsung.',
                    'gold.webp',
                ],
            ],

            'd-bakar-dimsum-spicy' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 4900000, 1900000,
                    'Cocok untuk pemula yang ingin memanfaatkan peralatan masak sendiri.',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat 49% - Paling Laris', 6150000, 3150000,
                    'Paket lengkap siap jualan menggunakan Booth Portable modern & eye-catching.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat 42%', 7150000, 4150000,
                    'Paket eksklusif mewah dengan Booth Kayu premium untuk meningkatkan nilai jual.',
                    'gold.webp',
                ],
            ],

            'd-celup-chicken-crispy' => [
                [
                    'Silver', 'Hemat Rp 2 Juta (Se-Indonesia)', 13000000, 11000000,
                    'Cocok untuk lokasi teras minimarket, sekolah, atau area perumahan.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat Rp 2 Juta (JABODETABEK & Bandung)', 13900000, 11900000,
                    'Tampilan booth indoor modern premium untuk ruko, foodcourt, atau mall.',
                    'gold.webp',
                ],
                [
                    'Platinum', 'Hemat Rp 3 Juta (Paling Lengkap)', 17700000, 14700000,
                    'Booth outdoor heavy duty tahan cuaca untuk pujasera, ruko, & area strategis.',
                    'platinum.webp',
                ],
            ],

            'd-matcha-moment' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 4900000, 1900000,
                    'Lisensi bisnis resmi tanpa booth, cocok jika sudah memiliki lokasi dan stand sendiri.',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat Rp 3 Juta', 6150000, 3150000,
                    'Booth portable compact modern estetik Jepang lengkap dengan peralatan racik jualan.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat Rp 3 Juta - Paling Laris', 7150000, 4150000,
                    'Gerobak semi kontainer heavy duty lengkap dengan neon box & aksesoris eksklusif.',
                    'gold.webp',
                ],
            ],

            'd-pentol-kriwil' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 4900000, 1900000,
                    'Cocok untuk pemula yang ingin memanfaatkan peralatan masak sendiri.',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat 49% - Paling Laris', 6150000, 3150000,
                    'Paket lengkap siap jualan menggunakan Booth Portable modern & eye-catching.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat 42%', 7150000, 4150000,
                    'Paket eksklusif mewah dengan Booth Kayu premium untuk meningkatkan nilai jual.',
                    'gold.webp',
                ],
            ],

            'd-potachiz-korean-bread' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 6300000, 3300000,
                    'Lisensi Brand & Resep Resmi - Tanpa Booth',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat Rp 3 Juta', 7200000, 4200000,
                    'Booth Portable Lipat - Hemat & Praktis',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat Rp 3 Juta', 7900000, 4900000,
                    'Booth Semi-Container - Paling Laris',
                    'gold.webp',
                ],
            ],

            'd-celup-sempol-ayam' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 6300000, 3300000,
                    'Lisensi resmi brand, resep signature, & promosi digital (Tanpa Booth).',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat Rp 3 Juta', 7200000, 4200000,
                    'Booth portable tenda simpel (70x60x200cm) untuk teras rumah & sekolah.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat Rp 3 Juta', 7900000, 4900000,
                    'Gerobak kece LED light (100x60x150cm) modern & neon box logo.',
                    'gold.webp',
                ],
            ],

            'potato-curly-crunch' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 6300000, 3300000,
                    'Lisensi brand resmi, resep terstandar & promosi digital (Tanpa Booth).',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat Rp 3 Juta', 7200000, 4200000,
                    'Booth portable bongkar pasang praktis.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat Rp 3 Juta', 7900000, 4900000,
                    'Booth alumunium modern ringkas dan kokoh.',
                    'gold.webp',
                ],
            ],

            'potato-fun-fries' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 6300000, 3300000,
                    'Lisensi brand resmi, SOP masak, & promotional kit digital (Tanpa Booth).',
                    'bronze.webp',
                ],
                [
                    'Silver (Tanpa Booth)', 'Hemat Rp 3 Juta', 7200000, 4200000,
                    'Solusi hemat untuk yang sudah memiliki meja/booth sendiri di lokasi usaha.',
                    'silver.webp',
                ],
                [
                    'Gold (Booth Portabel)', 'Hemat Rp 3 Juta', 7900000, 4900000,
                    'Booth lipat praktis yang mudah dibawa & dirakit untuk bazaar/event.',
                    'gold.webp',
                ],
            ],

            'd-prekchiz-chicken-crispy' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 6300000, 3300000,
                    'Lisensi brand resmi, resep signature, & promosi digital (Tanpa Booth).',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat Rp 3 Juta', 7200000, 4200000,
                    'Solusi hemat untuk yang sudah memiliki meja/booth sendiri di lokasi usaha.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat Rp 3 Juta', 7900000, 4900000,
                    'Paket paling fleksibel! Booth Kece Medium + Standing Board untuk promosi.',
                    'gold.webp',
                ],
            ],

            'chaztee' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 5000000, 2000000,
                    'Cocok untuk pemula yang memanfaatkan peralatan sendiri, lengkap dengan bahan baku awal.',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Paling Laris - Hemat 3 Juta', 6500000, 3500000,
                    'Paket paling terlaris! Siap jualan lengkap dengan Booth Aluminium + Payung Eksklusif.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Eksklusif - Hemat 4 Juta', 8500000, 4500000,
                    'Paket eksklusif mewah dengan Booth Kayu Premium untuk meningkatkan nilai jual.',
                    'gold.webp',
                ],
            ],

            'd-cuanky-creamy' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 4900000, 1900000,
                    'Cocok untuk pemula yang ingin memanfaatkan peralatan masak sendiri.',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat 49% - Paling Laris', 6150000, 3150000,
                    'Paket lengkap siap jualan menggunakan Booth Portable modern & eye-catching.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat 42%', 7150000, 4150000,
                    'Paket eksklusif mewah dengan Booth Kayu premium untuk meningkatkan nilai jual.',
                    'gold.webp',
                ],
            ],

            'd-cireng-kuah-creamy' => [
                [
                    'Bronze', 'Hemat Rp 3 Juta', 4900000, 1900000,
                    'Cocok untuk pemula yang ingin memanfaatkan peralatan masak sendiri.',
                    'bronze.webp',
                ],
                [
                    'Silver', 'Hemat 49% - Paling Laris', 6150000, 3150000,
                    'Paket lengkap siap jualan menggunakan Booth Portable modern & eye-catching.',
                    'silver.webp',
                ],
                [
                    'Gold', 'Hemat 42%', 7150000, 4150000,
                    'Paket eksklusif mewah dengan Booth Kayu premium untuk meningkatkan nilai jual.',
                    'gold.webp',
                ],
            ],
        ];

        foreach ($paketBrands as $slug => $pakets) {
            $brand = Brand::where('slug', $slug)->firstOrFail();

            foreach ($pakets as $paket) {
                [
                    $jenis,
                    $label,
                    $hargaNormal,
                    $hargaPromo,
                    $deskripsi,
                    $namaFoto,
                ] = $paket;

                $jenisDasar = str_starts_with($jenis, 'Bronze')
                    ? 'Bronze'
                    : (str_starts_with($jenis, 'Silver')
                        ? 'Silver'
                        : (str_starts_with($jenis, 'Gold')
                            ? 'Gold'
                            : 'Platinum'));

                $benefit = [
                    'Lisensi Resmi Brand',
                    'Resep Produk Terstandar',
                    'Modul SOP dan Panduan Jualan',
                    'Desain Menu, Banner, dan Materi Promosi',
                    'Bahan Baku Awal',
                    'Akses Pasokan Bahan Baku dan Kemasan',
                    'Training Produk dan Panduan Operasional',
                ];

                if ($jenisDasar === 'Bronze') {
                    $benefit[] = 'Memanfaatkan Peralatan Sendiri';
                } elseif ($jenisDasar === 'Silver') {
                    $benefit[] = 'Booth Standar Sesuai Paket';
                    $benefit[] = 'Perlengkapan Pendukung Penjualan';
                } elseif ($jenisDasar === 'Gold') {
                    $benefit[] = 'Booth Premium Sesuai Paket';
                    $benefit[] = 'Perlengkapan Pendukung Penjualan';
                } else {
                    $benefit[] = 'Booth Outdoor Heavy-Duty';
                    $benefit[] = 'Perlengkapan Paket Paling Lengkap';
                }

                PaketKemitraan::updateOrCreate(
                    [
                        'brand_id' => $brand->id,
                        'jenis_paket' => $jenis,
                    ],
                    [
                        'label_hemat' => $label,
                        'harga_normal' => $hargaNormal,
                        'harga_promo' => $hargaPromo,
                        'deskripsi_paket' => $deskripsi,
                        'foto' => 'images/paket/' .
                            $this->folderPaket($slug) . '/' . $namaFoto,
                        'benefit' => $benefit,
                    ]
                );
            }
        }
    }

    private function folderPaket(string $slug): string
    {
        return [
            'chicken-crunchy-roll' => 'ccr',
            'chicken-lup' => 'cl',
            'd-barbar-ayam-geprek' => 'dbag',
            'd-bakar-dimsum-spicy' => 'dbds',
            'd-celup-chicken-crispy' => 'dcc',
            'd-matcha-moment' => 'dmm',
            'd-pentol-kriwil' => 'dpk',
            'd-potachiz-korean-bread' => 'dpkb',
            'd-celup-sempol-ayam' => 'dsa',
            'potato-curly-crunch' => 'pcc',
            'potato-fun-fries' => 'pff',
            'd-prekchiz-chicken-crispy' => 'dpcc',
            'chaztee' => 'ct',
            'd-cuanky-creamy' => 'dcy',
            'd-cireng-kuah-creamy' => 'dckc',
        ][$slug];
    }
}
