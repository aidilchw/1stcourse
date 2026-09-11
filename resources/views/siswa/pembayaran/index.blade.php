@extends('layouts.app')

@section('title', 'Riwayat Pembayaran')

@section('page-title', 'Riwayat Pembayaran')

@section('content')

<div class="bg-slate-200 px-6 sm:px-8 py-6 min-h-screen">

    <div class="max-w-6xl mx-auto">

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">

            <div class="p-6 border-b border-slate-200">

                <h2 class="text-2xl font-bold text-gray-800">
                    Riwayat Pembayaran SPP
                </h2>

            </div>

            <div class="p-6">

                {{-- Ringkasan --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">

                        <p class="text-sm text-gray-500">
                            Total Pembayaran
                        </p>

                        <p class="text-2xl font-bold text-blue-600 mt-1">
                            {{ $pembayaran->count() }}
                        </p>

                    </div>

                    <div class="bg-green-50 border border-green-100 rounded-xl p-4">

                        <p class="text-sm text-gray-500">
                            Total Nominal
                        </p>

                        <p class="text-2xl font-bold text-green-600 mt-1">
                            Rp {{ number_format($pembayaran->sum('jumlah'),0,',','.') }}
                        </p>

                    </div>

                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full border border-slate-200 rounded-lg overflow-hidden">

                        <thead class="bg-slate-100 border-b border-slate-200">

                            <tr>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    No
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Bulan
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Tanggal Bayar
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Jumlah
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

                            @forelse($pembayaran as $item)

                                <tr class="border-b border-slate-200 hover:bg-slate-50 transition">

                                    <td class="px-4 py-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->bulan }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->tanggal_bayar }}
                                    </td>

                                    <td class="px-4 py-3 font-medium text-green-600">
                                        Rp {{ number_format($item->jumlah,0,',','.') }}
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

                                    <td colspan="6"
                                        class="px-4 py-8 text-center text-gray-500">

                                        Belum ada data pembayaran.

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