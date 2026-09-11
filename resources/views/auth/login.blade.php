<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Login - 1St Course
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>

<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-100">

    <!-- Background -->
    <div class="fixed inset-0 -z-10 bg-center bg-cover brightness-50 blur-sm"
        style="background-image: url('{{ asset('images/gambar.jpg') }}');"></div>

    {{-- TOAST SUCCESS --}}
    @if(session('success'))

        <div id="successToast" class="fixed top-5 left-1/2 -translate-x-1/2 z-[9999]
                bg-green-500 text-white
                px-5 py-3 rounded-xl shadow-xl
                flex items-center gap-3">

            <i class="bi bi-check-circle-fill"></i>

            <span>
                {{ session('success') }}
            </span>

        </div>

    @endif

    {{-- TOAST ERROR --}}
    @if(session('error'))

        <div id="errorToast" class="fixed top-5 left-1/2 -translate-x-1/2 z-[9999]
                bg-red-500 text-white
                px-5 py-3 rounded-xl shadow-xl
                flex items-center gap-3">

            <i class="bi bi-x-circle-fill"></i>

            <span>
                {{ session('error') }}
            </span>

        </div>

    @endif

    <div class="min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md">

            {{-- CARD LOGIN --}}
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

                {{-- HEADER --}}
                <div class="bg-blue-600 text-white text-center py-8 px-6">

                    <h1 class="text-3xl font-bold">
                        1St Course
                    </h1>

                    <p class="mt-2 text-blue-100">
                        Sistem Informasi Akademik dan Administrasi Kursus
                    </p>

                </div>

                {{-- BODY --}}
                <div class="p-8">

                    <form action="{{ route('login.process') }}" method="POST">

                        @csrf

                        {{-- USERNAME --}}
                        <div class="mb-5">

                            <label class="block text-sm font-medium text-gray-700 mb-2">

                                Username

                            </label>

                            <div class="relative">

                                <i class="bi bi-person absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                </i>

                                <input type="text" name="username" value="{{ old('username') }}" required
                                    placeholder="Masukkan username"
                                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none">

                            </div>

                            @error('username')

                                <p class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-6">

                            <label class="block text-sm font-medium text-gray-700 mb-2">

                                Password

                            </label>

                            <div class="relative">

                                <i class="bi bi-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                </i>

                                <input type="password" name="password" id="password" required
                                    placeholder="Masukkan password"
                                    class="w-full pl-12 pr-12 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none">

                                <button type="button" id="togglePassword"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 transition">

                                    <i id="eyeIcon" class="bi bi-eye">
                                    </i>

                                </button>

                            </div>

                            @error('password')

                                <p class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>

                        {{-- BUTTON LOGIN --}}
                        <button id="loginBtn" type="submit"
                            class="w-full py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition duration-300">

                            Login

                        </button>

                    </form>

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="text-center mt-6 text-gray-500 text-sm">

                © {{ date('Y') }} 1St Course System

            </div>

        </div>

    </div>

    <script>

        // SHOW / HIDE PASSWORD

        document.addEventListener('DOMContentLoaded', function () {

            const togglePassword =
                document.getElementById('togglePassword');

            const password =
                document.getElementById('password');

            const eyeIcon =
                document.getElementById('eyeIcon');

            if (togglePassword && password && eyeIcon) {
                togglePassword.addEventListener('click', function () {

                    if (password.type === 'password') {
                        password.type = 'text';

                        eyeIcon.classList.remove('bi-eye');
                        eyeIcon.classList.add('bi-eye-slash');
                    }
                    else {
                        password.type = 'password';

                        eyeIcon.classList.remove('bi-eye-slash');
                        eyeIcon.classList.add('bi-eye');
                    }

                });
            }

            // AUTO HIDE TOAST

            const successToast =
                document.getElementById('successToast');

            const errorToast =
                document.getElementById('errorToast');

            if (successToast) {
                setTimeout(() => {

                    successToast.classList.add(
                        'opacity-0',
                        'translate-x-10'
                    );

                }, 3000);
            }

            if (errorToast) {
                setTimeout(() => {

                    errorToast.classList.add(
                        'opacity-0',
                        'translate-x-10'
                    );

                }, 3000);
            }

        });

        // LOADING BUTTON

        document.querySelector('form')
            .addEventListener('submit', function () {

                const btn =
                    document.getElementById('loginBtn');

                btn.disabled = true;

                btn.innerHTML =
                    '<i class="bi bi-arrow-repeat animate-spin"></i> Memproses...';

            });

    </script>

</body>

</html>