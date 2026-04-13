<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class partai extends Model
{
    protected $fillable = [
        'nama_partai',
        'nama_pejabat',
        'warna_hex'
    ];
}
