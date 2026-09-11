@extends('layouts.app')

@section('title', 'Laporan Absensi')

@section('page-title', 'Laporan Absensi')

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

            {{-- Header --}}
            <div class="p-6 border-b">

                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-5">

                    <div>

                        <h2 class="text-2xl font-bold text-gray-800">
                            Laporan Absensi Siswa
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Rekap kehadiran siswa berdasarkan periode yang dipilih.
                        </p>

                    </div>

                    <div class="flex gap-2">

                        <a href="{{ route('laporan.absensi.excel', [
        'tanggal_awal' => request('tanggal_awal'),
        'tanggal_akhir' => request('tanggal_akhir')
    ]) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">

                            Export Excel

                        </a>

                        <a href="{{ route('laporan.absensi.pdf', [
        'tanggal_awal' => request('tanggal_awal'),
        'tanggal_akhir' => request('tanggal_akhir')
    ]) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">

                            Cetak PDF

                        </a>

                    </div>

                </div>

            </div>

            <div class="p-6">

                {{-- Filter --}}
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 mb-8">

                    <form method="GET" action="{{ route('laporan.absensi') }}">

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

                            {{-- Tombol --}}
                            <div class="flex gap-2">

                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    Filter
                                </button>

                                <a href="{{ route('laporan.absensi') }}"
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                    Reset
                                </a>

                            </div>

                        </div>

                    </form>

                </div>

                {{-- Tabel Rekap --}}
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

                    <div class="p-6 border-b">

                        <h3 class="text-xl font-bold text-gray-800">
                            Rekap Absensi Siswa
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
                                        Nama Siswa
                                    </th>

                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                                        Program
                                    </th>

                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                                        Kelas
                                    </th>

                                    <th class="px-4 py-3 text-center text-sm font-semibold text-white">
                                        Hadir
                                    </th>

                                    <th class="px-4 py-3 text-center text-sm font-semibold text-white">
                                        Izin
                                    </th>

                                    <th class="px-4 py-3 text-center text-sm font-semibold text-white">
                                        Sakit
                                    </th>

                                    <th class="px-4 py-3 text-center text-sm font-semibold text-white">
                                        Alpa
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($rekap as $item)

                                    <tr class="border-b hover:bg-gray-50">

                                        <td class="px-4 py-3">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $item['nama_siswa'] }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $item['program_belajar'] }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $item['kelas'] }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            {{ $item['hadir'] }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            {{ $item['izin'] }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            {{ $item['sakit'] }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            {{ $item['alpa'] }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">

                                            Tidak ada data absensi.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    @if(method_exists($rekap, 'links'))

                        <div class="p-4 border-t">
                            {{ $rekap->links() }}
                        </div>

                    @endif


                </div>

            </div>

        </div>

    </div>

@endsection