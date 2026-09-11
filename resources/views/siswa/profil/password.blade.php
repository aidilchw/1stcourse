@extends('layouts.app')

@section('title', 'Ganti Password')

@section('page-title', 'Ganti Password')

@section('content')

<div class="bg-slate-200 px-6 sm:px-8 py-6 min-h-screen">

    <div class="max-w-2xl mx-auto">

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">

            <div class="p-6 border-b">

                <h2 class="text-2xl font-bold text-gray-800">
                    Ganti Password
                </h2>

            </div>

            <div class="p-6">

                <form
                    id="passwordForm"
                    action="{{ route('profil.password') }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="space-y-5">

                        <div>

                            <label class="block text-sm text-gray-500 mb-1">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">

                            @error('password')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <div>

                            <label class="block text-sm text-gray-500 mb-1">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">

                        </div>

                    </div>

                    <div class="mt-8 flex justify-end gap-3">

                        <a href="{{ route('siswa.dashboard') }}"
                            class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                            Kembali

                        </a>

                        <button
                            type="button"
                            onclick="openPasswordModal()"
                            class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Ganti Password
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

{{-- Modal Konfirmasi --}}
<div id="passwordModal"
    class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4">

        <div class="p-8 text-center">

            <div class="mx-auto mb-4 w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-8 h-8 text-yellow-600"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>

                </svg>

            </div>

            <h3 class="text-2xl font-bold text-gray-800 mb-2">
                Konfirmasi
            </h3>

            <p class="text-gray-500 mb-6">
                Apakah Anda yakin ingin mengubah password?
            </p>

            <div class="flex justify-center gap-3">

                <button
                    type="submit"
                    form="passwordForm"
                    class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">

                    Ya, Ganti

                </button>

                <button
                    type="button"
                    onclick="closePasswordModal()"
                    class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                    Batal

                </button>

            </div>

        </div>

    </div>

</div>

{{-- Modal Berhasil --}}
@if(session('success'))

<div
    class="fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4">

        <div class="p-8 text-center">

            <div class="mx-auto mb-4 w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-8 h-8 text-green-600"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7"/>

                </svg>

            </div>

            <h3 class="text-2xl font-bold text-gray-800 mb-2">
                Berhasil
            </h3>

            <p class="text-gray-500 mb-6">
                Password berhasil diubah.
            </p>

            <a href="{{ route('siswa.dashboard') }}"
                class="inline-block px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">

                Kembali

            </a>

        </div>

    </div>

</div>

@endif

<script>

    function openPasswordModal() {
        document
            .getElementById('passwordModal')
            .classList.remove('hidden');
    }

    function closePasswordModal() {
        document
            .getElementById('passwordModal')
            .classList.add('hidden');
    }

</script>

@endsection