<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\PembayaranSpp;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Absensi;
use Illuminate\Http\Request;
use App\Exports\SiswaExport;
use App\Exports\AbsensiExport;
use App\Exports\PembayaranExport;
use App\Exports\KeuanganExport;
use App\Exports\PemasukanExport;
use App\Exports\PengeluaranExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Pagination\LengthAwarePaginator;

class LaporanController extends Controller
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
     * Laporan Data Siswa
     */
public function siswa()
{
    $totalSiswa = Siswa::count();

    $siswa = Siswa::orderBy('nama_siswa')
        ->paginate(10)
        ->withQueryString();

    return view(
        'admin.laporan.siswa',
        compact(
            'siswa',
            'totalSiswa'
        )
    );
}

    /**
     * Laporan Pembayaran SPP
     */
    public function pembayaran(Request $request)
{
    $query = PembayaranSpp::with('siswa');

    if ($request->tanggal_awal && $request->tanggal_akhir) {

        $query->whereBetween(
            'tanggal_bayar',
            [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]
        );
    }

    $totalPembayaran = (clone $query)->count();

    $pembayaran = $query
        ->orderBy('tanggal_bayar', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view(
        'admin.laporan.pembayaran',
        compact(
            'pembayaran',
            'totalPembayaran'
        )
    );
}

/**
 * Laporan Absensi
 */
public function absensi(Request $request)
{
    $siswa = Siswa::orderBy('nama_siswa')->get();

    $rekap = collect();

    foreach ($siswa as $item) {

        $absensiSiswa = Absensi::where(
            'id_siswa',
            $item->id_siswa
        );

        // Filter tanggal
        if (
            $request->filled('tanggal_awal') &&
            $request->filled('tanggal_akhir')
        ) {

            $absensiSiswa->whereBetween(
                'tanggal',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );
        }

        $rekap->push([
            'nama_siswa'      => $item->nama_siswa,
            'program_belajar' => $item->program_belajar,
            'kelas'           => $item->kelas,

            'hadir' => (clone $absensiSiswa)
                ->where('status', 'Hadir')
                ->count(),

            'izin' => (clone $absensiSiswa)
                ->where('status', 'Izin')
                ->count(),

            'sakit' => (clone $absensiSiswa)
                ->where('status', 'Sakit')
                ->count(),

            'alpa' => (clone $absensiSiswa)
                ->where('status', 'Alpa')
                ->count(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    $perPage = 5;

    $currentPage = LengthAwarePaginator::resolveCurrentPage();

    $currentItems = $rekap
        ->slice(
            ($currentPage - 1) * $perPage,
            $perPage
        )
        ->values();

    $rekap = new LengthAwarePaginator(
        $currentItems,
        $rekap->count(),
        $perPage,
        $currentPage,
        [
            'path' => request()->url(),
            'query' => request()->query(),
        ]
    );

    return view(
        'admin.laporan.absensi',
        compact('rekap')
    );
}

public function exportAbsensi(Request $request)
{
    return Excel::download(

        new AbsensiExport(
            $request->tanggal_awal,
            $request->tanggal_akhir
        ),

        'laporan_absensi.xlsx'
    );
}

public function pdfAbsensi(Request $request)
{
    $siswa = Siswa::orderBy('nama_siswa')->get();

    $rekap = [];

    foreach ($siswa as $item) {

        $absensiSiswa = Absensi::where(
            'id_siswa',
            $item->id_siswa
        );

        if (
            $request->filled('tanggal_awal') &&
            $request->filled('tanggal_akhir')
        ) {

            $absensiSiswa->whereBetween(
                'tanggal',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );
        }

        $rekap[] = [
            'nama_siswa'      => $item->nama_siswa,
            'program_belajar' => $item->program_belajar,
            'kelas'           => $item->kelas,

            'hadir' => (clone $absensiSiswa)
                ->where('status', 'Hadir')
                ->count() ?: '-',

            'izin' => (clone $absensiSiswa)
                ->where('status', 'Izin')
                ->count() ?: '-',

            'sakit' => (clone $absensiSiswa)
                ->where('status', 'Sakit')
                ->count() ?: '-',

            'alpa' => (clone $absensiSiswa)
                ->where('status', 'Alpa')
                ->count() ?: '-',
        ];
    }

    $tanggalAwal = $request->tanggal_awal;
    $tanggalAkhir = $request->tanggal_akhir;

    $pdf = Pdf::loadView(
        'admin.laporan.pdf.absensi',
        compact(
            'rekap',
            'tanggalAwal',
            'tanggalAkhir'
        )
    )->setPaper('a4', 'landscape');

    return $pdf->stream('laporan_absensi.pdf');
}



 /* Laporan Keuangan*/
    public function keuangan(Request $request)
    {
        $queryPemasukan = Pemasukan::query();

        $queryPengeluaran = Pengeluaran::query();

        if ($request->tanggal_awal && $request->tanggal_akhir) {

            $queryPemasukan->whereBetween(
                'tanggal',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );

            $queryPengeluaran->whereBetween(
                'tanggal',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );
        }

        // Total mengikuti filter tanggal saja
        $totalPemasukan = (clone $queryPemasukan)->sum('jumlah');

        $totalPengeluaran = (clone $queryPengeluaran)->sum('jumlah');

        $saldo = $totalPemasukan - $totalPengeluaran;

        $pemasukan = collect();

        $pengeluaran = collect();

        // Filter tabel berdasarkan jenis
        if ($request->jenis == 'pemasukan') {

            $pemasukan = $queryPemasukan
                ->orderBy('tanggal', 'desc')
                ->get();

        } elseif ($request->jenis == 'pengeluaran') {

            $pengeluaran = $queryPengeluaran
                ->orderBy('tanggal', 'desc')
                ->get();

        } else {

            $pemasukan = $queryPemasukan
                ->orderBy('tanggal', 'desc')
                ->get();

            $pengeluaran = $queryPengeluaran
                ->orderBy('tanggal', 'desc')
                ->get();
        }

        $transaksiKeuangan = collect();

        foreach ($pemasukan as $item) {

            $transaksiKeuangan->push([
                'tanggal' => $item->tanggal,
                'jenis' => 'Pemasukan',
                'sumber' => $item->sumber_pemasukan,
                'jumlah' => $item->jumlah,
                'keterangan' => $item->keterangan,
            ]);
        }

        foreach ($pengeluaran as $item) {

            $transaksiKeuangan->push([
                'tanggal' => $item->tanggal,
                'jenis' => 'Pengeluaran',
                'sumber' => $item->kategori,
                'jumlah' => $item->jumlah,
                'keterangan' => $item->keterangan,
            ]);
        }

        $transaksiKeuangan = $transaksiKeuangan
            ->sortByDesc('tanggal')
            ->values();

            $perPage = 10;

$currentPage = LengthAwarePaginator::resolveCurrentPage();

$currentItems = $transaksiKeuangan
    ->slice(
        ($currentPage - 1) * $perPage,
        $perPage
    )
    ->values();

$transaksiKeuangan = new LengthAwarePaginator(
    $currentItems,
    $transaksiKeuangan->count(),
    $perPage,
    $currentPage,
    [
        'path' => request()->url(),
        'query' => request()->query(),
    ]
);

return view(
    'admin.laporan.keuangan',
    compact(
        'transaksiKeuangan',
        'totalPemasukan',
        'totalPengeluaran',
        'saldo'
    )
);

        return view(
            'admin.laporan.keuangan',
            compact(
                'transaksiKeuangan',
                'totalPemasukan',
                'totalPengeluaran',
                'saldo'
            )
        );
    }

    //* Export Laporan Siswa ke Excel dan PDF
    public function exportSiswa()
    {
        return Excel::download(
            new SiswaExport,
            'laporan_siswa.xlsx'
        );
    }

    public function pdfSiswa()
    {
        $siswa = Siswa::orderBy('nama_siswa')->get();

        $pdf = Pdf::loadView(
            'admin.laporan.pdf.siswa',
            compact('siswa')
        )->setPaper('a4', 'landscape');

        return $pdf->stream('laporan_siswa.pdf');
    }

    public function exportPembayaran(Request $request)
    {
        return Excel::download(

            new PembayaranExport(
                $request->tanggal_awal,
                $request->tanggal_akhir
            ),

            'laporan_pembayaran.xlsx'
        );
    }

    public function pdfPembayaran(Request $request)
    {
        $query = PembayaranSpp::with('siswa');

        if ($request->tanggal_awal && $request->tanggal_akhir) {

            $query->whereBetween(
                'tanggal_bayar',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );
        }

        $pembayaran = $query
            ->orderBy('tanggal_bayar', 'desc')
            ->get();

        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $pdf = Pdf::loadView(
            'admin.laporan.pdf.pembayaran',
            compact(
                'pembayaran',
                'tanggalAwal',
                'tanggalAkhir'
            )
        );

        return $pdf->stream('laporan_pembayaran.pdf');
    }

    public function exportKeuangan(Request $request)
    {
        return Excel::download(

            new KeuanganExport(
                $request->tanggal_awal,
                $request->tanggal_akhir,
                $request->jenis
            ),

            'laporan_keuangan.xlsx'
        );
    }

public function exportPemasukan(Request $request)
{
    return Excel::download(

        new PemasukanExport(
            $request->tanggal_awal,
            $request->tanggal_akhir
        ),

        'laporan_pemasukan.xlsx'
    );
}


public function exportPengeluaran(Request $request)
{
    return Excel::download(

        new PengeluaranExport(
            $request->tanggal_awal,
            $request->tanggal_akhir
        ),

        'laporan_pengeluaran.xlsx'
    );
}

    public function pdfKeuangan(Request $request)
    {
        $queryPemasukan = Pemasukan::query();

        $queryPengeluaran = Pengeluaran::query();

        if ($request->tanggal_awal && $request->tanggal_akhir) {

            $queryPemasukan->whereBetween(
                'tanggal',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );

            $queryPengeluaran->whereBetween(
                'tanggal',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );
        }

        $pemasukan = $queryPemasukan
            ->orderBy('tanggal', 'desc')
            ->get();

        $pengeluaran = $queryPengeluaran
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPemasukan = $pemasukan->sum('jumlah');

        $totalPengeluaran = $pengeluaran->sum('jumlah');

        $saldo = $totalPemasukan - $totalPengeluaran;

        $tanggalAwal = $request->tanggal_awal;

        $tanggalAkhir = $request->tanggal_akhir;

        $pdf = Pdf::loadView(
            'admin.laporan.pdf.keuangan',
            compact(
                'pemasukan',
                'pengeluaran',
                'totalPemasukan',
                'totalPengeluaran',
                'saldo',
                'tanggalAwal',
                'tanggalAkhir'
            )
        );

        return $pdf->stream('laporan_keuangan.pdf');
    }
}