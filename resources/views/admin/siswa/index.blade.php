@extends('layouts.app')

@section('title', 'Data Siswa')

@section('page-title', 'Data Siswa')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="flex flex-wrap gap-4 mb-5">

                        <a href="{{ route('siswa.index') }}" class="px-4 py-2 rounded-lg font-medium
                                    {{ request()->routeIs('siswa.*')
        ? 'bg-blue-600 text-white'
        : 'bg-slate-100 text-gray-700 hover:bg-slate-200' }}">
                            Data Siswa
                        </a>

                        <a href="{{ route('pembayaran.index') }}" class="px-4 py-2 rounded-lg font-medium
                                    {{ request()->routeIs('pembayaran.*')
        ? 'bg-green-600 text-white'
        : 'bg-slate-100 text-gray-700 hover:bg-slate-200' }}">
                            Pembayaran SPP
                        </a>

                        <a href="{{ route('absensi.index') }}" class="px-4 py-2 rounded-lg font-medium
                                    {{ request()->routeIs('absensi.*')
        ? 'bg-purple-600 text-white'
        : 'bg-slate-100 text-gray-700 hover:bg-slate-200' }}">
                            Absensi
                        </a>

                    </div>

        <div class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">

            <div class="flex justify-between items-center p-6 border-b border-slate-200">
                <h2 class="text-2xl font-bold text-gray-800">
                    Data Siswa
                </h2>

                <a href="{{ route('siswa.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    + Tambah Siswa
                </a>
            </div>

            <div class="p-6">

                <div class="flex flex-col lg:flex-row lg:justify-end gap-4 mb-6">

                        <div class="flex items-center gap-2">

                            <form method="GET"
                                action="{{ route('siswa.index') }}"
                                class="flex items-center gap-2">

                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari siswa..."
                                    class="w-full lg:w-72 px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

                                <button
                                    type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    Cari
                                </button>

                            </form>

                            @if(request('search'))
                                <a href="{{ route('siswa.index') }}"
                                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 rounded-lg">
                                    Reset
                                </a>
                            @endif

                        </div>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full border border-slate-200 rounded-lg overflow-hidden">

                        <thead class="bg-slate-100 border-b border-slate-200">

                            <tr>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    No
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    <a href="{{ route('siswa.index', array_merge(request()->query(), [
        'sort' => 'nama_siswa',
        'direction' =>
            ($sort == 'nama_siswa' && $direction == 'asc')
            ? 'desc'
            : 'asc'
    ])) }}" class="flex items-center gap-1 hover:text-blue-600">

                                        Nama Siswa

                                        @if($sort == 'nama_siswa')
                                            {{ $direction == 'asc' ? '▲' : '▼' }}
                                        @endif

                                    </a>
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    <a href="{{ route('siswa.index', array_merge(request()->query(), [
        'sort' => 'program_belajar',
        'direction' =>
            ($sort == 'program_belajar' && $direction == 'asc')
            ? 'desc'
            : 'asc'
    ])) }}" class="flex items-center gap-1 hover:text-blue-600">

                                        Program

                                        @if($sort == 'program_belajar')
                                            {{ $direction == 'asc' ? '▲' : '▼' }}
                                        @endif

                                    </a>
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    <a href="{{ route('siswa.index', array_merge(request()->query(), [
        'sort' => 'kelas',
        'direction' =>
            ($sort == 'kelas' && $direction == 'asc')
            ? 'desc'
            : 'asc'
    ])) }}" class="flex items-center gap-1 hover:text-blue-600">

                                        Kelas

                                        @if($sort == 'kelas')
                                            {{ $direction == 'asc' ? '▲' : '▼' }}
                                        @endif

                                    </a>
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    No HP
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    <a href="{{ route('siswa.index', array_merge(request()->query(), [
        'sort' => 'status',
        'direction' =>
            ($sort == 'status' && $direction == 'asc')
            ? 'desc'
            : 'asc'
    ])) }}" class="flex items-center gap-1 hover:text-blue-600">

                                        Status

                                        @if($sort == 'status')
                                            {{ $direction == 'asc' ? '▲' : '▼' }}
                                        @endif

                                    </a>
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700" width="220">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($siswa as $item)

                                <tr class="border-b border-slate-200 hover:bg-slate-50 transition">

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
                                        {{ $item->no_hp }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <span class="px-3 py-1 text-sm font-medium bg-green-100 text-green-700 rounded-full">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">

                                        <div class="flex flex-wrap gap-2">

                                            <a href="{{ route('siswa.show', $item->id_siswa) }}"
                                                class="px-3 py-1.5 text-sm bg-sky-100 text-sky-700 rounded-lg hover:bg-sky-200 transition">
                                                Detail
                                            </a>

                                            <a href="{{ route('siswa.edit', $item->id_siswa) }}"
                                                class="px-3 py-1.5 text-sm bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition">
                                                Edit
                                            </a>

                                            <button type="button"
                                                onclick="confirmDelete('{{ route('siswa.destroy', $item->id_siswa) }}')"
                                                class="px-3 py-1.5 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition">
                                                Hapus
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data siswa
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

<div class="mt-6">
    {{ $siswa->onEachSide(1)->links() }}
</div>
            </div>
        </div>
    </div>
@endsection