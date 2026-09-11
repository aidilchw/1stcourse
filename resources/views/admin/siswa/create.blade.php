@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('page-title', 'Tambah Siswa')

@section('content')

<div class="bg-slate-200 px-6 sm:px-8 py-6">

<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="p-6 border-b">
        <h2 class="text-2xl font-bold text-gray-800">
            Form Tambah Siswa
        </h2>
    </div>

    <div class="p-6">
        <form action="{{ route('siswa.store') }}" method="POST">
            @csrf

            {{-- DATA AKUN LOGIN --}}
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-blue-600 mb-4">
                    Data Akun Login
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Username
                        </label>
                        <input
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            class="w-full border rounded-lg px-4 py-2 @error('username') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('username')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>
                        <input
                            type="password"
                            name="password"
                            class="w-full border rounded-lg px-4 py-2 @error('password') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- DATA SISWA --}}
            <div>
                <h3 class="text-lg font-semibold text-blue-600 mb-4">
                    Data Siswa
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Siswa
                        </label>
                        <input
                            type="text"
                            name="nama_siswa"
                            value="{{ old('nama_siswa') }}"
                            class="w-full border rounded-lg px-4 py-2 @error('nama_siswa') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('nama_siswa')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Lahir
                        </label>
                        <input
                            type="date"
                            name="tanggal_lahir"
                            value="{{ old('tanggal_lahir') }}"
                            class="w-full border rounded-lg px-4 py-2 @error('tanggal_lahir') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('tanggal_lahir')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat
                        </label>
                        <textarea
                            name="alamat"
                            rows="3"
                            class="w-full border rounded-lg px-4 py-2 @error('alamat') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            No HP
                        </label>
                        <input
                            type="text"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            class="w-full border rounded-lg px-4 py-2 @error('no_hp') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('no_hp')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Program Belajar
                        </label>
                        <select
                            name="program_belajar"
                            id="program_belajar"
                            class="w-full border rounded-lg px-4 py-2 @error('program_belajar') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                            <option value="">-- Pilih Program --</option>
                            <option value="SD" {{ old('program_belajar') == 'SD' ? 'selected' : '' }}>SD</option>
                            <option value="SMP" {{ old('program_belajar') == 'SMP' ? 'selected' : '' }}>SMP</option>
                            <option value="SMA" {{ old('program_belajar') == 'SMA' ? 'selected' : '' }}>SMA</option>
                        </select>
                        @error('program_belajar')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kelas
                        </label>
                        <select
                            name="kelas"
                            id="kelas"
                            class="w-full border rounded-lg px-4 py-2 @error('kelas') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                            <option value="">-- Pilih Kelas --</option>
                        </select>
                        @error('kelas')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Orang Tua
                        </label>
                        <input
                            type="text"
                            name="nama_ortu"
                            value="{{ old('nama_ortu') }}"
                            class="w-full border rounded-lg px-4 py-2 @error('nama_ortu') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('nama_ortu')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pekerjaan Orang Tua
                        </label>
                        <input
                            type="text"
                            name="pekerjaan_ortu"
                            value="{{ old('pekerjaan_ortu') }}"
                            class="w-full border rounded-lg px-4 py-2 @error('pekerjaan_ortu') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('pekerjaan_ortu')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Daftar
                        </label>
                        <input
                            type="date"
                            name="tanggal_daftar"
                            value="{{ old('tanggal_daftar', date('Y-m-d')) }}"
                            class="w-full border rounded-lg px-4 py-2 @error('tanggal_daftar') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('tanggal_daftar')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Status
                        </label>
                        <select
                            name="status"
                            class="w-full border rounded-lg px-4 py-2 @error('status') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 pt-4 border-t">
                    <a href="{{ route('siswa.index') }}"
                    class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Kembali
                    </a>
                    <button
                        type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const program = document.getElementById('program_belajar');
    const kelas = document.getElementById('kelas');

    function loadKelas() {

        kelas.innerHTML = '<option value="">-- Pilih Kelas --</option>';

        if (program.value === 'SD') {

            for (let i = 1; i <= 6; i++) {
                kelas.innerHTML += `<option value="${i}">${i}</option>`;
            }

        } else if (program.value === 'SMP') {

            for (let i = 7; i <= 9; i++) {
                kelas.innerHTML += `<option value="${i}">${i}</option>`;
            }

        } else if (program.value === 'SMA') {

            for (let i = 10; i <= 12; i++) {
                kelas.innerHTML += `<option value="${i}">${i}</option>`;
            }

        }
    }

    loadKelas();

    program.addEventListener('change', loadKelas);

});
</script>

@endpush