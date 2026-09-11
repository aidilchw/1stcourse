<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $primaryKey = 'id_siswa';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_siswa',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'nama_ortu',
        'pekerjaan_ortu',
        'program_belajar',
        'tanggal_daftar',
        'kelas',
        'status',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi ke Pembayaran SPP
     */
    public function pembayaranSpp()
    {
        return $this->hasMany(
            PembayaranSpp::class,
            'id_siswa',
            'id_siswa'
        );
    }

    /**
     * Relasi ke Absensi
     */
    public function absensi()
    {
        return $this->hasMany(
            Absensi::class,
            'id_siswa',
            'id_siswa'
        );
    }
}