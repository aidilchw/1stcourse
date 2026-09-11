@extends('layouts.app')

@section('title', 'Profil Admin')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">


        <div class="max-w-2xl mx-auto">

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                {{-- Header --}}
                <div class="p-6 border-b">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Profil Administrator
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Informasi akun administrator sistem.
                    </p>

                </div>

                {{-- Content --}}
                <div class="p-6">

                    <div>

                        {{-- Username --}}
                        <div class="pb-5">

                            <p class="text-sm text-gray-500">
                                Username
                            </p>

                            <p class="text-lg font-semibold text-gray-800 mt-1">
                                {{ $user->username }}
                            </p>

                        </div>

                        {{-- Garis Pemisah --}}
                        <div class="border-t border-gray-200"></div>

                        {{-- Role --}}
                        <div class="pt-5">

                            <p class="text-sm text-gray-500">
                                Role
                            </p>

                            <p class="text-lg font-semibold text-blue-600 capitalize mt-1">
                                {{ $user->role }}
                            </p>

                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="mt-8 flex justify-end">

                        <a href="{{ route('admin.dashboard') }}"
                            class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                            Kembali

                        </a>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection