<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merk;

class Supplier extends Model
{
    protected $table = 'suppliers';
    protected $fillable = ['kode_supplier', 'nama', 'alamat', 'telepon', 'email'];

    public function merks()
    {
        return $this->hasMany(Merk::class);
    }
}
