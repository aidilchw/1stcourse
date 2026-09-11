<?php

namespace App\Http\Controllers;

use App\Models\PembayaranSpp;
use App\Models\Siswa;

class RiwayatPembayaranController extends Controller
{

    public function __construct()
    {
        if (!session()->has('id_user')) {
            abort(403);
        }

        if (session('role') !== 'siswa') {
            abort(403);
        }
    }

    /**
     * Riwayat pembayaran siswa
     */
    public function index()
    {
        $siswa = Siswa::where(
            'id_user',
            session('id_user')
        )->firstOrFail();

        $pembayaran = PembayaranSpp::where(
            'id_siswa',
            $siswa->id_siswa
        )
        ->orderBy('tanggal_bayar', 'desc')
        ->get();

        return view(
            'siswa.pembayaran.index',
            compact('pembayaran')
        );
    }
}