@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="max-w-4xl mx-auto px-4 py-6">

            {{-- Header --}}
            <div class="bg-gray-100 rounded-2xl shadow-md p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    Halo, {{ $siswa->nama_siswa }} 👋
                </h1>
                <p class="text-gray-500 mt-2">
                    Selamat datang kembali di 1St Course.
                </p>
            </div>

            {{-- Informasi Siswa --}}
            <div class="bg-gray-100 rounded-2xl shadow-md p-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-6">
                    Informasi Siswa
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">
                            Program Belajar
                        </p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $siswa->program_belajar }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            Kelas
                        </p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $siswa->kelas }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            Terdaftar Sejak
                        </p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ \Carbon\Carbon::parse($siswa->tanggal_daftar)->translatedFormat('d F Y') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            Status
                        </p>
                        <p class="font-semibold mt-1
                        {{ strtolower($siswa->status) === 'aktif'
        ? 'text-green-600'
        : 'text-red-600' }}">
                            {{ $siswa->status }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection