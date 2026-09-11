@extends('layouts.app')

@section('title', 'Edit Absensi')

@section('page-title', 'Edit Absensi')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="max-w-4xl mx-auto">

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <div class="p-6 border-b">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Form Edit Absensi
                    </h2>

                </div>

                <div class="p-6">

                    <form action="{{ route('absensi.update', $absensi->id_absensi) }}" method="POST"
                        onsubmit="return confirmUpdate(event)">

                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Siswa
                                </label>

                                <select name="id_siswa"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                                    @foreach($siswa as $item)

                                        <option value="{{ $item->id_siswa }}" {{ $absensi->id_siswa == $item->id_siswa ? 'selected' : '' }}>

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
                                    Tanggal
                                </label>

                                <input type="date" name="tanggal" value="{{ $absensi->tanggal }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                            </div>

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Status Kehadiran
                                </label>

                                <select name="status"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                                    <option value="Hadir" {{ $absensi->status == 'Hadir' ? 'selected' : '' }}>
                                        Hadir
                                    </option>

                                    <option value="Izin" {{ $absensi->status == 'Izin' ? 'selected' : '' }}>
                                        Izin
                                    </option>

                                    <option value="Sakit" {{ $absensi->status == 'Sakit' ? 'selected' : '' }}>
                                        Sakit
                                    </option>

                                    <option value="Alpa" {{ $absensi->status == 'Alpa' ? 'selected' : '' }}>
                                        Alpa
                                    </option>

                                </select>

                            </div>

                            <div class="md:col-span-2">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Keterangan
                                </label>

                                <textarea name="keterangan" rows="4"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ $absensi->keterangan }}</textarea>

                            </div>

                        </div>

                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t">

                            <a href="{{ route('absensi.index') }}"
                                class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                                Kembali

                            </a>

                            <button type="submit"
                                class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">

                                Update

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
@endsection