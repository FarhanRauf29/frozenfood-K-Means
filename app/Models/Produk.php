<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merk;
use App\Models\Kategori;
use App\Models\SubKategori;
use App\Models\Stok;

class Produk extends Model
{
    protected $table = 'produks';
    /*    protected $fillable = [
        'kode_produk',
        'nama',
        'barcode',
        'satuan',
        'stok',
        'min_stock',
        'max_stock',
        'merk_id',
        'kategori_id',
        'subkategori_id'
    ]; */
    protected $guarded = ['id'];


    public function merk()
    {
        return $this->belongsTo(Merk::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function subkategori()
    {
        return $this->belongsTo(SubKategori::class);
    }
    public function stok()
    {
        return $this->hasMany(Stok::class);
    }
    public function detailBarangMasuk()
    {
        return $this->hasMany(DetailBarangMasuk::class);
    }
    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class);
    }
}
