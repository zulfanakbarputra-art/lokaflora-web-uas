<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'kode_transaksi',
    'user_id',
    'produk_id',
    'nama_pembeli',
    'no_telp',
    'alamat_kirim',
    'jumlah',
    'total_harga',
    'metode_bayar',
    'status_transaksi',
])]
class Transaksi extends Model
{
    protected $table = 'transaksi';

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'total_harga' => 'integer',
            'tanggal_transaksi' => 'datetime',
        ];
    }
}