@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('page-title', 'Laporan Keuangan')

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

            <div class="p-6 border-b">

                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-5">

                    <div>

                        <h2 class="text-2xl font-bold text-gray-800">
                            Laporan Keuangan
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Ringkasan pemasukan, pengeluaran dan saldo keuangan.
                        </p>

                    </div>

                    <div class="flex gap-2">

                        <a href="{{ route('laporan.keuangan.excel', [
        'tanggal_awal' => request('tanggal_awal'),
        'tanggal_akhir' => request('tanggal_akhir'),
        'jenis' => request('jenis')
    ]) }}"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Export Excel
                        </a>

                        <a href="{{ route('laporan.keuangan.pdf', [
        'tanggal_awal' => request('tanggal_awal'),
        'tanggal_akhir' => request('tanggal_akhir'),
        'jenis' => request('jenis')
    ]) }}"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-green-700 transition">
                            Cetak PDF

                        </a>

                    </div>

                </div>

            </div>

            <div class="p-6">

                {{-- Filter --}}
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 mb-8">

                    <form method="GET" action="{{ route('laporan.keuangan') }}">

                        <div class="flex flex-wrap items-end gap-4">

                            {{-- Tanggal Awal --}}
                            <div class="w-full sm:w-56">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Awal
                                </label>

                                <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2">

                            </div>

                            {{-- Tanggal Akhir --}}
                            <div class="w-full sm:w-56">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Akhir
                                </label>

                                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2">

                            </div>

                            {{-- Jenis Transaksi --}}
                            <div class="w-full sm:w-56">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jenis Transaksi
                                </label>

                                <select name="jenis" class="w-full border border-gray-300 rounded-lg px-3 py-2">

                                    <option value="">
                                        Semua Transaksi
                                    </option>

                                    <option value="pemasukan" {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>
                                        Pemasukan
                                    </option>

                                    <option value="pengeluaran" {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>
                                        Pengeluaran
                                    </option>

                                </select>

                            </div>

                            {{-- Tombol --}}
                            <div class="flex gap-2">

                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    Filter
                                </button>

                                <a href="{{ route('laporan.keuangan') }}"
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                    Reset
                                </a>

                            </div>

                        </div>

                    </form>

                </div>

                {{-- Ringkasan --}}
                <div class="mb-6">

                    <div class="grid md:grid-cols-3 gap-6 mb-5">

                        <div class="bg-green-50 border border-green-500 rounded-2xl p-5 text-center">

                            <p class="text-sm text-gray-500">
                                Total Pemasukan
                            </p>

                            <h3 class="text-2xl font-bold text-green-600 mt-2">
                                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                            </h3>

                        </div>

                        <div class="bg-red-50 border border-red-500 rounded-2xl p-5 text-center">

                            <p class="text-sm text-gray-500">
                                Total Pengeluaran
                            </p>

                            <h3 class="text-2xl font-bold text-red-600 mt-2">
                                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                            </h3>

                        </div>

                        <div class="bg-blue-50 border border-blue-500 rounded-2xl p-5 text-center">

                            <p class="text-sm text-gray-500">
                                Saldo
                            </p>

                            <h3 class="text-2xl font-bold text-blue-600 mt-2">
                                Rp {{ number_format($saldo, 0, ',', '.') }}
                            </h3>

                        </div>

                    </div>

                    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

                        <div class="p-6 border-b">

                            <h3 class="text-xl font-bold text-gray-800">
                                Data Keuangan
                            </h3>

                        </div>

                        <div class="overflow-x-auto">

                            <table class="min-w-full border border-gray-200">

                                <thead class="bg-slate-800">

                                    <tr>

                                        <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                                            No
                                        </th>

                                        <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                                            Tanggal
                                        </th>

                                        <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                                            Jenis
                                        </th>

                                        <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                                            Sumber
                                        </th>

                                        <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                                            Jumlah
                                        </th>

                                        <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                                            Keterangan
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($transaksiKeuangan as $item)

                                        <tr class="border-b hover:bg-gray-50">

                                            <td class="px-4 py-3">
                                                {{ ($transaksiKeuangan->currentPage() - 1) * $transaksiKeuangan->perPage() + $loop->iteration }}
                                            </td>

                                            <td class="px-4 py-3">
                                                {{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}
                                            </td>

                                            <td class="px-4 py-3">

                                                @if($item['jenis'] == 'Pemasukan')

                                                    <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                                        Pemasukan
                                                    </span>

                                                @else

                                                    <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                                        Pengeluaran
                                                    </span>

                                                @endif

                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $item['sumber'] }}
                                            </td>

                                            <td class="px-4 py-3 font-medium">

                                                @if($item['jenis'] == 'Pemasukan')

                                                    <span class="text-green-600">
                                                        Rp {{ number_format($item['jumlah'], 0, ',', '.') }}
                                                    </span>

                                                @else

                                                    <span class="text-red-600">
                                                        Rp {{ number_format($item['jumlah'], 0, ',', '.') }}
                                                    </span>

                                                @endif

                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $item['keterangan'] ?? '-' }}
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                                Tidak ada data keuangan.
                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        <div class="px-6 py-4 border-t bg-white">
    {{ $transaksiKeuangan->onEachSide(1)->links() }}
</div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection