@extends('layouts.app')

@section('title', 'Ganti Password')

@section('content')

    <div class="bg-slate-200 px-6 sm:px-8 py-6">

        <div class="max-w-2xl mx-auto">

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                {{-- Header --}}
                <div class="p-6 border-b">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Ganti Password
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Perbarui password akun Anda untuk menjaga keamanan sistem.
                    </p>

                </div>

                {{-- Validation Errors --}}
                @if($errors->any())

                    <div class="mx-6 mt-6 px-4 py-3 rounded-lg bg-red-100 text-red-700 border border-red-200">

                        <ul class="list-disc ml-5">

                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif

                {{-- Form --}}
                <div class="p-6">

                    <form action="{{ route('admin.password.update') }}" method="POST"
                        onsubmit="return confirmPasswordChange(event)">

                        @csrf
                        @method('PUT')

                        {{-- Password Lama --}}
                        <div class="mb-5">

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Password Lama
                            </label>

                            <div class="relative">

                                <input type="password" name="password_lama" id="password_lama" required
                                    class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none">

                                <button type="button" onclick="togglePassword('password_lama', this)"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 transition">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                        </div>

                        {{-- Password Baru --}}
                        <div class="mb-5">

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Password Baru
                            </label>

                            <div class="relative">

                                <input type="password" name="password_baru" id="password_baru" required minlength="6"
                                    class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none">

                                <button type="button" onclick="togglePassword('password_baru', this)"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 transition">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="mb-6">

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Konfirmasi Password Baru
                            </label>

                            <div class="relative">

                                <input type="password" name="password_baru_confirmation" id="password_baru_confirmation"
                                    required minlength="6"
                                    class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none">

                                <button type="button" onclick="togglePassword('password_baru_confirmation', this)"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 transition">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                        </div>

                        {{-- Button --}}
                        <div class="flex flex-wrap gap-3 justify-end">

                            <a href="{{ route('admin.dashboard') }}"
                                class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                                Kembali

                            </a>

                            <button type="submit"
                                class="px-5 py-2.5 bg-green-500 text-white rounded-lg hover:bg-green-700 transition">

                                Simpan Password

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')

    <script>

        function togglePassword(id, button) {
            const input = document.getElementById(id);
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';

                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
            else {
                input.type = 'password';

                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

    </script>

@endpush