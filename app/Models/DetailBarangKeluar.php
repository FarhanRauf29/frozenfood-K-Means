<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBarangKeluar extends Model
{
    protected $table = 'detail_barang_keluars';

    protected $fillable = [
        'barang_keluar_id',
        'produk_id',
        'jumlah',
        'keterangan',
    ];

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class);
    }
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
