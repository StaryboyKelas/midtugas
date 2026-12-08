<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $fillable = ['nama_kategori'];

    // Satu kategori dapat memiliki banyak barang.
    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
