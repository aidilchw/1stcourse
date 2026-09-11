<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PemasukanController extends Controller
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
     * Daftar pemasukan
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $sort = $request->get('sort', 'tanggal');

        $direction = $request->get('direction', 'desc');

        $allowedSorts = [
            'tanggal',
            'jumlah'
        ];

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'tanggal';
        }

        $pemasukan = Pemasukan::when($search, function ($query) use ($search) {

            $query->where('sumber_pemasukan', 'like', "{$search}%")
                ->orWhere('keterangan', 'like', "{$search}%")
                ->orWhere('tanggal', 'like', "{$search}%");

        })

        ->orderBy($sort, $direction)

        ->paginate(5)

        ->withQueryString();

        return view(
            'admin.pemasukan.index',
            compact(
                'pemasukan',
                'search',
                'sort',
                'direction'
            )
        );
    }

    /**
     * Form tambah pemasukan
     */
    public function create()
    {
        return view('admin.pemasukan.create');
    }

    /**
     * Simpan pemasukan
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'           => 'required|date',
            'sumber_pemasukan'  => 'required|max:50',
            'jumlah'            => 'required|numeric|min:1',
            'keterangan'        => 'nullable'
        ]);

            $pemasukan = Pemasukan::create([
                'tanggal'           => $request->tanggal,
                'sumber_pemasukan'  => $request->sumber_pemasukan,
                'jumlah'            => $request->jumlah,
                'keterangan'        => $request->keterangan,
                'id_pembayaran'     => null,
                'created_by'        => session('role')
            ]);

            ActivityLog::create([
                'id_user'   => session('id_user'),
                'username'  => session('username'),
                'aktivitas' => 'Menambahkan pemasukan : ' . $pemasukan->sumber_pemasukan,
            ]);

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil ditambahkan.');
    }

    /**
     * Detail pemasukan
     */
    public function show($id)
    {
        $pemasukan = Pemasukan::findOrFail($id);

        return view('admin.pemasukan.show', compact('pemasukan'));
    }

    /**
     * Form edit pemasukan
     */
    public function edit($id)
    {
        $pemasukan = Pemasukan::findOrFail($id);

        return view('admin.pemasukan.edit', compact('pemasukan'));
    }

    /**
     * Update pemasukan
     */
    public function update(Request $request, $id)
    {
        $pemasukan = Pemasukan::findOrFail($id);

        $request->validate([
            'tanggal'           => 'required|date',
            'sumber_pemasukan'  => 'required|max:50',
            'jumlah'            => 'required|numeric|min:1',
            'keterangan'        => 'nullable'
        ]);

        $pemasukan->update([
            'tanggal'           => $request->tanggal,
            'sumber_pemasukan'  => $request->sumber_pemasukan,
            'jumlah'            => $request->jumlah,
            'keterangan'        => $request->keterangan,
        ]);

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Mengubah pemasukan : ' . $pemasukan->sumber_pemasukan,
        ]);

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil diperbarui.');
    }

    /**
     * Hapus pemasukan
     */
        public function destroy($id)
        {
            $pemasukan = Pemasukan::findOrFail($id);

            if ($pemasukan->id_pembayaran != null) {

                return back()->with(
                    'error',
                    'Pemasukan dari pembayaran SPP tidak dapat dihapus dari menu pemasukan.'
                );
            }

            $sumberPemasukan = $pemasukan->sumber_pemasukan;

            $pemasukan->delete();

            ActivityLog::create([
                'id_user'   => session('id_user'),
                'username'  => session('username'),
                'aktivitas' => 'Menghapus pemasukan : ' . $sumberPemasukan,
            ]);

            return redirect()
                ->route('pemasukan.index')
                ->with('success', 'Pemasukan berhasil dihapus.');
        }
}