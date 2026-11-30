<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BarangMasuk;
use App\Models\Produk;

class DetailBarangMasuk extends Model
{
    protected $table = 'detail_barang_masuks';

    protected $fillable = [
        'barang_masuk_id',
        'produk_id',
        'jumlah',
        'harga_beli',
        'nomor_batch',
        'tanggal_kadaluarsa',
    ];


    public function barangMasuk()
    {
        return $this->belongsTo(BarangMasuk::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
