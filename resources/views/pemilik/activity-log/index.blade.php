@extends('layouts.app')

@section('title', 'Activity Log')

@section('page-title', 'Activity Log')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">

            <div class="p-6 border-b">

                <h2 class="text-2xl font-bold text-gray-800">
                    Activity Log
                </h2>

                <p class="text-gray-500 mt-1">
                    Riwayat aktivitas seluruh pengguna sistem.
                </p>

            </div>

            <div class="p-6">

                <div class="flex justify-end mb-6">

                    <form method="GET" action="{{ route('activity-log.index') }}">

                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aktivitas..."
                            class="w-72 px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

                    </form>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full border border-slate-200 rounded-lg overflow-hidden">

                        <thead class="bg-slate-100 border-b border-slate-200">

                            <tr>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    No
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Waktu
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Username
                                </th>

                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                    Aktivitas
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($logs as $log)

                                <tr class="border-b border-slate-200 hover:bg-slate-50">

                                    <td class="px-4 py-3">
                                        {{ $logs->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $log->created_at }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $log->username }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $log->aktivitas }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">

                                        Belum ada aktivitas.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-6">

                    {{ $logs->links() }}

                </div>

            </div>

        </div>

    </div>

@endsection