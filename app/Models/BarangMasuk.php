<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Supplier;
use App\Models\Produk;
use App\Models\DetailBarangMasuk;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuks';

    protected $fillable = [
        'supplier_id',
        'nomor_transaksi',
        'tanggal',
        'keterangan',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailBarangMasuk::class);
    }
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
    public function penjualan()
    {
        return $this->hasMany(Penjualan::class);
    }
}
