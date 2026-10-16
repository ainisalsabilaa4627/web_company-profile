<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'nama_brand' => 'Chicken Crunchy Roll',
                'slug' => 'chicken-crunchy-roll',
                'kategori' => 'Ayam & Olahan Ayam',
                'foto' => 'images/Brands/CCR.png',
                'deskripsi_singkat' => 'Camilan ayam crispy berbentuk roll dengan aneka topping kekinian.',
                'deskripsi' => 'Hadirkan camilan ayam crispy dengan bentuk unik, tekstur renyah, dan pilihan topping kekinian.',
            ],
            [
                'nama_brand' => 'Chicken Lup',
                'slug' => 'chicken-lup',
                'kategori' => 'Ayam & Olahan Ayam',
                'foto' => 'images/Brands/CL.png',
                'deskripsi_singkat' => 'Ayam crispy celup dengan aneka saus signature.',
                'deskripsi' => 'Sajikan ayam crispy dengan saus signature yang membalut setiap potongan ayam.',
            ],
            [
                'nama_brand' => 'D’BarBar Ayam Geprek',
                'slug' => 'd-barbar-ayam-geprek',
                'kategori' => 'Ayam & Olahan Ayam',
                'foto' => 'images/Brands/DBAG.png',
                'deskripsi_singkat' => 'Ayam geprek crispy dengan pilihan sambal signature.',
                'deskripsi' => 'Perpaduan ayam crispy dengan pilihan sambal Original, Ijo, dan Smoky.',
            ],
            [
                'nama_brand' => 'D’Bakar Dimsum Spicy',
                'slug' => 'd-bakar-dimsum-spicy',
                'kategori' => 'Jajanan & Camilan',
                'foto' => 'images/Brands/DBDS.png',
                'deskripsi_singkat' => 'Dimsum bakar dengan perpaduan rasa smoky dan spicy.',
                'deskripsi' => 'Peluang bisnis camilan dimsum bakar dengan aneka saus dan topping.',
            ],
            [
                'nama_brand' => 'D’Celup Chicken Crispy X-Tra',
                'slug' => 'd-celup-chicken-crispy',
                'kategori' => 'Ayam & Olahan Ayam',
                'foto' => 'images/Brands/DCC.png',
                'deskripsi_singkat' => 'Ayam crispy celup dengan saus signature dan menu pendamping.',
                'deskripsi' => 'Bisnis kuliner ayam crispy celup dengan pilihan saus, side dish, dan minuman kekinian.',
            ],
            [
                'nama_brand' => 'D’Matcha Moment',
                'slug' => 'd-matcha-moment',
                'kategori' => 'Minuman',
                'foto' => 'images/Brands/DMM.png',
                'deskripsi_singkat' => 'Minuman kekinian dengan perpaduan matcha dan ube.',
                'deskripsi' => 'Hadirkan minuman berbasis matcha dan ube dengan karakter rasa yang khas.',
            ],
            [
                'nama_brand' => 'D’Pentol Kriwil',
                'slug' => 'd-pentol-kriwil',
                'kategori' => 'Jajanan & Camilan',
                'foto' => 'images/Brands/DPK.png',
                'deskripsi_singkat' => 'Pentol kriwil dengan pilihan saus yang menggugah selera.',
                'deskripsi' => 'Peluang usaha jajanan pentol kriwil dengan variasi saus untuk berbagai selera.',
            ],
            [
                'nama_brand' => 'D’Potachiz Korean Bread',
                'slug' => 'd-potachiz-korean-bread',
                'kategori' => 'Roti & Bakery',
                'foto' => 'images/Brands/DPKB.png',
                'deskripsi_singkat' => 'Roti kentang ala Korea dengan isian mozzarella.',
                'deskripsi' => 'Camilan roti kentang dengan isian mozzarella yang cocok untuk pencinta keju.',
            ],
            [
                'nama_brand' => 'D’Celup Sempol Ayam',
                'slug' => 'd-celup-sempol-ayam',
                'kategori' => 'Ayam & Olahan Ayam',
                'foto' => 'images/Brands/DSA.png',
                'deskripsi_singkat' => 'Sempol ayam celup dengan saus signature.',
                'deskripsi' => 'Kembangkan bisnis jajanan melalui sempol ayam dengan pilihan saus signature.',
            ],
            [
                'nama_brand' => 'Potato Curly Crunch',
                'slug' => 'potato-curly-crunch',
                'kategori' => 'Kentang & Snack',
                'foto' => 'images/Brands/PCC.png',
                'deskripsi_singkat' => 'Curly fries dengan saus pedas dan lelehan keju.',
                'deskripsi' => 'Jajanan kentang keriting dengan variasi saus dan topping yang menarik.',
            ],
            [
                'nama_brand' => 'Potato Fun Fries',
                'slug' => 'potato-fun-fries',
                'kategori' => 'Kentang & Snack',
                'foto' => 'images/Brands/PFF.png',
                'deskripsi_singkat' => 'Kentang ulir dan French fries dengan bumbu serta saus spesial.',
                'deskripsi' => 'Konsep usaha camilan kentang dengan pilihan menu dan rasa yang beragam.',
            ],
            [
                'nama_brand' => 'D’Prekchiz Chicken Crispy',
                'slug' => 'd-prekchiz-chicken-crispy',
                'kategori' => 'Ayam & Olahan Ayam',
                'foto' => 'images/Brands/DPCC.webp',
                'deskripsi_singkat' => 'Ayam crispy dengan sambal geprek dan lelehan keju.',
                'deskripsi' => 'Perpaduan rasa gurih, pedas, dan creamy dalam satu menu ayam crispy.',
            ],
            [
                'nama_brand' => 'CHAZTEE',
                'slug' => 'chaztee',
                'kategori' => 'Minuman',
                'foto' => 'images/Brands/CT.webp',
                'deskripsi_singkat' => 'Minuman oolong tea dan milk tea creamy.',
                'deskripsi' => 'Hadirkan minuman teh dengan karakter oolong autentik dan milk tea creamy.',
            ],
            [
                'nama_brand' => 'D’Cuanky Creamy',
                'slug' => 'd-cuanky-creamy',
                'kategori' => 'Jajanan & Camilan',
                'foto' => 'images/Brands/DCY.webp',
                'deskripsi_singkat' => 'Cuanky dengan kuah creamy yang gurih.',
                'deskripsi' => 'Peluang usaha jajanan kuah creamy dengan cita rasa gurih dan kekinian.',
            ],
            [
                'nama_brand' => 'D’Cireng Kuah Creamy',
                'slug' => 'd-cireng-kuah-creamy',
                'kategori' => 'Jajanan & Camilan',
                'foto' => 'images/Brands/DCKC.webp',
                'deskripsi_singkat' => 'Cireng kuah dan baso aci dengan pilihan rasa creamy dan pedas.',
                'deskripsi' => 'Peluang usaha jajanan dengan variasi cireng, baso aci, dan kuah aneka rasa.',
            ],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['slug' => $brand['slug']],
                $brand
            );
        }
    }
}
