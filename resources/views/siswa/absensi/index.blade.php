@extends('layouts.app')

@section('title', 'Riwayat Absensi')

@section('page-title', 'Riwayat Absensi')

@section('content')

<div class="bg-slate-200 px-6 sm:px-8 py-6 min-h-screen">

    <div class="max-w-6xl mx-auto">

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">

            <div class="p-6 border-b border-slate-200">

                <h2 class="text-2xl font-bold text-gray-800">
                    Riwayat Absensi Saya
                </h2>

            </div>

            <div class="p-6">

                {{-- Ringkasan --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

                    <div class="bg-green-50 border border-green-100 rounded-xl p-4">

                        <p class="text-sm text-gray-500">
                            Hadir
                        </p>

                        <p class="text-2xl font-bold text-green-600 mt-1">
                            {{ $absensi->where('status', 'Hadir')->count() }}
                        </p>

                    </div>

                    <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-4">

                        <p class="text-sm text-gray-500">
                            Izin
                        </p>

                        <p class="text-2xl font-bold text-yellow-600 mt-1">
                            {{ $absensi->where('status', 'Izin')->count() }}
                        </p>

                    </div>

                    <div class="bg-sky-50 border border-sky-100 rounded-xl p-4">

                        <p class="text-sm text-gray-500">
                            Sakit
                        </p>

                        <p class="text-2xl font-bold text-sky-600 mt-1">
                            {{ $absensi->where('status', 'Sakit')->count() }}
                        </p>

                    </div>

                    <div class="bg-red-50 border border-red-100 rounded-xl p-4">

                        <p class="text-sm text-gray-500">
                            Alpa
                        </p>

                        <p class="text-2xl font-bold text-red-600 mt-1">
                            {{ $absensi->where('status', 'Alpa')->count() }}
                        </p>

                    </div>

                </div>

                {{-- Tabel Absensi --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full border border-slate-200 rounded-lg overflow-hidden">

                        <thead class="bg-slate-100 border-b border-slate-200">

                            <tr>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    No
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Tanggal
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Status
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Keterangan
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($absensi as $item)

                                <tr class="border-b border-slate-200 hover:bg-slate-50 transition">

                                    <td class="px-4 py-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->tanggal }}
                                    </td>

                                    <td class="px-4 py-3">

                                        @if($item->status == 'Hadir')

                                            <span class="px-3 py-1 text-sm font-medium bg-green-100 text-green-700 rounded-full">
                                                Hadir
                                            </span>

                                        @elseif($item->status == 'Izin')

                                            <span class="px-3 py-1 text-sm font-medium bg-yellow-100 text-yellow-700 rounded-full">
                                                Izin
                                            </span>

                                        @elseif($item->status == 'Sakit')

                                            <span class="px-3 py-1 text-sm font-medium bg-sky-100 text-sky-700 rounded-full">
                                                Sakit
                                            </span>

                                        @else

                                            <span class="px-3 py-1 text-sm font-medium bg-red-100 text-red-700 rounded-full">
                                                Alpa
                                            </span>

                                        @endif

                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->keterangan ?? '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4"
                                        class="px-4 py-8 text-center text-gray-500">

                                        Belum ada data absensi.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection