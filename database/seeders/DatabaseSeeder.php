<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun contoh Admin dan Kasir.
        $this->call(UserRoleSeeder::class);

        // Membuat contoh kategori dan barang.
        $this->call(TokoSeeder::class);
    }
}
