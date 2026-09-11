<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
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
     * Menampilkan daftar siswa
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $sort = $request->get('sort', 'nama_siswa');

        $direction = $request->get('direction', 'asc');

        $allowedSorts = [
            'nama_siswa',
            'program_belajar',
            'kelas',
            'status'
        ];

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'nama_siswa';
        }

        $siswa = Siswa::with('user')

            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('nama_siswa', 'like', "%{$search}%")
                        ->orWhere('program_belajar', 'like', "%{$search}%")
                        ->orWhere('kelas', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");

                });

            })

            ->orderBy($sort, $direction)

            ->paginate(5)

            ->withQueryString();

        return view('admin.siswa.index', compact(
            'siswa',
            'search',
            'sort',
            'direction'
        ));
    }

    /**
     * Form tambah siswa
     */
    public function create()
    {
        return view('admin.siswa.create');
    }

    /**
     * Simpan siswa + akun login siswa
     */
    public function store(Request $request)
    {
        $request->validate([
            'username'          => 'required|unique:users,username',
            'password'          => 'required|min:6',

            'nama_siswa'        => 'required|max:100',
            'tanggal_lahir'     => 'required|date',
            'alamat'            => 'required',
            'no_hp'             => 'required|max:15',
            'nama_ortu'         => 'required|max:100',
            'pekerjaan_ortu'    => 'required|max:100',
            'program_belajar'   => 'required',
            'kelas'             => 'required',
            'tanggal_daftar'    => 'required|date',
            'status'            => 'required'
        ]);

        DB::beginTransaction();

        try {

            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role'     => 'siswa'
            ]);

            $siswa = Siswa::create([
                'id_user'          => $user->id_user,
                'nama_siswa'       => $request->nama_siswa,
                'tanggal_lahir'    => $request->tanggal_lahir,
                'alamat'           => $request->alamat,
                'no_hp'            => $request->no_hp,
                'nama_ortu'        => $request->nama_ortu,
                'pekerjaan_ortu'   => $request->pekerjaan_ortu,
                'program_belajar'  => $request->program_belajar,
                'kelas'            => $request->kelas,
                'tanggal_daftar'   => $request->tanggal_daftar,
                'status'           => $request->status,
            ]);

            ActivityLog::create([
                'id_user'   => session('id_user'),
                'username'  => session('username'),
                'aktivitas' => 'Menambahkan siswa : ' . $siswa->nama_siswa,
            ]);

            DB::commit();

            return redirect()
                ->route('siswa.index')
                ->with('success', 'Data siswa berhasil ditambahkan.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Detail siswa
     */
    public function show($id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);

        return view('admin.siswa.show', compact('siswa'));
    }

    /**
     * Form edit siswa
     */
    public function edit($id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);

        return view('admin.siswa.edit', compact('siswa'));
    }

    /**
     * Update siswa
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);

        $request->validate([
            'nama_siswa'       => 'required|max:100',
            'tanggal_lahir'    => 'required|date',
            'alamat'           => 'required',
            'no_hp'            => 'required|max:15',
            'nama_ortu'        => 'required|max:100',
            'pekerjaan_ortu'   => 'required|max:100',
            'program_belajar'  => 'required',
            'kelas'            => 'required',
            'tanggal_daftar'   => 'required|date',
            'status'           => 'required'
        ]);

        $siswa->update([
            'nama_siswa'       => $request->nama_siswa,
            'tanggal_lahir'    => $request->tanggal_lahir,
            'alamat'           => $request->alamat,
            'no_hp'            => $request->no_hp,
            'nama_ortu'        => $request->nama_ortu,
            'pekerjaan_ortu'   => $request->pekerjaan_ortu,
            'program_belajar'  => $request->program_belajar,
            'kelas'            => $request->kelas,
            'tanggal_daftar'   => $request->tanggal_daftar,
            'status'           => $request->status,
        ]);

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Mengubah siswa : ' . $siswa->nama_siswa,
        ]);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Hapus siswa dan akun login
     */
    public function destroy($id)
{
    DB::beginTransaction();

    try {

        $siswa = Siswa::findOrFail($id);

        // Cek apakah siswa sudah pernah melakukan pembayaran
        if ($siswa->pembayaranSpp()->exists()) {

            return redirect()
                ->route('siswa.index')
                ->with(
                    'error',
                    'Siswa memiliki riwayat pembayaran dan tidak dapat dihapus. Ubah status menjadi Nonaktif.'
                );
        }

        $namaSiswa = $siswa->nama_siswa;

        $user = User::find($siswa->id_user);

        $siswa->delete();

        if ($user) {
            $user->delete();
        }

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Menghapus siswa : ' . $namaSiswa,
        ]);

        DB::commit();

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()
            ->with('error', $e->getMessage());
    }
}
}