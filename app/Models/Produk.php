<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama_produk', 'kategori', 'harga', 'deskripsi', 'gambar', 'status'])]
class Produk extends Model
{
    protected $table = 'produk';

    const UPDATED_AT = null;

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'produk_id');
    }

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'created_at' => 'datetime',
        ];
    }
}