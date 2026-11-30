<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualans';
    protected $fillable = [
        'pelanggan_id',
        'tanggal_penjualan',
        'total_harga',
        'metode_pembayaran'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class);
    }
    public function stok()
    {
        return $this->hasMany(stok::class);
    }
}
