<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = ['nama', 'email', 'jabatan', 'telepon', 'foto'];


    public $timestamps = true;

    public function user()
    {
        return $this->hasOne(User::class, 'email', 'email');
    }
}
