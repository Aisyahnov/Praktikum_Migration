<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DetailPesanan;

class DetailPesananSeeder extends Seeder
{
    public function run(): void
    {
        DetailPesanan::create([
            'pesanan_id' => 1,
            'produk_id' => 1,
            'jumlah' => 1,
            'subtotal' => 20000000,
        ]);

        DetailPesanan::create([
            'pesanan_id' => 1,
            'produk_id' => 2,
            'jumlah' => 2,
            'subtotal' => 500000,
        ]);

        DetailPesanan::create([
            'pesanan_id' => 2,
            'produk_id' => 3,
            'jumlah' => 1,
            'subtotal' => 1750000,
        ]);
    }
}
