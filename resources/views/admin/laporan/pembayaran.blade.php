@extends('layouts.app')
@section('title', 'Laporan Pembayaran SPP')
@section('page-title', 'Laporan Pembayaran SPP')
@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        {{-- Navigasi Laporan --}}
        <div class="flex gap-4 mb-5">

            <a href="{{ route('laporan.siswa') }}" class="px-4 py-2 rounded-lg font-medium
                                                    {{ request()->routeIs('laporan.siswa*')
        ? 'bg-blue-600 text-white'
        : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Laporan Siswa
            </a>

            <a href="{{ route('laporan.pembayaran') }}" class="px-4 py-2 rounded-lg font-medium
                                                    {{ request()->routeIs('laporan.pembayaran*')
        ? 'bg-green-600 text-white'
        : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Laporan Pembayaran
            </a>

            <a href="{{ route('laporan.keuangan') }}" class="px-4 py-2 rounded-lg font-medium
                                                     {{ request()->routeIs('laporan.keuangan*')
        ? 'bg-purple-600 text-white'
        : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Laporan Keuangan
            </a>

            <a href="{{ route('laporan.absensi') }}" class="px-4 py-2 rounded-lg font-medium
                        {{ request()->routeIs('laporan.absensi*')
        ? 'bg-blue-600 text-white'
        : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Laporan Absensi
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 p-6 border-b">
                <h2 class="text-2xl font-bold text-gray-800">
                    Laporan Pembayaran SPP
                </h2>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('laporan.pembayaran.excel', [
        'tanggal_awal' => request('tanggal_awal'),
        'tanggal_akhir' => request('tanggal_akhir')
    ]) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Export Excel
                    </a>
                    <a href="{{ route('laporan.pembayaran.pdf', [
        'tanggal_awal' => request('tanggal_awal'),
        'tanggal_akhir' => request('tanggal_akhir')
    ]) }}" target="_blank" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Cetak PDF
                    </a>
                </div>
            </div>

            <div class="p-6">
                {{-- Ringkasan --}}
                <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">
                    <p class="text-sm text-green-600 font-medium">
                        Total Transaksi
                    </p>
                    <p class="text-3xl font-bold text-green-700">
                        {{ $totalPembayaran }}
                    </p>
                    <p class="text-sm text-gray-500">
                        Pembayaran
                    </p>
                </div>

                {{-- Filter --}}
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 mb-6">
                    <form method="GET" action="{{ route('laporan.pembayaran') }}">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Awal
                                </label>
                                <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Akhir
                                </label>
                                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                            </div>
                            <div class="flex items-end gap-3">
                                <button type="submit"
                                    class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    Filter
                                </button>
                                <a href="{{ route('laporan.pembayaran') }}"
                                    class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                @if(request('tanggal_awal') && request('tanggal_akhir'))
                    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
                        Menampilkan data dari
                        <strong>{{ request('tanggal_awal') }}</strong>
                        sampai
                        <strong>{{ request('tanggal_akhir') }}</strong>
                    </div>
                @endif

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    No
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    ID Pembayaran
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Nama Siswa
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Periode
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Tanggal Bayar
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Jumlah
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Keterangan
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pembayaran as $item)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="px-4 py-3">
                                        {{ ($pembayaran->currentPage() - 1) * $pembayaran->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->id_pembayaran }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->siswa->nama_siswa ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->bulan }} {{ $item->tahun }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->tanggal_bayar }}
                                    </td>
                                    <td class="px-4 py-3 font-medium text-green-600">
                                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($item->status == 'Lunas')
                                            <span class="px-3 py-1 text-sm font-medium bg-green-100 text-green-700 rounded-full">
                                                Lunas
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-sm font-medium bg-red-100 text-red-700 rounded-full">
                                                Belum Lunas
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->keterangan ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">

                                        Tidak ada data pembayaran.

                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
    {{ $pembayaran->onEachSide(1)->links() }}
</div>
            </div>
        </div>
    </div>
@endsection