<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    protected $fillable = ['kode_barang', 'nama_barang', 'kategori_id', 'harga', 'stok'];

    // Setiap barang dimiliki oleh satu kategori.
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
}
