@extends('layouts.app')

@section('title', 'Edit Profil')

@section('page-title', 'Edit Profil')

@section('content')

<div class="bg-slate-200 px-6 sm:px-8 py-6 min-h-screen">

    <div class="max-w-4xl mx-auto">

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">

            <div class="p-6 border-b">

                <h2 class="text-2xl font-bold text-gray-800">
                    Edit Data Profil
                </h2>

            </div>

            <div class="p-6">

                <form action="{{ route('profil.update') }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Username
                            </label>

                            <input
                                type="text"
                                value="{{ $siswa->user->username }}"
                                readonly
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Nama Siswa
                            </label>

                            <input
                                type="text"
                                value="{{ $siswa->nama_siswa }}"
                                readonly
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Tanggal Lahir
                            </label>

                            <input
                                type="text"
                                value="{{ $siswa->tanggal_lahir }}"
                                readonly
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                No HP
                            </label>

                            <input
                                type="text"
                                name="no_hp"
                                value="{{ old('no_hp', $siswa->no_hp) }}"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Nama Orang Tua
                            </label>

                            <input
                                type="text"
                                value="{{ $siswa->nama_ortu }}"
                                readonly
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Pekerjaan Orang Tua
                            </label>

                            <input
                                type="text"
                                value="{{ $siswa->pekerjaan_ortu }}"
                                readonly
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Program Belajar
                            </label>

                            <input
                                type="text"
                                value="{{ $siswa->program_belajar }}"
                                readonly
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Kelas
                            </label>

                            <input
                                type="text"
                                value="{{ $siswa->kelas }}"
                                readonly
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Tanggal Daftar
                            </label>

                            <input
                                type="text"
                                value="{{ $siswa->tanggal_daftar }}"
                                readonly
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Status
                            </label>

                            <input
                                type="text"
                                value="{{ $siswa->status }}"
                                readonly
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        </div>

                    </div>

                    <div class="mt-6">

                        <label class="block text-sm text-gray-500 mb-1">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            rows="4"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('alamat', $siswa->alamat) }}</textarea>

                    </div>

                    <div class="mt-8 flex justify-end gap-3">

                        <a href="{{ route('profil.siswa') }}"
                           class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection