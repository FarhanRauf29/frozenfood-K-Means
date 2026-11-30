<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pelanggan extends Model
{
    protected $table = 'pelanggans';
    protected $fillable = [
        'nama',
        'alamat',
        'telepon',
        'anggota',
    ];
    public function penjualan()
    {
        return $this->hasMany(Penjualan::class);
    }
}
