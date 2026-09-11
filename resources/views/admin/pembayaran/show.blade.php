@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('page-title', 'Detail Pembayaran SPP')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">

            <div class="flex justify-between items-center p-6 border-b">

                <h2 class="text-2xl font-bold text-gray-800">
                    Riwayat Pembayaran SPP
                </h2>

                <a href="{{ route('pembayaran.create', ['id_siswa' => $siswa->id_siswa]) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    + Tambah Pembayaran
                </a>

            </div>

            <div class="p-6">

                {{-- Informasi Siswa --}}
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">

                    <div class="bg-blue-50 p-4 rounded-xl">
                        <p class="text-sm text-gray-500">
                            Nama Siswa
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $siswa->nama_siswa }}
                        </p>
                    </div>

                    <div class="bg-green-50 p-4 rounded-xl">
                        <p class="text-sm text-gray-500">
                            Program
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $siswa->program_belajar }}
                        </p>
                    </div>

                    <div class="bg-purple-50 p-4 rounded-xl">
                        <p class="text-sm text-gray-500">
                            Kelas
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $siswa->kelas }}
                        </p>
                    </div>

                    <div class="bg-yellow-50 p-4 rounded-xl">
                        <p class="text-sm text-gray-500">
                            Total Bulan Dibayar
                        </p>

                        <p class="text-2xl font-bold text-yellow-600">
                            {{ $siswa->pembayaranSpp->count() }}
                        </p>
                    </div>

                    <div class="bg-emerald-50 p-4 rounded-xl">
                        <p class="text-sm text-gray-500">
                            Total Pembayaran
                        </p>

                        <p class="text-2xl font-bold text-emerald-600">
                            Rp {{ number_format($siswa->pembayaranSpp->sum('jumlah'), 0, ',', '.') }}
                        </p>
                    </div>

                </div>

                {{-- Riwayat Pembayaran --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">

                        <thead class="bg-gray-50 border-b">

                            <tr>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    No
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    ID Pembayaran
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Periode
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Tanggal Bayar
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Jumlah
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Keterangan
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Status
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($pembayaran as $item)

                                <tr class="border-b hover:bg-gray-50 transition">

                                    <td class="px-4 py-3">
                                        {{ $pembayaran->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->id_pembayaran }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->bulan }} {{ $item->tahun }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->tanggal_bayar }}
                                    </td>

                                    <td class="px-4 py-3 font-medium text-green-600">
                                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 max-w-xs">
                                        <span class="text-gray-700">
                                            {{ $item->keterangan ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">

                                        @if($item->status == 'Lunas')

                                            <span class="px-3 py-1 text-sm font-medium bg-green-100 text-green-700 rounded-full">
                                                Lunas
                                            </span>

                                        @else

                                            <span class="px-3 py-1 text-sm font-medium bg-red-100 text-red-700 rounded-full">
                                                Belum Lunas
                                            </span>

                                        @endif

                                    </td>

                                    <td class="px-4 py-3">

                                        <div class="flex flex-wrap gap-2">

                                            <a href="{{ route('pembayaran.edit', $item->id_pembayaran) }}"
                                                class="px-3 py-1.5 text-sm bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition">
                                                Edit
                                            </a>

                                            <a href="{{ route('pembayaran.struk', $item->id_pembayaran) }}" target="_blank"
                                                class="px-3 py-1.5 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">
                                                Print
                                            </a>

                                            <button type="button"
                                                onclick="confirmDelete('{{ route('pembayaran.destroy', $item->id_pembayaran) }}')"
                                                class="px-3 py-1.5 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition">
                                                Hapus
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">

                                        Belum ada riwayat pembayaran

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                    <div class="mt-6">
                        {{ $pembayaran->links() }}
                    </div>

                </div>

                <div class="mt-6">

                    <a href="{{ route('pembayaran.index') }}"
                        class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Kembali
                    </a>

                </div>

            </div>

        </div>
    </div>
@endsection