<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilSiswaController extends Controller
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
     * Ambil data siswa yang sedang login
     */
    private function siswa()
    {
        return Siswa::with('user')
            ->where('id_user', session('id_user'))
            ->firstOrFail();
    }

    /**
     * Profil siswa
     */
    public function index()
    {
        return view('siswa.profil.index', [
            'siswa' => $this->siswa()
        ]);
    }

    /**
     * Form edit profil
     */
    public function edit()
    {
        return view('siswa.profil.edit', [
            'siswa' => $this->siswa()
        ]);
    }

    /**
     * Form ganti password
     */
    public function editPassword()
    {
        return view('siswa.profil.password');
    }

    /**
     * Update profil siswa
     */
    public function update(Request $request)
    {
        $request->validate([
            'alamat' => 'required|string',
            'no_hp'  => 'required|string|max:15',
        ]);

        $siswa = $this->siswa();

        $siswa->update([
            'alamat' => $request->alamat,
            'no_hp'  => $request->no_hp,
        ]);

        return redirect()
            ->route('profil.siswa')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $siswa = $this->siswa();

        $siswa->user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('profil.password.edit')
            ->with('success', 'Password berhasil diubah.');
    }
}