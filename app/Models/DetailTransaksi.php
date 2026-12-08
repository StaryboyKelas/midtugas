<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksis';

    protected $fillable = [
        'transaksi_id', 'barang_id', 'nama_barang', 'harga', 'jumlah', 'subtotal',
    ];

    // Detail transaksi terhubung ke satu transaksi.
    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    // Detail transaksi merujuk ke barang yang dibeli.
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}
