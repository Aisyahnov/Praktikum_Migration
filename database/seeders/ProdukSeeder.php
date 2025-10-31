<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk; 

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::create([
            'nama_produk' => 'Laptop ASUS ROG',
            'harga' => 20000000,
            'stok' => 10,
        ]);

        Produk::create([
            'nama_produk' => 'Mouse Logitech',
            'harga' => 250000,
            'stok' => 50,
        ]);

        Produk::create([
            'nama_produk' => 'Keyboard Razer',
            'harga' => 1750000,
            'stok' => 30,
        ]);
    }
}
