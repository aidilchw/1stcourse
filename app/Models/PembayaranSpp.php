<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranSpp extends Model
{
    protected $table = 'pembayaran_spp';

    protected $primaryKey = 'id_pembayaran';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id_pembayaran',
        'id_siswa',
        'bulan',
        'tahun',
        'tanggal_bayar',
        'jumlah',
        'status',
        'keterangan',
    ];

    /**
     * Relasi ke Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa',
            'id_siswa'
        );
    }

    /**
     * Relasi ke Pemasukan
     */
    public function pemasukan()
    {
        return $this->hasOne(
            Pemasukan::class,
            'id_pembayaran',
            'id_pembayaran'
        );
    }
}