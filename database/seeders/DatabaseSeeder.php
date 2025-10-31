<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
public function run(): void
{
    $this->call([
        PelangganSeeder::class,
        ProdukSeeder::class,
        PesananSeeder::class,
        DetailPesananSeeder::class,
        UserSeeder::class,
        PelangganSeeder::class,
    ]);
}
}
