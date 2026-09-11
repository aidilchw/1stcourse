<?php

namespace App\Http\Controllers;
use App\Models\PembayaranSpp;
use App\Models\ActivityLog;
use App\Models\Pemasukan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranSppController extends Controller
{

    public function __construct()
    {
        if (!session()->has('id_user')) {
            abort(403);
        }

        if (
            session('role') !== 'admin' &&
            session('role') !== 'pemilik'
        ) {
            abort(403);
        }
    }
    /**
     * Daftar pembayaran
     */
public function index(Request $request)
{
    $search = $request->search;

    $sort = $request->get('sort', 'nama_siswa');

    $direction = $request->get('direction', 'asc');

    $allowedSorts = [
        'nama_siswa',
        'program_belajar',
        'kelas'
    ];

    if (!in_array($sort, $allowedSorts)) {
        $sort = 'nama_siswa';
    }

    $siswa = Siswa::with('pembayaranSpp')
        ->has('pembayaranSpp')

        ->when($search, function ($query) use ($search) {

            $query->where(function ($q) use ($search) {

                $q->where('nama_siswa', 'like', "{$search}%")
                    ->orWhere('program_belajar', 'like', "{$search}%")
                    ->orWhere('kelas', 'like', "{$search}%");

            });

        })

        ->orderBy($sort, $direction)

        ->paginate(5)

        ->withQueryString();

    return view(
        'admin.pembayaran.index',
        compact(
            'siswa',
            'search',
            'sort',
            'direction'
        )
    );
}

    /**
     * Form pembayaran
     */
    public function create(Request $request)
    {
        $siswa = Siswa::orderBy('nama_siswa')->get();

        $selectedSiswa = $request->id_siswa;

        return view(
            'admin.pembayaran.create',
            compact('siswa', 'selectedSiswa')
        );
    }

    /**
     * Simpan pembayaran
     */
public function store(Request $request)
{
    $request->validate([
        'id_siswa'       => 'required',
        'bulan'          => 'required',
        'tahun'          => 'required|numeric',
        'tanggal_bayar'  => 'required|date',
        'jumlah'         => 'required|numeric|min:1',
        'keterangan'     => 'nullable'
    ]);

    $cek = PembayaranSpp::where('id_siswa', $request->id_siswa)
        ->where('bulan', $request->bulan)
        ->where('tahun', $request->tahun)
        ->exists();

    if ($cek) {
        return back()
            ->withInput()
            ->with('error', 'SPP untuk bulan dan tahun tersebut sudah dibayar.');
    }

    DB::beginTransaction();

    try {

        $last = PembayaranSpp::orderBy(
            'id_pembayaran',
            'desc'
        )->first();

        if (!$last) {

            $idPembayaran = 'SPP001';

        } else {

            $nomor = (int) substr(
                $last->id_pembayaran,
                3
            );

            $idPembayaran = 'SPP' .
                str_pad(
                    $nomor + 1,
                    3,
                    '0',
                    STR_PAD_LEFT
                );
        }

        $pembayaran = PembayaranSpp::create([
            'id_pembayaran' => $idPembayaran,
            'id_siswa'      => $request->id_siswa,
            'bulan'         => $request->bulan,
            'tahun'         => $request->tahun,
            'tanggal_bayar' => $request->tanggal_bayar,
            'jumlah'        => $request->jumlah,
            'status'        => 'Lunas',
            'keterangan'    => $request->keterangan,
        ]);

        $siswa = Siswa::findOrFail($request->id_siswa);

        Pemasukan::create([
            'id_pembayaran'    => $pembayaran->id_pembayaran,
            'tanggal'          => $request->tanggal_bayar,
            'sumber_pemasukan' => 'SPP ' . $siswa->nama_siswa,
            'jumlah'           => $request->jumlah,
            'keterangan'       => $request->bulan . ' ' . $request->tahun,
            'created_by'       => session('role'),
        ]);

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Menambahkan pembayaran SPP : ' . $siswa->nama_siswa,
        ]);

        DB::commit();

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil disimpan.');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()
            ->withInput()
            ->with('error', $e->getMessage());
    }
}
    /**
     * Detail pembayaran
     */
    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);

        $pembayaran = PembayaranSpp::where('id_siswa', $id)
            ->orderBy('tanggal_bayar', 'desc')
            ->paginate(5);

        return view(
            'admin.pembayaran.show',
            compact(
                'siswa',
                'pembayaran'
            )
        );
    }

    /**
     * Form edit pembayaran
     */
    public function edit($id)
    {
        $pembayaran = PembayaranSpp::findOrFail($id);

        $siswa = Siswa::orderBy('nama_siswa')->get();

        return view(
            'admin.pembayaran.edit',
            compact('pembayaran', 'siswa')
        );
    }

    /**
     * Update pembayaran
     */
