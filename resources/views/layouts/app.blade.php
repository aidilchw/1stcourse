<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Sistem') - 1St Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    maxHeight: {
                        '96': '24rem',
                    },
                },
            },
        }
    </script>

    <style>
        /* =======================================================
   SWEETALERT - TOAST SUCCESS
======================================================= */

        .swal2-toast {
            min-width: 220px !important;
            max-width: 260px !important;
            padding: 10px 14px !important;
            border-radius: 12px !important;
            background: #22c55e !important;
            color: white !important;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .15) !important;
        }

        .swal2-toast .swal2-title {
            font-size: 14px !important;
            font-weight: 500 !important;
            color: white !important;
            margin: 0 !important;
        }

        .swal2-toast .swal2-icon {
            width: 18px !important;
            height: 18px !important;
            margin: 0 8px 0 0 !important;
            transform: scale(0.65) !important;
        }

        .swal2-toast .swal2-success-ring,
        .swal2-toast .swal2-success-fix,
        .swal2-toast .swal2-success-circular-line-left,
        .swal2-toast .swal2-success-circular-line-right {
            display: none !important;
        }

        .swal2-timer-progress-bar {
            background: rgba(255, 255, 255, .35) !important;
        }

        /* =======================================================
   SWEETALERT - MODAL CONFIRMATION
======================================================= */

        .swal2-popup {
            width: 20rem !important;
            border-radius: 14px !important;
            padding: 1.25rem !important;
        }

        .swal2-icon {
            transform: scale(0.7);
            margin: 0 auto 0.25rem auto !important;
        }

        .swal2-title {
            font-size: 1.3rem !important;
            font-weight: 700 !important;
            color: #1f2937 !important;
        }

        .swal2-html-container {
            font-size: 0.9rem !important;
            color: #6b7280 !important;
            margin-top: 0.25rem !important;
            margin-bottom: 0 !important;
        }

        .swal2-actions {
            margin-top: 1.25rem !important;
            gap: 0.5rem !important;
        }

        .swal2-confirm,
        .swal2-cancel {
            border-radius: 8px !important;
            padding: 8px 16px !important;
            font-size: 0.85rem !important;
            font-weight: 600 !important;
        }

        .swal2-confirm:focus,
        .swal2-cancel:focus {
            box-shadow: none !important;
        }

        .swal2-icon.swal2-warning {
            transform: scale(0.65) !important;
        }

        #animated-nav {
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        #animated-nav a {
            position: relative;
            padding: 8px 12px;
            text-decoration: none;
            z-index: 1;
        }

        #animated-nav .tubelight {
            position: absolute;
            top: 50%;
            /* Hapus left: 0; di sini, akan diatur via JS */
            transform: translateY(-50%);
            height: 38px;
            /* Sesuaikan tinggi */
            background-color: #e0e7ff;
            /* Warna biru muda untuk highlight */
            border-radius: 8px;
            /* Penting: Transisi untuk left dan width */
            transition: left 400ms cubic-bezier(0.4, 0, 0.2, 1), width 400ms cubic-bezier(0.4, 0, 0.2, 1), opacity 300ms ease-in-out;
            z-index: 0;
            /* Di belakang link */
        }

        #animated-nav a>span {
            display: none;
        }

        #animated-nav a.active {
            font-weight: 600;
            /* semi-bold */
            color: #1e3a8a;
            /* biru tua */
        }

        /* DELETE MODAL */
        #deleteModal .modal-box {
            animation: modalShow .25s ease;
        }

        @keyframes modalShow {
            from {
                opacity: 0;
                transform: scale(.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>

<body class="bg-white text-gray-800 m-0">

    @php

        $dashboardRoute = match (session('role')) {
            'admin' => route('admin.dashboard'),
            'pemilik' => route('pemilik.dashboard'),
            'siswa' => route('siswa.dashboard'),
            default => route('login')
        };

    @endphp
    <div class="flex flex-col min-h-screen">

        <div id="announcement-bar"
            class="bg-gray-300 text-center text-sm py-2 border-b transition-transform duration-300">
            🎓 1St Course - Sistem Informasi Akademik dan Administrasi Kursus
        </div>

        <header id="header" class="bg-white sticky top-0 z-50 shadow-sm">
            <div class="w-full flex justify-between items-center h-20 px-6 sm:px-10">
                <div class="flex items-center">
                    <span class="font-bold text-xl text-blue-700">
                        1st Course
                    </span>
                </div>

                <nav id="animated-nav" class="hidden md:flex space-x-2">

                    <div class="tubelight"></div>

                    @if(session('role') == 'siswa')

                        <a href="{{ route('siswa.dashboard') }}" class="font-medium text-gray-600 hover:text-black">
                            Dashboard
                        </a>

                        <a href="{{ route('profil.siswa') }}" class="font-medium text-gray-600 hover:text-black">
                            Profil Saya
                        </a>

                        <a href="{{ route('riwayat.pembayaran') }}" class="font-medium text-gray-600 hover:text-black">
                            Pembayaran
                        </a>

                        <a href="{{ route('absensi.siswa') }}" class="font-medium text-gray-600 hover:text-black">
                            Absensi
                        </a>

                    @else

                        <a href="{{ $dashboardRoute }}" class="font-medium text-gray-600 hover:text-black">
                            Dashboard
                        </a>

                        <a href="{{ route('siswa.index') }}" data-group="siswa"
                            class="font-medium text-gray-600 hover:text-black">
                            Kelola Siswa
                        </a>

                        <a href="{{ route('pemasukan.index') }}" data-group="keuangan"
                            class="font-medium text-gray-600 hover:text-black">
                            Keuangan
                        </a>

                        <a href="{{ route('laporan.siswa') }}" class="font-medium text-gray-600 hover:text-black">
                            Laporan
                        </a>

                        @if(session('role') == 'pemilik')

                            <a href="{{ route('activity-log.index') }}" class="font-medium text-gray-600 hover:text-black">
                                Activity Log
                            </a>

                        @endif

                    @endif

                </nav>

                <div class="flex items-center space-x-4">
                    <div class="relative" id="account-wrapper">
                        <div id="account-hover" class="flex items-center justify-center cursor-pointer">
                            <div
                                class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold uppercase">
                                {{ strtoupper(substr(session('username') ?? 'U', 0, 1)) }}
                            </div>
                        </div>
                        <div id="account-dropdown"
                            class="absolute right-0 mt-2 w-56 bg-white shadow-xl rounded-xl py-2 opacity-0 invisible transition duration-200 z-[9999] text-sm border border-gray-100">

                            <div class="px-4 py-3 border-b border-gray-100">

                                <p class="font-semibold text-gray-800">
                                    {{ session('username') }}
                                </p>

                                <p class="text-xs text-gray-500 capitalize">
                                    {{ session('role') }}
                                </p>

                            </div>

                            {{-- MENU SISWA --}}
                            @if(session('role') == 'siswa')

                                <a href="{{ route('profil.siswa') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition">

                                    <span>👤</span>
                                    <span>Profil Saya</span>

                                </a>

                                <a href="{{ route('profil.password.edit') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition">

                                    <span>🔒</span>
                                    <span>Ganti Password</span>

                                </a>

                            @endif

                            {{-- MENU ADMIN --}}
                            @if(session('role') == 'admin')

                                <a href="{{ route('admin.profil') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition">

                                    <span>👤</span>
                                    <span>Profil Saya</span>

                                </a>

                                <a href="{{ route('admin.password.edit') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition">

                                    <span>🔒</span>
                                    <span>Ganti Password</span>

                                </a>

                            @endif

                            {{-- MENU PEMILIK --}}
                            @if(session('role') == 'pemilik')

                                <a href="{{ route('pemilik.profil') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition">

                                    <span>👤</span>
                                    <span>Profil Saya</span>

                                </a>

                                <a href="{{ route('pemilik.password.edit') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition">

                                    <span>🔒</span>
                                    <span>Ganti Password</span>

                                </a>

                            @endif

                            <div class="border-t border-gray-100 my-1"></div>

                            <a href="javascript:void(0)" onclick="confirmLogout()"
                                class="flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50 transition">

                                <span>🚪</span>
                                <span>Logout</span>

                            </a>

                        </div>
                    </div>

                    <button id="hamburger-btn" onclick="toggleMobileNav()"
                        class="md:hidden text-gray-600 hover:text-black focus:outline-none">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                </div>
            </div>
        </header>

        <div id="mobile-nav"
            class="fixed inset-0 bg-white/80 backdrop-blur-md z-40 hidden md:hidden transition-all duration-300">
            {{-- Konten mobile nav Anda --}}
            {{-- Anda perlu menambahkan ulang link navigasi di sini jika Anda ingin animasi tubelight juga di mobile nav
            --}}
        </div>

        <main id="main-content" class="flex-grow bg-slate-200">


            @yield('content')

        </main>

        @hasSection('custom_footer')
            @yield('custom_footer')
        @else
            <footer class="bg-gray-300 text-black text-center text-sm py-3 border-t border-gray-700">
                © {{ date('Y') }} 1St Course System. By @dil.chw
            </footer>
        @endif
    </div>

    <div id="logout-modal"
        class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50 opacity-0 invisible transition duration-300 ease-in-out">
        {{-- Konten Modal Anda --}}

        <!-- DELETE MODAL -->
        <div class="bg-white p-8 rounded-lg shadow-xl max-w-sm w-full">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Konfirmasi Logout</h3>
            <p class="text-gray-700 mb-6">Apakah Anda yakin ingin keluar?</p>
            <div class="flex justify-end space-x-3">
                <button onclick="hideLogoutModal()"
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400">Batal</button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center">

        <!-- Overlay Blur -->
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeDeleteModal()">
        </div>

        <!-- Modal -->
        <div class="modal-box relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">

            <div class="text-center">

                <h3 class="text-2xl font-bold text-gray-800 mb-2">
                    Konfirmasi Hapus
                </h3>

                <p class="text-gray-500">
                    Yakin ingin menghapus data ini?
                </p>

            </div>

            <form id="globalDeleteForm" method="POST" class="mt-6">

                @csrf
                @method('DELETE')

                <div class="flex justify-center gap-3">

                    <button type="submit" class="px-5 py-2 bg-blue-800 text-white rounded-lg
                        hover:bg-blue-500
                        hover:scale-105
                        active:scale-95
                        shadow-md
                        hover:shadow-lg
                        transition-all duration-300">

                        Hapus

                    </button>

                    <button type="button" onclick="closeDeleteModal()" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg
                    hover:bg-gray-300
                    transition-all duration-300">

                        Batal

                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>

        // Script Dropdown Hover (Akun Pengguna)
        document.addEventListener("DOMContentLoaded", function () {
            const accountWrapper = document.getElementById('account-wrapper');
            const accountDropdown = document.getElementById('account-dropdown');

            if (accountWrapper && accountDropdown) {
                let timeout;

                accountWrapper.addEventListener('mouseenter', function () {
                    clearTimeout(timeout);
                    accountDropdown.classList.remove('invisible', 'opacity-0');
                    accountDropdown.classList.add('visible', 'opacity-100');
                });

                accountWrapper.addEventListener('mouseleave', function () {
                    timeout = setTimeout(() => {
                        accountDropdown.classList.remove('visible', 'opacity-100');
                        accountDropdown.classList.add('invisible', 'opacity-0');
                    }, 200); // Penundaan 200ms
                });
            }
        });

        // Script Toggle Mobile Nav
        function toggleMobileNav() {
            const mobileNav = document.getElementById('mobile-nav');
            const hamburgerBtn = document.getElementById('hamburger-btn');
            if (mobileNav && hamburgerBtn) {
                mobileNav.classList.toggle('hidden');
                // Anda bisa menambahkan ikon X pada hamburger jika nav terbuka
                // hamburgerBtn.innerHTML = mobileNav.classList.contains('hidden') ? '<i class="bi bi-list text-2xl"></i>' : '<i class="bi bi-x-lg text-2xl"></i>';
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            const nav = document.querySelector("#animated-nav");
            const light = nav.querySelector(".tubelight");
            const contentArea = document.querySelector("#main-content");
            let activeLink = null; // Inisialisasi activeLink sebagai null

            // Fungsi untuk mengatur posisi tubelight
            function setLightPosition(element) {
                if (!element) {
                    // Sembunyikan tubelight jika tidak ada elemen aktif
                    light.style.opacity = '0';
                    return;
                }
                light.style.opacity = '1'; // Pastikan tubelight terlihat
                light.style.left = `${element.offsetLeft}px`;
                light.style.width = `${element.offsetWidth}px`;
            }

            // Fungsi untuk menginisialisasi atau memperbarui status link navigasi
            function updateNavigationState(currentUrlPathname) {
                const links = [...nav.querySelectorAll("a")]; // Ambil ulang link setiap kali dipanggil
                let foundActive = false;

                const baseUrlPath = currentUrlPathname.split('/')[1] || '';

                const isKeuanganPage =
                    baseUrlPath === 'pemasukan' ||
                    baseUrlPath === 'pengeluaran';

                const isSiswaPage =
                    baseUrlPath === 'siswa' ||
                    baseUrlPath === 'pembayaran' ||
                    baseUrlPath === 'absensi';

                let newlyActiveLink = null; // Menyimpan link yang baru akan aktif

                links.forEach(link => {
                    link.classList.remove("active");

                    const linkUrlPath = new URL(link.href).pathname.split('/')[1] || '';

                    if (
                        (isKeuanganPage && link.dataset.group === 'keuangan') ||
                        (isSiswaPage && link.dataset.group === 'siswa') ||
                        (linkUrlPath && baseUrlPath === linkUrlPath)
                    ) {
                        newlyActiveLink = link;
                        foundActive = true;
                    }
                });

                // Fallback & Penentuan Final activeLink
                if (newlyActiveLink) {
                    activeLink = newlyActiveLink;
                } else {
                    const initialActiveLink = nav.querySelector("a.active"); // Cek link yang aktif dari Blade
                    if (initialActiveLink) {
                        activeLink = initialActiveLink;
                    } else if (links.length > 0) {
                        const dashboardLink = links.find(link => link.textContent.trim() === 'Dashboard');
                        if (dashboardLink) {
                            activeLink = dashboardLink;
                        } else {
                            activeLink = links[0];
                        }
                    } else {
                        activeLink = null; // Tidak ada link yang dapat diaktifkan
                    }
                }

                // Tambahkan kelas 'active' setelah menentukan activeLink secara final
                if (activeLink) {
                    activeLink.classList.add("active");
                }

                // Panggil setLightPosition setelah activeLink ditentukan
                setLightPosition(activeLink);
            }

            // Inisialisasi awal saat halaman dimuat
            updateNavigationState(window.location.pathname);

            // Tambahkan event listener untuk klik pada link navigasi
            nav.addEventListener("click", function (e) {
                const targetLink = e.target.closest("a"); // Delegasi event
                if (!targetLink) return; // Bukan link yang diklik

                const url = targetLink.getAttribute('data-url');
                if (!url) {
                    // Jika tidak ada data-url (misal: Dashboard), biarkan browser navigasi normal
                    updateNavigationState(new URL(targetLink.href).pathname);
                    return;
                }

                e.preventDefault(); // Mencegah navigasi default browser

                // Update Tampilan Navigasi segera setelah klik
                // Ini akan memicu animasi meluncur
                updateNavigationState(new URL(targetLink.href).pathname);

                // Lakukan Fetch AJAX
                fetchContent(url);
            });

            async function fetchContent(url) {
                try {
                    contentArea.style.opacity = '0.5'; // Tambahkan efek loading

                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest' // Header standar untuk request AJAX
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Network response was not ok.');
                    }

                    const newContentHTML = await response.text();

                    const parser = new DOMParser();
                    const newDocument = parser.parseFromString(newContentHTML, 'text/html');
                    const newMainContent = newDocument.querySelector('#main-content');
                    const newTitle = newDocument.querySelector('title').innerText;

                    if (newMainContent) {
                        contentArea.innerHTML = newMainContent.innerHTML;
                        document.title = newTitle;
                        window.history.pushState({ path: url, title: newTitle }, newTitle, url);
                    }

                } catch (error) {
                    console.error('Failed to fetch content:', error);
                    window.location.href = url;
                } finally {
                    contentArea.style.opacity = '1'; // Hilangkan efek loading
                    // Setelah konten dimuat, panggil updateNavigationState lagi
                    updateNavigationState(window.location.pathname);
                }
            }

            // Menangani tombol back/forward browser
            window.onpopstate = function (event) {
                if (event.state && event.state.path) {
                    fetchContent(event.state.path);
                    updateNavigationState(new URL(event.state.path).pathname);
                } else {
                    updateNavigationState(window.location.pathname);
                }
            };

            // Menambahkan listener untuk event resize untuk menyesuaikan tubelight saat jendela diubah ukurannya
            window.addEventListener('resize', () => {
                setLightPosition(activeLink);
            });
        });

        /*
   |--------------------------------------------------------------------------
   | SUCCESS MESSAGE
   |--------------------------------------------------------------------------
   */
        @if(session('success'))

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json(session('success')),
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });

        @endif


        /*
        |--------------------------------------------------------------------------
        | ERROR MESSAGE
        |--------------------------------------------------------------------------
        */
        @if(session('error'))

            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: @json(session('error')),
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'OK'
            });

        @endif


            /*
            |--------------------------------------------------------------------------
            | DELETE CONFIRMATION
            |--------------------------------------------------------------------------
            */
            function confirmDelete(url) {
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: 'Data yang dihapus tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: true
                }).then((result) => {

                    if (result.isConfirmed) {

                        const form = document.createElement('form');

                        form.method = 'POST';
                        form.action = url;

                        form.innerHTML = `
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_method" value="DELETE">
            `;

                        document.body.appendChild(form);
                        form.submit();
                    }

                });
            }

        function confirmUpdate(event) {
            event.preventDefault();

            const form = event.target;

            Swal.fire({
                title: 'Simpan Perubahan?',
                text: 'Data yang telah diubah akan disimpan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

            return false;
        }

        function confirmPasswordChange(event) {
            event.preventDefault();

            const form = event.target;

            Swal.fire({
                title: 'Ganti Password?',
                text: 'Password akun akan diperbarui.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Ganti',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | LOGOUT CONFIRMATION
        |--------------------------------------------------------------------------
        */
        function confirmLogout() {
            Swal.fire({
                title: 'Logout',
                text: 'Yakin ingin keluar dari sistem?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if (result.isConfirmed) {
                    window.location.href = "{{ route('logout') }}";
                }

            });
        }
    </script>

    @stack('scripts')
</body>

</html>