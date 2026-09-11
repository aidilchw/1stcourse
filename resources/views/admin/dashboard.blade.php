@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">


        <div class="max-w-7xl mx-auto">

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-white-400">
                    📊 Dashboard Admin
                </h1>

                <p class="text-black-500 mt-2">
                    Ringkasan data Sistem Informasi Bimbingan Belajar.
                </p>
            </div>

            {{-- Statistik Utama --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <div class="bg-gradient-to-r from-blue-600 to-blue-500 rounded-2xl shadow-lg p-6 text-white">

                    <p class="text-sm opacity-90">
                        Jumlah Siswa
                    </p>

                    <h2 class="text-4xl font-bold mt-2">
                        {{ $jumlahSiswa }}
                    </h2>

                </div>

                <div class="bg-gradient-to-r from-green-600 to-green-500 rounded-2xl shadow-lg p-6 text-white">

                    <p class="text-sm opacity-90">
                        Total Pembayaran
                    </p>

                    <h2 class="text-4xl font-bold mt-2">
                        {{ $jumlahPembayaran }}
                    </h2>

                </div>

                <div class="bg-gradient-to-r from-cyan-600 to-cyan-500 rounded-2xl shadow-lg p-6 text-white">

                    <p class="text-sm opacity-90">
                        Total Absensi
                    </p>

                    <h2 class="text-4xl font-bold mt-2">
                        {{ $jumlahAbsensi }}
                    </h2>

                </div>

            </div>

            {{-- Keuangan --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <div class="bg-white rounded-2xl shadow-md border-l-4 border-green-500 p-6">

                    <p class="text-gray-500">
                        Total Pemasukan
                    </p>

                    <h3 class="text-2xl font-bold text-green-600 mt-2">
                        Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                    </h3>

                </div>

                <div class="bg-white rounded-2xl shadow-md border-l-4 border-red-500 p-6">

                    <p class="text-gray-500">
                        Total Pengeluaran
                    </p>

                    <h3 class="text-2xl font-bold text-red-600 mt-2">
                        Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                    </h3>

                </div>

                <div class="bg-white rounded-2xl shadow-md border-l-4 border-blue-500 p-6">

                    <p class="text-gray-500">
                        Saldo Kas
                    </p>

                    <h3 class="text-2xl font-bold text-blue-600 mt-2">
                        Rp {{ number_format($saldo, 0, ',', '.') }}
                    </h3>

                </div>

            </div>

            {{-- Informasi --}}
            <div class="bg-white rounded-2xl shadow-md p-6">

                <h3 class="text-xl font-semibold text-gray-800 mb-4">
                    Informasi Dashboard
                </h3>

                <p class="text-gray-600 mb-3">
                    Selamat datang di Dashboard Admin Sistem Informasi Bimbingan Belajar.
                </p>

                <p class="text-gray-600">
                    Gunakan menu Siswa, Keuangan, dan Laporan untuk mengelola seluruh data sistem.
                </p>

            </div>

        </div>

    </div>

@endsection