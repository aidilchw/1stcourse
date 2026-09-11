@extends('layouts.app')

@section('title', 'Laporan Data Siswa')

@section('page-title', 'Laporan Data Siswa')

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
                    Laporan Data Siswa
                </h2>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('laporan.siswa.excel') }}"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Export Excel
                    </a>
                    <a href="{{ route('laporan.siswa.pdf') }}" target="_blank"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Cetak PDF
                    </a>
                </div>
            </div>

            <div class="p-6">
                {{-- Ringkasan --}}
                <div class="mb-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
                    <p class="text-sm text-blue-600 font-medium">
                        Total Siswa
                    </p>
                    <p class="text-3xl font-bold text-blue-700">
                        {{ $totalSiswa ?? count($siswa) }}
                    </p>
                    <p class="text-sm text-gray-500">
                        Orang
                    </p>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    No
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Nama Siswa
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Program
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Kelas
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    No HP
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Nama Orang Tua
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">
                                    Status
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswa as $item)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="px-4 py-3">
                                        {{ ($siswa->currentPage() - 1) * $siswa->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-800">
                                        {{ $item->nama_siswa }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->program_belajar }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->kelas }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->no_hp }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->nama_ortu }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($item->status == 'Aktif')
                                            <span class="px-3 py-1 text-sm font-medium bg-green-100 text-green-700 rounded-full">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-sm font-medium bg-red-100 text-red-700 rounded-full">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                        Tidak ada data siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
    {{ $siswa->onEachSide(1)->links() }}
</div>
            </div>
        </div>
    </div>
@endsection