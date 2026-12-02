<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::updateOrCreate(
            ['nama' => "D'Celup Chicken Crispy"],
            [
                'deskripsi' => 'Ayam crispy dengan konsep dicelup dan saus berlimpah, dilengkapi pilihan varian saus yang menggugah selera.',
                'gambar' => 'assets/images/dcelup-chicken-crispy.png',
                'harga' => 10000,
            ]
        );
    }
}
