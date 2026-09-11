@extends('layouts.app')
@section('title', 'Pembayaran SPP')
@section('page-title', 'Pembayaran SPP')
@section('content')

<div class="bg-slate-200 px-6 sm:px-8 py-6">

    <div class="flex flex-wrap gap-4 mb-5">

                    <a href="{{ route('siswa.index') }}"
                        class="px-4 py-2 rounded-lg font-medium
                        {{ request()->routeIs('siswa.*')
                            ? 'bg-blue-600 text-white'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Data Siswa
                    </a>

                    <a href="{{ route('pembayaran.index') }}"
                        class="px-4 py-2 rounded-lg font-medium
                        {{ request()->routeIs('pembayaran.*')
                            ? 'bg-green-600 text-white'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Pembayaran SPP
                    </a>

                    <a href="{{ route('absensi.index') }}"
                        class="px-4 py-2 rounded-lg font-medium
                        {{ request()->routeIs('absensi.*')
                            ? 'bg-purple-600 text-white'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Absensi
                    </a>

                </div>

    <div class="bg-white rounded-2xl shadow-md overflow-hidden">

        <div class="flex justify-between items-center p-6 border-b">

            <h2 class="text-2xl font-bold text-gray-800">
                Data Pembayaran SPP
            </h2>

            <a href="{{ route('pembayaran.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                + Tambah Pembayaran
            </a>

        </div>

        <div class="p-6">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

                <div class="flex items-center gap-2">

                    <form method="GET"
                        action="{{ route('pembayaran.index') }}"
                        class="flex items-center gap-2">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama siswa"
                            class="w-full lg:w-72 px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        <button
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Cari
                        </button>

                    </form>

                    @if(request('search'))
                        <a href="{{ route('pembayaran.index') }}"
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
                                <a href="{{ route('pembayaran.index', array_merge(request()->query(), [
                                    'sort' => 'nama_siswa',
                                    'direction' =>
                                    ($sort == 'nama_siswa' && $direction == 'asc')
                                    ? 'desc'
                                    : 'asc'
                                ])) }}"
                                    class="flex items-center gap-1 hover:text-blue-600">

                                    Nama Siswa

                                    @if($sort == 'nama_siswa')
                                        {{ $direction == 'asc' ? '▲' : '▼' }}
                                    @endif

                                </a>
                            </th>

                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                <a href="{{ route('pembayaran.index', array_merge(request()->query(), [
                                    'sort' => 'program_belajar',
                                    'direction' =>
                                    ($sort == 'program_belajar' && $direction == 'asc')
                                    ? 'desc'
                                    : 'asc'
                                ])) }}"
                                    class="flex items-center gap-1 hover:text-blue-600">

                                    Program

                                    @if($sort == 'program_belajar')
                                        {{ $direction == 'asc' ? '▲' : '▼' }}
                                    @endif

                                </a>
                            </th>

                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                <a href="{{ route('pembayaran.index', array_merge(request()->query(), [
                                    'sort' => 'kelas',
                                    'direction' =>
                                    ($sort == 'kelas' && $direction == 'asc')
                                    ? 'desc'
                                    : 'asc'
                                ])) }}"
                                    class="flex items-center gap-1 hover:text-blue-600">

                                    Kelas

                                    @if($sort == 'kelas')
                                        {{ $direction == 'asc' ? '▲' : '▼' }}
                                    @endif

                                </a>
                            </th>

                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                Jumlah Pembayaran
                            </th>

                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                Total Dibayar
                            </th>

                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($siswa as $item)

    <tr class="border-b hover:bg-gray-50 transition">

        <td class="px-4 py-3">
            {{ $siswa->firstItem() + $loop->index }}
        </td>

        <td class="px-4 py-3">
            {{ $item->nama_siswa }}
        </td>

        <td class="px-4 py-3">
            {{ $item->program_belajar }}
        </td>

        <td class="px-4 py-3">
            {{ $item->kelas }}
        </td>

        <td class="px-4 py-3">
            {{ $item->pembayaranSpp->count() }} Bulan
        </td>

        <td class="px-4 py-3">
            Rp {{ number_format($item->pembayaranSpp->sum('jumlah'), 0, ',', '.') }}
        </td>

        <td class="px-4 py-3">

            <a href="{{ route('pembayaran.show', $item->id_siswa) }}"
                class="px-3 py-1.5 text-sm bg-sky-100 text-sky-700 rounded-lg hover:bg-sky-200 transition">
                Detail
            </a>

        </td>

    </tr>

@empty

    <tr>
        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
            Belum ada data pembayaran
        </td>
    </tr>

@endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-6">
                {{ $siswa->links() }}
            </div>

        </div>

    </div>

</div>

@endsection