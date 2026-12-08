<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class TokoSeeder extends Seeder
{
    // Menambahkan contoh kategori dan barang agar aplikasi langsung memiliki data.
    public function run(): void
    {
        $makanan = Kategori::firstOrCreate(['nama_kategori' => 'Makanan']);
        $minuman = Kategori::firstOrCreate(['nama_kategori' => 'Minuman']);
        $kebutuhan = Kategori::firstOrCreate(['nama_kategori' => 'Kebutuhan Harian']);

        Barang::firstOrCreate(['kode_barang' => 'BRG001'], [
            'nama_barang' => 'Roti Cokelat', 'kategori_id' => $makanan->id, 'harga' => 8000, 'stok' => 25,
        ]);
        Barang::firstOrCreate(['kode_barang' => 'BRG002'], [
            'nama_barang' => 'Air Mineral 600ml', 'kategori_id' => $minuman->id, 'harga' => 4000, 'stok' => 40,
        ]);
        Barang::firstOrCreate(['kode_barang' => 'BRG003'], [
            'nama_barang' => 'Sabun Mandi', 'kategori_id' => $kebutuhan->id, 'harga' => 5000, 'stok' => 20,
        ]);
    }
}
