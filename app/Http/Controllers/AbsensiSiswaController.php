<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;

class AbsensiSiswaController extends Controller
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
     * Absensi siswa yang login
     */
    public function index()
    {
        $siswa = Siswa::where(
            'id_user',
            session('id_user')
        )->firstOrFail();

        $absensi = Absensi::where(
            'id_siswa',
            $siswa->id_siswa
        )
        ->orderBy('tanggal', 'desc')
        ->get();

        return view(
            'siswa.absensi.index',
            compact('absensi')
        );
    }
}