@extends('layouts.app')

@section('title', 'Detail Absensi')

@section('page-title', 'Detail Absensi')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">
        
        <div class="max-w-4xl mx-auto">

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <div class="p-6 border-b">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Detail Absensi Siswa
                    </h2>

                </div>

                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-sm text-gray-500">ID Absensi</p>
                            <p class="font-medium text-gray-800">
                                {{ $absensi->id_absensi }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Nama Siswa</p>
                            <p class="font-medium text-gray-800">
                                {{ $absensi->siswa->nama_siswa }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Program Belajar</p>
                            <p class="font-medium text-gray-800">
                                {{ $absensi->siswa->program_belajar }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Kelas</p>
                            <p class="font-medium text-gray-800">
                                {{ $absensi->siswa->kelas }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Tanggal</p>
                            <p class="font-medium text-gray-800">
                                {{ $absensi->tanggal }}
                            </p>
                        </div>

                        <div>

                            <p class="text-sm text-gray-500">Status</p>

                            @if($absensi->status == 'Hadir')

                                <span
                                    class="inline-flex px-3 py-1 text-sm font-medium bg-green-100 text-green-700 rounded-full">
                                    Hadir
                                </span>

                            @elseif($absensi->status == 'Izin')

                                <span
                                    class="inline-flex px-3 py-1 text-sm font-medium bg-yellow-100 text-yellow-700 rounded-full">
                                    Izin
                                </span>

                            @elseif($absensi->status == 'Sakit')

                                <span class="inline-flex px-3 py-1 text-sm font-medium bg-blue-100 text-blue-700 rounded-full">
                                    Sakit
                                </span>

                            @else

                                <span class="inline-flex px-3 py-1 text-sm font-medium bg-red-100 text-red-700 rounded-full">
                                    Alpa
                                </span>

                            @endif

                        </div>

                    </div>

                    <div class="mt-6">

                        <p class="text-sm text-gray-500 mb-1">
                            Keterangan
                        </p>

                        <div class="bg-gray-50 border rounded-lg p-4 text-gray-800">

                            {{ $absensi->keterangan ?? '-' }}

                        </div>

                    </div>

                    <div class="flex justify-end mt-8 pt-4 border-t">

                        <a href="{{ route('absensi.index') }}"
                            class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                            Kembali

                        </a>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection