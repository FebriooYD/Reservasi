<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [
        'id',
        'nama_partai',
        'perwakilan',
        'tanggal_kunjungan',
        'jam_mulai',
        'jam_selesai',
        'warna_hex',
        'keterangan',
        'status',
    ];
}
