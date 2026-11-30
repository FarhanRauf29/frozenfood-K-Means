<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SubKategori;

class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $fillable = ['nama'];

    public function subkategoris()
    {
        return $this->hasMany(SubKategori::class);
    }
}