public function update(Request $request, $id)
{
    $pembayaran = PembayaranSpp::findOrFail($id);

    $request->validate([
        'id_siswa'       => 'required',
        'bulan'          => 'required',
        'tahun'          => 'required|numeric',
        'tanggal_bayar'  => 'required|date',
        'jumlah'         => 'required|numeric|min:1',
        'keterangan'     => 'nullable'
    ]);

    $cek = PembayaranSpp::where('id_siswa', $request->id_siswa)
        ->where('bulan', $request->bulan)
        ->where('tahun', $request->tahun)
        ->where('id_pembayaran', '!=', $pembayaran->id_pembayaran)
        ->exists();

    if ($cek) {
        return back()
            ->withInput()
            ->with('error', 'SPP untuk bulan dan tahun tersebut sudah dibayar.');
    }

    DB::beginTransaction();

    try {

        $pembayaran->update([
            'id_siswa'      => $request->id_siswa,
            'bulan'         => $request->bulan,
            'tahun'         => $request->tahun,
            'tanggal_bayar' => $request->tanggal_bayar,
            'jumlah'        => $request->jumlah,
            'keterangan'    => $request->keterangan,
        ]);

        $siswa = Siswa::findOrFail($request->id_siswa);

        Pemasukan::where(
            'id_pembayaran',
            $pembayaran->id_pembayaran
        )->update([
            'tanggal'          => $request->tanggal_bayar,
            'sumber_pemasukan' => 'SPP ' . $siswa->nama_siswa,
            'jumlah'           => $request->jumlah,
            'keterangan'       => $request->bulan . ' ' . $request->tahun,
        ]);

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Mengubah pembayaran SPP : ' . $siswa->nama_siswa,
        ]);

        DB::commit();

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diperbarui.');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()
            ->withInput()
            ->with('error', $e->getMessage());
    }
}

    /**
     * Hapus pembayaran
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $pembayaran = PembayaranSpp::findOrFail($id);

            $siswa = Siswa::find($pembayaran->id_siswa);

            $namaSiswa = $siswa
                ? $siswa->nama_siswa
                : 'Siswa Tidak Diketahui';

            Pemasukan::where(
                'id_pembayaran',
                $pembayaran->id_pembayaran
            )->delete();

            $pembayaran->delete();

            ActivityLog::create([
                'id_user'   => session('id_user'),
                'username'  => session('username'),
                'aktivitas' => 'Menghapus pembayaran SPP : ' . $namaSiswa,
            ]);

            DB::commit();

            return redirect()
                ->route('pembayaran.index')
                ->with('success', 'Data pembayaran berhasil dihapus.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->with('error', $e->getMessage());
        }
    }

    public function struk($id)
{
    $pembayaran = PembayaranSpp::with('siswa')
        ->findOrFail($id);

    $petugas = session('username');

    return view(
        'admin.pembayaran.struk',
        compact(
            'pembayaran',
            'petugas'
        )
    );
}
}