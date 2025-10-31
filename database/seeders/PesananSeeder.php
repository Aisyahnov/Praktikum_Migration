<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pesanan;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        Pesanan::create([
            'pelanggan_id' => 1,
            'tanggal_pesan' => '2025-10-30',
            'status' => 'diproses',
        ]);

        Pesanan::create([
            'pelanggan_id' => 2,
            'tanggal_pesan' => '2025-10-31',
            'status' => 'selesai',
        ]);
    }
}
