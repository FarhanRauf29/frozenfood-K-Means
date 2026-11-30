<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluars';

    protected $fillable = [
        'nomor_transaksi',
        'jenis_keluar',
        'user_proses',
        'tanggal',
        'keterangan',
    ];

    public function detailBarangKeluars()
    {
        return $this->hasMany(DetailBarangKeluar::class);
    }
}
