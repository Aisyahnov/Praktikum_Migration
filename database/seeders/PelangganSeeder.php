<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::create([
            'nama' => 'Aisyah',
            'alamat' => 'Bandung',
            'telepon' => '0812345678'
        ]);

        Pelanggan::create([
            'nama' => 'Gaza',
            'alamat' => 'Palembang',
            'telepon' => '0898765432'
        ]);

        Pelanggan::create([
            'nama' => 'Noviani',
            'alamat' => 'Palembang',
            'telepon' => '0812223344'
        ]);
    }
}
