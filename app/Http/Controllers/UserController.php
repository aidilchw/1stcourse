<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\PembayaranSpp;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah.');
        }

        session([
            'id_user'  => $user->id_user,
            'username' => $user->username,
            'role'     => $user->role,
        ]);

        switch ($user->role) {

            case 'admin':
                return redirect('/admin/dashboard');

            case 'pemilik':
                return redirect('/pemilik/dashboard');

            case 'siswa':
                return redirect('/siswa/dashboard');

            default:
                return redirect('/login')
                    ->with('error', 'Role tidak valid.');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->flush();

        return redirect('/login')
            ->with('success', 'Berhasil logout.');
    }

    /**
     * Dashboard Admin
     */
    public function dashboardAdmin()
{
if (!session()->has('id_user')) {
return redirect('/login');
}

if (session('role') !== 'admin') {
    abort(403);
}

$jumlahSiswa = Siswa::count();

$jumlahPembayaran = PembayaranSpp::count();

$jumlahAbsensi = Absensi::count();

$totalPemasukan = Pemasukan::sum('jumlah');

$totalPengeluaran = Pengeluaran::sum('jumlah');

$saldo = $totalPemasukan - $totalPengeluaran;

$pembayaranTerbaru = PembayaranSpp::with('siswa')
    ->latest('tanggal_bayar')
    ->take(5)
    ->get();

$pemasukanTerbaru = Pemasukan::latest('tanggal')
    ->take(5)
    ->get();

$pengeluaranTerbaru = Pengeluaran::latest('tanggal')
    ->take(5)
    ->get();

return view(
    'admin.dashboard',
    compact(
        'jumlahSiswa',
        'jumlahPembayaran',
        'jumlahAbsensi',
        'totalPemasukan',
        'totalPengeluaran',
        'saldo',
        'pembayaranTerbaru',
        'pemasukanTerbaru',
        'pengeluaranTerbaru'
    )
);

}

    /**
     * Dashboard Pemilik
     */
public function dashboardPemilik()
{
    if (!session()->has('id_user')) {
        return redirect('/login');
    }

    if (session('role') !== 'pemilik') {
        abort(403);
    }

    $jumlahSiswa = Siswa::count();

    $jumlahPembayaran = PembayaranSpp::count();

    $jumlahAbsensi = Absensi::count();

    $totalPemasukan = Pemasukan::sum('jumlah');

    $totalPengeluaran = Pengeluaran::sum('jumlah');

    $saldo = $totalPemasukan - $totalPengeluaran;

    $pembayaranTerbaru = PembayaranSpp::with('siswa')
        ->latest('tanggal_bayar')
        ->take(5)
        ->get();

    $pengeluaranTerbaru = Pengeluaran::latest('tanggal')
        ->take(5)
        ->get();

        $bulan = request('bulan')
        ? (int) request('bulan')
        : null;
        $tahun = (int) request('tahun', date('Y'));

        $grafikSiswa = Siswa::selectRaw('
            MONTH(tanggal_daftar) as bulan,
            COUNT(*) as total
        ')
        ->whereYear('tanggal_daftar', $tahun)

        ->when($bulan, function ($query) use ($bulan) {
            $query->whereMonth('tanggal_daftar', $bulan);
        })

        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();

    return view(
        'pemilik.dashboard',
        compact(
            'jumlahSiswa',
            'jumlahPembayaran',
            'jumlahAbsensi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'pembayaranTerbaru',
            'pengeluaranTerbaru',
            'grafikSiswa',
            'bulan',
            'tahun'
        )
    );
}

    /**
     * Dashboard Siswa
     */
public function dashboardSiswa()
{
    if (!session()->has('id_user')) {
        return redirect('/login');
    }

    if (session('role') !== 'siswa') {
        abort(403);
    }

    $siswa = Siswa::where(
        'id_user',
        session('id_user')
    )->firstOrFail();

    $totalPembayaran = PembayaranSpp::where(
        'id_siswa',
        $siswa->id_siswa
    )->count();

    $totalAbsensi = Absensi::where(
        'id_siswa',
        $siswa->id_siswa
    )->count();

    $pembayaranTerbaru = PembayaranSpp::where(
        'id_siswa',
        $siswa->id_siswa
    )
    ->latest('tanggal_bayar')
    ->take(5)
    ->get();

    $absensiTerbaru = Absensi::where(
        'id_siswa',
        $siswa->id_siswa
    )
    ->latest('tanggal')
    ->take(5)
    ->get();

    return view(
        'siswa.dashboard',
        compact(
            'siswa',
            'totalPembayaran',
            'totalAbsensi',
            'pembayaranTerbaru',
            'absensiTerbaru'
        )
    );
}

/**
 * ==========================
 * PROFIL ADMIN
 * ==========================
 */
public function profilAdmin()
{
    if (!session()->has('id_user')) {
        return redirect('/login');
    }

    if (session('role') !== 'admin') {
        abort(403);
    }

    $user = User::findOrFail(session('id_user'));

    return view(
        'admin.profil',
        compact('user')
    );
}

/**
 * GANTI PASSWORD ADMIN
 */
public function editPasswordAdmin()
{
    if (!session()->has('id_user')) {
        return redirect('/login');
    }

    if (session('role') !== 'admin') {
        abort(403);
    }

    return view('admin.password');
}

public function updatePasswordAdmin(Request $request)
{
    if (!session()->has('id_user')) {
        return redirect('/login');
    }

    if (session('role') !== 'admin') {
        abort(403);
    }

    $request->validate([
        'password_lama' => 'required',
        'password_baru' => 'required|min:6|confirmed',
    ]);

    $user = User::findOrFail(session('id_user'));

    if (!Hash::check(
        $request->password_lama,
        $user->password
    )) {

        return back()->with(
            'error',
            'Password lama tidak sesuai.'
        );
    }

    $user->update([
        'password' => Hash::make(
            $request->password_baru
        )
    ]);

    return redirect()
        ->route('admin.dashboard')
        ->with(
            'success',
            'Password berhasil diperbarui.'
        );
}

/**
 * ==========================
 * PROFIL PEMILIK
 * ==========================
 */
public function profilPemilik()
{
    if (!session()->has('id_user')) {
        return redirect('/login');
    }

    if (session('role') !== 'pemilik') {
        abort(403);
    }

    $user = User::findOrFail(session('id_user'));

    return view(
        'pemilik.profil',
        compact('user')
    );
}

/**
 * GANTI PASSWORD PEMILIK
 */
public function editPasswordPemilik()
{
    if (!session()->has('id_user')) {
        return redirect('/login');
    }

    if (session('role') !== 'pemilik') {
        abort(403);
    }

    return view('pemilik.password');
}

public function updatePasswordPemilik(Request $request)
{
    if (!session()->has('id_user')) {
        return redirect('/login');
    }

    if (session('role') !== 'pemilik') {
        abort(403);
    }

    $request->validate([
        'password_lama' => 'required',
        'password_baru' => 'required|min:6|confirmed',
    ]);

    $user = User::findOrFail(session('id_user'));

    if (!Hash::check(
        $request->password_lama,
        $user->password
    )) {

        return back()->with(
            'error',
            'Password lama tidak sesuai.'
        );
    }

    $user->update([
        'password' => Hash::make(
            $request->password_baru
        )
    ]);

    return redirect()
        ->route('pemilik.dashboard')
        ->with(
            'success',
            'Password berhasil diperbarui.'
        );
}
}
