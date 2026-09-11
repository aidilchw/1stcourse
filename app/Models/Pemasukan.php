<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    protected $table = 'pemasukan';

    protected $primaryKey = 'id_pemasukan';

    public $timestamps = false;

    protected $fillable = [
        'id_pembayaran',
        'tanggal',
        'sumber_pemasukan',
        'jumlah',
        'keterangan',
        'created_by',
    ];

    /**
     * Relasi ke Pembayaran SPP
     */
    public function pembayaranSpp()
    {
        return $this->belongsTo(
            PembayaranSpp::class,
            'id_pembayaran',
            'id_pembayaran'
        );
    }
}