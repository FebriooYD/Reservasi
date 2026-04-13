<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $fillable = [
        'user_id', 'nama_pemohon', 'nomor_pemohon', 'nama_partai',
        'tanggal_kunjungan', 'jam_kunjungan', 'ingin_bertemu',
        'topik_diskusi', 'email_pemohon', 'surat_izin_path',
        'status', 'warna_hex'
    ];

    public static function getListPartai(): array
    {
        return [
            'pkb' => 'PKB',
            'gerindra' => 'Gerindra',
            'pdip' => 'PDI Perjuangan',
            'golkar' => 'Golkar',
            'pan' => 'PAN',
            'pks' => 'PKS',
            'hanura' => 'Hanura',
        ];
    }

    public static function getListPejabat(): array
    {
        return [
            'Walikota' => 'Walikota Tangerang',
            'Wakil Walikota' => 'Wakil Walikota Tangerang',
            'Sekda' => 'Sekretaris Daerah',
            'Asisten Daerah 1' => 'Asisten Daerah 1',
        ];
    }
}
