<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AbsensiController extends Controller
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
     * Daftar absensi
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $sort = $request->get('sort', 'tanggal');

        $direction = $request->get('direction', 'desc');

        $allowedSorts = [
            'tanggal',
            'status'
        ];

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'tanggal';
        }

        $absensi = Absensi::with('siswa')

            ->when($search, function ($query) use ($search) {

                $query->whereHas('siswa', function ($q) use ($search) {

                    $q->where('nama_siswa', 'like', "{$search}%")
                        ->orWhere('program_belajar', 'like', "{$search}%")
                        ->orWhere('kelas', 'like', "{$search}%");

                })

                ->orWhere('status', 'like', "{$search}%");

            })

            ->orderBy($sort, $direction)

            ->paginate(5)

            ->withQueryString();

        return view(
            'admin.absensi.index',
            compact(
                'absensi',
                'search',
                'sort',
                'direction'
            )
        );
    }

    /**
     * Form tambah absensi
     */
    public function create()
    {
        $siswa = Siswa::orderBy('nama_siswa')->get();

        return view('admin.absensi.create', compact('siswa'));
    }

    /**
     * Simpan absensi
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_siswa'   => 'required',
            'tanggal'    => 'required|date',
            'status'     => 'required',
            'keterangan' => 'nullable'
        ]);

        // Cek absensi ganda
        $cekAbsensi = Absensi::where('id_siswa', $request->id_siswa)
            ->whereDate('tanggal', $request->tanggal)
            ->exists();

        if ($cekAbsensi) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Siswa sudah diabsen pada tanggal tersebut.'
                );
        }

        $absensi = Absensi::create([
            'id_siswa'   => $request->id_siswa,
            'tanggal'    => $request->tanggal,
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        $siswa = Siswa::find($request->id_siswa);

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Menambahkan absensi : ' . $siswa->nama_siswa,
        ]);

        return redirect()
            ->route('absensi.index')
            ->with('success', 'Data absensi berhasil ditambahkan.');
    }

    /**
     * Detail absensi
     */
    public function show($id)
    {
        $absensi = Absensi::with('siswa')
            ->findOrFail($id);

        return view('admin.absensi.show', compact('absensi'));
    }

    /**
     * Form edit absensi
     */
    public function edit($id)
    {
        $absensi = Absensi::findOrFail($id);

        $siswa = Siswa::orderBy('nama_siswa')->get();

        return view(
            'admin.absensi.edit',
            compact('absensi', 'siswa')
        );
    }

    /**
     * Update absensi
     */
    public function update(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $request->validate([
            'id_siswa'   => 'required',
            'tanggal'    => 'required|date',
            'status'     => 'required',
            'keterangan' => 'nullable'
        ]);

        // Cek absensi ganda selain data yang sedang diedit
        $cekAbsensi = Absensi::where('id_siswa', $request->id_siswa)
            ->whereDate('tanggal', $request->tanggal)
            ->where('id_absensi', '!=', $id)
            ->exists();

        if ($cekAbsensi) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Siswa sudah memiliki absensi pada tanggal tersebut.'
                );
        }

        $absensi->update([
            'id_siswa'   => $request->id_siswa,
            'tanggal'    => $request->tanggal,
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        $siswa = Siswa::find($request->id_siswa);

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Mengubah absensi : ' . $siswa->nama_siswa,
        ]);

        return redirect()
            ->route('absensi.index')
            ->with('success', 'Data absensi berhasil diperbarui.');
    }

    /**
     * Hapus absensi
     */
        public function destroy($id)
        {
            $absensi = Absensi::findOrFail($id);

            $namaSiswa = $absensi->siswa->nama_siswa ?? 'Siswa Tidak Diketahui';

            $absensi->delete();

            ActivityLog::create([
                'id_user'   => session('id_user'),
                'username'  => session('username'),
                'aktivitas' => 'Menghapus absensi : ' . $namaSiswa,
            ]);

            return redirect()
                ->route('absensi.index')
                ->with('success', 'Data absensi berhasil dihapus.');
        }
}
