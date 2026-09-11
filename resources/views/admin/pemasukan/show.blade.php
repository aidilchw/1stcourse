@extends('layouts.app')

@section('title', 'Detail Pemasukan')

@section('page-title', 'Detail Pemasukan')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="max-w-4xl mx-auto">

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <div class="p-6 border-b">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Detail Pemasukan
                    </h2>

                </div>

                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-sm text-gray-500">ID Pemasukan</p>
                            <p class="font-medium text-gray-800">
                                {{ $pemasukan->id_pemasukan }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Tanggal</p>
                            <p class="font-medium text-gray-800">
                                {{ $pemasukan->tanggal }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Sumber Pemasukan</p>
                            <p class="font-medium text-gray-800">
                                {{ $pemasukan->sumber_pemasukan }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Jumlah</p>
                            <p class="font-semibold text-green-600">
                                Rp {{ number_format($pemasukan->jumlah, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">ID Pembayaran</p>
                            <p class="font-medium text-gray-800">
                                {{ $pemasukan->id_pembayaran ?? '-' }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-6">

                        <p class="text-sm text-gray-500 mb-1">
                            Keterangan
                        </p>

                        <div class="bg-gray-50 border rounded-lg p-4 text-gray-800">

                            {{ $pemasukan->keterangan ?? '-' }}

                        </div>

                    </div>

                    <div class="flex justify-end mt-8 pt-4 border-t">

                        <a href="{{ route('pemasukan.index') }}"
                            class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                            Kembali

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection