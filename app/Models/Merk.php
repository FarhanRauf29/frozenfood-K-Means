<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Supplier;

class Merk extends Model
{
    protected $table = 'merks';
    protected $fillable = ['kode_merk', 'nama', 'keterangan', 'supplier_id'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
