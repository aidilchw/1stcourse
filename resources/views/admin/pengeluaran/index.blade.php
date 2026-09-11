@extends('layouts.app')

@section('title', 'Pengeluaran')

@section('page-title', 'Data Pengeluaran')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">

            <div class="flex justify-between items-center p-6 border-b">

                <h2 class="text-2xl font-bold text-gray-800">
                    Data Pengeluaran
                </h2>

                <a href="{{ route('pengeluaran.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    + Tambah Pengeluaran
                </a>

            </div>

            <div class="p-6">

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

                    <div class="flex flex-wrap gap-3">

                        <a href="{{ route('pemasukan.index') }}" class="px-4 py-2 rounded-lg font-medium
                    {{ request()->routeIs('pemasukan.*')
        ? 'bg-green-600 text-white'
        : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Pemasukan
                        </a>

                        <a href="{{ route('pengeluaran.index') }}" class="px-4 py-2 rounded-lg font-medium
                    {{ request()->routeIs('pengeluaran.*')
        ? 'bg-red-600 text-white'
        : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Pengeluaran
                        </a>

                    </div>

                    <div class="flex items-center gap-2">

                        <form method="GET" action="{{ route('pengeluaran.index') }}" class="flex items-center gap-2">

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari pengeluaran..."
                                class="w-full lg:w-72 px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Cari
                            </button>

                        </form>

                        @if(request('search'))
                            <a href="{{ route('pengeluaran.index') }}"
                                class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                                Reset
                            </a>
                        @endif

                    </div>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">

                        <thead class="bg-gray-50 border-b">

                            <tr>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    No
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">

                                    <a href="{{ route('pengeluaran.index', array_merge(request()->query(), [
                                        'sort' => 'tanggal',
                                        'direction' =>
                                            ($sort == 'tanggal' && $direction == 'asc')
                                            ? 'desc'
                                            : 'asc'
                                    ])) }}" class="flex items-center gap-1 hover:text-blue-600">

                                        Tanggal

                                        @if($sort == 'tanggal')
                                            {{ $direction == 'asc' ? '▲' : '▼' }}
                                        @endif

                                    </a>

                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Jenis Pengeluaran
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">

                                    <a href="{{ route('pengeluaran.index', array_merge(request()->query(), [
                                            'sort' => 'jumlah',
                                            'direction' =>
                                                ($sort == 'jumlah' && $direction == 'asc')
                                                ? 'desc'
                                                : 'asc'
                                        ])) }}" class="flex items-center gap-1 hover:text-blue-600">

                                        Jumlah

                                        @if($sort == 'jumlah')
                                            {{ $direction == 'asc' ? '▲' : '▼' }}
                                        @endif

                                    </a>

                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Keterangan
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700" width="220">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($pengeluaran as $item)

                                <tr class="border-b hover:bg-gray-50 transition">

                                    <td class="px-4 py-3">
                                        {{ $pengeluaran->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->tanggal }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->kategori }}
                                    </td>

                                    <td class="px-4 py-3">
                                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->keterangan }}
                                    </td>

                                    <td class="px-4 py-3">

                                        <div class="flex flex-wrap gap-2">

                                            <a href="{{ route('pengeluaran.show', $item->id_pengeluaran) }}"
                                                class="px-3 py-1.5 text-sm bg-sky-100 text-sky-700 rounded-lg hover:bg-sky-200 transition">
                                                Detail
                                            </a>

                                            <a href="{{ route('pengeluaran.edit', $item->id_pengeluaran) }}"
                                                class="px-3 py-1.5 text-sm bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition">
                                                Edit
                                            </a>

                                            <button type="button"
                                                 onclick="confirmDelete('{{ route('pengeluaran.destroy', $item->id_pengeluaran) }}')"
                                                class="px-3 py-1.5 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition">
                                                Hapus
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data pengeluaran
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-6">
                    {{ $pengeluaran->links() }}
                </div>

            </div>

        </div>

    </div>

@endsection