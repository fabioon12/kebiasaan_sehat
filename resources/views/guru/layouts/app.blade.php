
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Guru') | SIHEBAT</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://unpkg.com/lucide@latest"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }

        .sidebar-transition {
            transition: transform .3s ease, width .3s ease;
        }

        .sidebar-link {
            transition: all .2s ease;
        }

        .sidebar-link.active {
            background: #ecfdf5;
            color: #047857;
            font-weight: 700;
        }

        .sidebar-link:not(.active):hover {
            background: #f1f5f9;
            color: #047857;
        }

        @media (min-width: 1024px) {
            .sidebar-collapsed {
                width: 88px !important;
            }

            .sidebar-collapsed .sidebar-label,
            .sidebar-collapsed .sidebar-section-title,
            .sidebar-collapsed .sidebar-brand-text {
                display: none;
            }

            .sidebar-collapsed .sidebar-link {
                justify-content: center;
            }

            .sidebar-collapsed .sidebar-link i {
                margin: 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen text-slate-700">

    <div class="min-h-screen">

        {{-- SIDEBAR --}}
        @include('guru.layouts.partials.sidebar')

        {{-- OVERLAY MOBILE --}}
        <div
            id="sidebarOverlay"
            class="fixed inset-0 z-40 hidden bg-slate-900/50 lg:hidden"
        ></div>

        {{-- AREA KONTEN --}}
        <div
            id="mainContent"
            class="min-h-screen transition-all duration-300 lg:ml-72"
        >

            {{-- HEADER --}}
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">

                <div class="flex h-20 items-center justify-between px-4 sm:px-6 lg:px-8">

                    <div class="flex items-center gap-4">

                        {{-- MOBILE SIDEBAR --}}
                        <button
                            type="button"
                            id="mobileSidebarButton"
                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden"
                        >
                            <i class="fa-solid fa-bars"></i>
                        </button>

                        {{-- DESKTOP COLLAPSE --}}
                        <button
                            type="button"
                            id="desktopSidebarButton"
                            class="hidden h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 lg:flex"
                        >
                            <i class="fa-solid fa-bars"></i>
                        </button>

                        <div>
                            <h1 class="text-lg font-extrabold text-slate-800 sm:text-xl">
                                @yield('page-heading', 'Dashboard Guru')
                            </h1>

                            <p class="hidden text-xs text-slate-400 sm:block">
                                Sistem Informasi 7 Kebiasaan Anak Indonesia Hebat
                            </p>
                        </div>

                    </div>

                    <div class="flex items-center gap-3">

                        {{-- TANGGAL --}}
                        <div class="hidden text-right sm:block">
                            <p class="text-xs font-semibold text-slate-700">
                                {{ now()->translatedFormat('l, d F Y') }}
                            </p>
                            <p class="text-[11px] text-slate-400">
                                Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}
                            </p>
                        </div>

                        <div class="hidden h-9 w-px bg-slate-200 sm:block"></div>

                        {{-- PROFIL --}}
                        <div class="relative">

                            <button
                                type="button"
                                id="profileButton"
                                class="flex items-center gap-2 rounded-xl p-1.5 transition hover:bg-slate-50"
                            >

                                @if(auth()->user()->image)
                                    <img
                                        src="{{ asset('storage/' . auth()->user()->image) }}"
                                        alt="Foto profil"
                                        class="h-10 w-10 rounded-full border border-slate-200 object-cover"
                                    >
                                @else
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 font-bold text-emerald-700">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                @endif

                                <div class="hidden text-left sm:block">
                                    <p class="max-w-32 truncate text-xs font-bold text-slate-800">
                                        {{ auth()->user()->name }}
                                    </p>
                                    <p class="text-[10px] text-slate-400">
                                        Guru Pembimbing
                                    </p>
                                </div>

                                <i class="fa-solid fa-chevron-down ml-1 text-[10px] text-slate-400"></i>

                            </button>

                            {{-- DROPDOWN PROFIL --}}
                            <div
                                id="profileDropdown"
                                class="absolute right-0 top-full mt-3 hidden w-56 overflow-hidden rounded-xl border border-slate-100 bg-white shadow-xl"
                            >

                                <div class="border-b border-slate-100 px-4 py-3">
                                    <p class="truncate text-sm font-bold text-slate-800">
                                        {{ auth()->user()->name }}
                                    </p>
                                    <p class="truncate text-xs text-slate-400">
                                        {{ auth()->user()->email }}
                                    </p>
                                </div>

                                <div class="p-2">

                                    @if(Route::has('guru.profil.index'))
                                        <a
                                            href="{{ route('guru.profil.index') }}"
                                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-50"
                                        >
                                            <i class="fa-regular fa-user w-4"></i>
                                            Profil Saya
                                        </a>
                                    @endif

                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf

                                        <button
                                            type="submit"
                                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm text-rose-600 hover:bg-rose-50"
                                        >
                                            <i class="fa-solid fa-right-from-bracket w-4"></i>
                                            Keluar
                                        </button>
                                    </form>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </header>

            {{-- KONTEN HALAMAN --}}
            <main class="p-4 sm:p-6 lg:p-8">

                @yield('content')

            </main>

            {{-- FOOTER --}}
            <footer class="border-t border-slate-200 bg-white px-6 py-4">
                <div class="flex flex-col items-center justify-between gap-2 text-xs text-slate-400 sm:flex-row">
                    <p>
                        &copy; {{ date('Y') }} SIHEBAT. Semua hak dilindungi.
                    </p>

                    <p>
                        Bangun Kebiasaan Baik, Wujudkan Generasi Hebat.
                    </p>
                </div>
            </footer>

        </div>

    </div>

    {{-- JAVASCRIPT LAYOUT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const sidebar = document.getElementById('guruSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const mobileButton = document.getElementById('mobileSidebarButton');
            const desktopButton = document.getElementById('desktopSidebarButton');
            const mainContent = document.getElementById('mainContent');

            const profileButton = document.getElementById('profileButton');
            const profileDropdown = document.getElementById('profileDropdown');

            // SIDEBAR MOBILE
            function openMobileSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            }

            function closeMobileSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }

            mobileButton?.addEventListener('click', openMobileSidebar);
            overlay?.addEventListener('click', closeMobileSidebar);

            // SIDEBAR DESKTOP
            desktopButton?.addEventListener('click', function () {
                sidebar.classList.toggle('sidebar-collapsed');

                if (sidebar.classList.contains('sidebar-collapsed')) {
                    mainContent.classList.remove('lg:ml-72');
                    mainContent.classList.add('lg:ml-[88px]');
                } else {
                    mainContent.classList.remove('lg:ml-[88px]');
                    mainContent.classList.add('lg:ml-72');
                }
            });

            // DROPDOWN PROFIL
            profileButton?.addEventListener('click', function (event) {
                event.stopPropagation();
                profileDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function (event) {
                if (
                    profileDropdown &&
                    !profileDropdown.contains(event.target) &&
                    !profileButton.contains(event.target)
                ) {
                    profileDropdown.classList.add('hidden');
                }
            });

            // LUCIDE
            if (window.lucide) {
                lucide.createIcons();
            }

        });
    </script>

    {{-- NOTIFIKASI SWEETALERT --}}
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonColor: '#059669',
                timer: 2500,
                timerProgressBar: true
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                confirmButtonColor: '#dc2626'
            });
        </script>
    @endif

    @stack('scripts')

</body>
</html>
