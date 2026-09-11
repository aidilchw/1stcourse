@extends('layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('page-title', 'Tambah Pengeluaran')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="max-w-4xl mx-auto">

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <div class="p-6 border-b">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Form Pengeluaran
                    </h2>

                </div>

                <div class="p-6">

                    <form action="{{ route('pengeluaran.store') }}" method="POST">

                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal
                                </label>

                                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                            </div>

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Kategori
                                </label>

                                <select name="kategori"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                                    <option value="">
                                        -- Pilih Kategori --
                                    </option>

                                    <option value="Gaji Pengajar">Gaji Pengajar</option>
                                    <option value="Listrik">Listrik</option>
                                    <option value="Air">Air</option>
                                    <option value="Internet">Internet</option>
                                    <option value="ATK">ATK</option>
                                    <option value="Sewa">Sewa</option>
                                    <option value="Perawatan">Perawatan</option>
                                    <option value="Lainnya">Lainnya</option>

                                </select>

                            </div>

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jumlah
                                </label>

                                <input type="number" name="jumlah"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                            </div>

                            <div class="md:col-span-2">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Keterangan
                                </label>

                                <textarea name="keterangan" rows="4"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>

                            </div>

                        </div>

                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t">

                            <a href="{{ route('pengeluaran.index') }}"
                                class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                                Kembali

                            </a>

                            <button type="submit"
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