@extends('layouts.app')

@section('title', 'Tambah Pembayaran')

@section('page-title', 'Tambah Pembayaran SPP')

@section('content')

<div class="bg-slate-200 px-6 sm:px-8 py-6">
    
<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-2xl shadow-md overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-2xl font-bold text-gray-800">
                Form Pembayaran SPP
            </h2>

        </div>

        <div class="p-6">

            <div class="p-6">

    @if(session('error'))
        <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-300 text-red-700">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 border border-green-300 text-green-700">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-300 text-red-700">
            <ul class="list-disc ms-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

            <form action="{{ route('pembayaran.store') }}" method="POST">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Siswa
                        </label>

                        <select
                            name="id_siswa"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>

                            <option value="">
                                -- Pilih Siswa --
                            </option>

                            @foreach($siswa as $item)

                                <option
                                    value="{{ $item->id_siswa }}"
                                    {{ ($selectedSiswa ?? old('id_siswa')) == $item->id_siswa ? 'selected' : '' }}>

                                    {{ $item->nama_siswa }}
                                    -
                                    {{ $item->program_belajar }}
                                    Kelas {{ $item->kelas }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Bulan
                        </label>

                        <select
                            name="bulan"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>

                            <option value="">-- Pilih Bulan --</option>

                            <option>Januari</option>
                            <option>Februari</option>
                            <option>Maret</option>
                            <option>April</option>
                            <option>Mei</option>
                            <option>Juni</option>
                            <option>Juli</option>
                            <option>Agustus</option>
                            <option>September</option>
                            <option>Oktober</option>
                            <option>November</option>
                            <option>Desember</option>

                        </select>

                    </div>

                    <div>

    <label class="block text-sm font-medium text-gray-700 mb-2">
        Tahun
    </label>

    <input
        type="number"
        name="tahun"
        min="2022"
        max="2030"
        value="{{ old('tahun', date('Y')) }}"
        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
        required>

</div>

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Bayar
                        </label>

                        <input
                            type="date"
                            name="tanggal_bayar"
                            value="{{ date('Y-m-d') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>

                    </div>

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Pembayaran
                        </label>

                        <input
                            type="number"
                            name="jumlah"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>

                    </div>

                    <div class="md:col-span-2">

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Keterangan
                        </label>

                        <textarea
                            name="keterangan"
                            rows="4"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>

                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8 pt-4 border-t">

                    <a href="{{ route('pembayaran.index') }}"
                       class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
</div>
@endsection