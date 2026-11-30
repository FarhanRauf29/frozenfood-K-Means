<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;

class Stok extends Model
{
    protected $table = 'stoks';
    protected $fillable = [
        'produk_id',
        'nomor_batch',
        'tanggal_kadaluarsa',
        'jumlah',
        'harga_beli',
        'tanggal_masuk'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class);
    }
}
