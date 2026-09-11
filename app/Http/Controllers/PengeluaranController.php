<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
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
     * Daftar pengeluaran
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

        $pengeluaran = Pengeluaran::when($search, function ($query) use ($search) {
                $query->where('kategori', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%");
            })
            ->orderBy($sort, $direction)
            ->paginate(5)
            ->withQueryString();

        return view(
            'admin.pengeluaran.index',
            compact(
                'pengeluaran',
                'search',
                'sort',
                'direction'
            )
        );
    }

    /**
     * Form tambah pengeluaran
     */
    public function create()
    {
        return view('admin.pengeluaran.create');
    }

    /**
     * Simpan pengeluaran
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'    => 'required|date',
            'kategori'   => 'required|string|max:50',
            'jumlah'     => 'required|numeric|min:1',
            'keterangan' => 'nullable|string'
        ]);

        $validated['created_by'] = session('role');

        $pengeluaran = Pengeluaran::create($validated);

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Menambahkan pengeluaran : ' . $pengeluaran->kategori,
        ]);

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    /**
     * Detail pengeluaran
     */
    public function show($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        return view('admin.pengeluaran.show', compact('pengeluaran'));
    }

    /**
     * Form edit pengeluaran
     */
    public function edit($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        return view('admin.pengeluaran.edit', compact('pengeluaran'));
    }

    /**
     * Update pengeluaran
     */
    public function update(Request $request, $id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        $validated = $request->validate([
            'tanggal'    => 'required|date',
            'kategori'   => 'required|string|max:50',
            'jumlah'     => 'required|numeric|min:1',
            'keterangan' => 'nullable|string'
        ]);

        $pengeluaran->update($validated);

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Mengubah pengeluaran : ' . $pengeluaran->kategori,
        ]);

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    /**
     * Hapus pengeluaran
     */
    public function destroy($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        $kategori = $pengeluaran->kategori;

        $pengeluaran->delete();

        ActivityLog::create([
            'id_user'   => session('id_user'),
            'username'  => session('username'),
            'aktivitas' => 'Menghapus pengeluaran : ' . $kategori,
        ]);

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}