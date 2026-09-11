@extends('layouts.app')

@section('title', 'Edit Pemasukan')

@section('page-title', 'Edit Pemasukan')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="max-w-4xl mx-auto">

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <div class="p-6 border-b">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Form Edit Pemasukan
                    </h2>

                </div>

                <div class="p-6">

                    <form action="{{ route('pemasukan.update', $pemasukan->id_pemasukan) }}" method="POST"
                        onsubmit="return confirmUpdate(event)">

                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal
                                </label>

                                <input type="date" name="tanggal" value="{{ $pemasukan->tanggal }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                            </div>

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Sumber Pemasukan
                                </label>

                                <select name="sumber_pemasukan"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                                    <option value="SPP" {{ $pemasukan->sumber_pemasukan == 'SPP' ? 'selected' : '' }}>
                                        SPP
                                    </option>

                                    <option value="Pendaftaran" {{ $pemasukan->sumber_pemasukan == 'Pendaftaran' ? 'selected' : '' }}>
                                        Pendaftaran
                                    </option>

                                    <option value="Modul" {{ $pemasukan->sumber_pemasukan == 'Modul' ? 'selected' : '' }}>
                                        Modul
                                    </option>

                                    <option value="Seragam" {{ $pemasukan->sumber_pemasukan == 'Seragam' ? 'selected' : '' }}>
                                        Seragam
                                    </option>

                                    <option value="Lainnya" {{ $pemasukan->sumber_pemasukan == 'Lainnya' ? 'selected' : '' }}>
                                        Lainnya
                                    </option>

                                </select>

                            </div>

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jumlah
                                </label>

                                <input type="number" name="jumlah" value="{{ $pemasukan->jumlah }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                            </div>

                            <div class="md:col-span-2">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Keterangan
                                </label>

                                <textarea name="keterangan" rows="4"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ $pemasukan->keterangan }}</textarea>

                            </div>

                        </div>

                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t">

                            <a href="{{ route('pemasukan.index') }}"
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