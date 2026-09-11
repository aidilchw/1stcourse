@extends('layouts.app')

@section('title', 'Profil Saya')

@section('page-title', 'Profil Saya')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6 min-h-screen">

        <div class="max-w-4xl mx-auto">

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <div class="p-6 border-b">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Data Profil Siswa
                    </h2>

                </div>

                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-sm text-gray-500">
                                Username
                            </p>
                            <p class="font-medium text-gray-800">
                                {{ $siswa->user->username }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Nama Siswa
                            </p>
                            <p class="font-medium text-gray-800">
                                {{ $siswa->nama_siswa }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Tanggal Lahir
                            </p>
                            <p class="font-medium text-gray-800">
                                {{ $siswa->tanggal_lahir }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                No HP
                            </p>
                            <p class="font-medium text-gray-800">
                                {{ $siswa->no_hp }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Nama Orang Tua
                            </p>
                            <p class="font-medium text-gray-800">
                                {{ $siswa->nama_ortu }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Pekerjaan Orang Tua
                            </p>
                            <p class="font-medium text-gray-800">
                                {{ $siswa->pekerjaan_ortu }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Program Belajar
                            </p>
                            <p class="font-medium text-gray-800">
                                {{ $siswa->program_belajar }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Kelas
                            </p>
                            <p class="font-medium text-gray-800">
                                {{ $siswa->kelas }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Tanggal Daftar
                            </p>
                            <p class="font-medium text-gray-800">
                                {{ $siswa->tanggal_daftar }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Status
                            </p>

                            @if($siswa->status == 'Aktif')
                                <span
                                    class="inline-flex px-3 py-1 text-sm font-medium bg-green-100 text-green-700 rounded-full">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex px-3 py-1 text-sm font-medium bg-red-100 text-red-700 rounded-full">
                                    Nonaktif
                                </span>
                            @endif

                        </div>

                    </div>

                    <div class="mt-6">

                        <p class="text-sm text-gray-500 mb-1">
                            Alamat
                        </p>

                        <div class="bg-gray-50 border rounded-lg p-4 text-gray-800">
                            {{ $siswa->alamat }}
                        </div>

                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <a href="{{ route('profil.edit') }}"
                            class="px-5 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                            Edit Profil
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection