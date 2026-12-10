
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#087f5b">
    <title>7 Kebiasaan Anak Indonesia Hebat</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Konfigurasi Tailwind -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#087F5B',
                            light: '#20B978',
                            soft: '#B9EFCA',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        // Theme initialization sebelum halaman ditampilkan
        (() => {
            const saved = localStorage.getItem('theme');
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const dark = saved ? saved === 'dark' : systemDark;
            document.documentElement.classList.toggle('dark', dark);
        })();
        function updateThemeIcon() {
            const isDark = document.documentElement.classList.contains('dark');

            themeToggle.innerHTML = isDark
                ? '<i data-lucide="sun" class="h-5 w-5"></i>'
                : '<i data-lucide="moon" class="h-5 w-5"></i>';

            renderIcons();
        }
    </script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --green: #087f5b;
            --lime: #b9efca;
            --orange: #ffb547;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-text {
            background: linear-gradient(110deg, #087f5b, #25b879, #ffad42);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-bg {
            background:
                radial-gradient(circle at 10% 20%, rgba(185,239,202,.65), transparent 30%),
                radial-gradient(circle at 90% 15%, rgba(255,181,71,.22), transparent 25%);
        }

        .dark .hero-bg {
            background:
                radial-gradient(circle at 10% 20%, rgba(8,127,91,.18), transparent 35%),
                radial-gradient(circle at 90% 15%, rgba(255,181,71,.08), transparent 25%);
        }

        .floating {
            animation: floating 4s ease-in-out infinite;
        }

        .floating-delay {
            animation: floating 5s ease-in-out infinite;
            animation-delay: 1s;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(35px);
            transition: opacity .75s ease, transform .75s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .habit-card {
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .habit-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(8,127,91,.13);
        }

        .habit-card .habit-icon {
            transition: transform .4s ease;
        }

        .habit-card:hover .habit-icon {
            transform: rotate(-10deg) scale(1.13);
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -7px;
            left: 0;
            background: #20b978;
            transition: width .3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .blob {
            border-radius: 42% 58% 62% 38% / 42% 40% 60% 58%;
        }

        ::selection {
            background: #b9efca;
            color: #087f5b;
        }

        html {
            scroll-padding-top: 90px;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }
        /* Animasi floating yang lebih halus */
        .floating {
            animation: floatUpDown 4s ease-in-out infinite;
            will-change: transform;
        }

        .floating-delay {
            animation: floatUpDown 5s ease-in-out infinite;
            animation-delay: 1s;
            will-change: transform;
        }

        @keyframes floatUpDown {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        /* Mengurangi gerakan pada perangkat yang meminta reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .floating,
            .floating-delay {
                animation: none !important;
            }
        }
    </style>
</head>

<body class="bg-[#FAFCF9] text-slate-800 transition-colors duration-300 dark:bg-[#101C19] dark:text-slate-100">

    <!-- NAVBAR -->
    <header id="navbar"
        class="fixed top-0 z-50 w-full border-b border-emerald-100/70 bg-white/85 backdrop-blur-xl transition-all duration-300 dark:border-white/10 dark:bg-[#101C19]/85">

        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">

            <!-- LOGO -->
            <a href="#" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-lg shadow-emerald-600/20">
                    <i data-lucide="sprout" class="h-6 w-6"></i>
                </div>
                <div>
                    <h1 class="text-sm font-extrabold leading-tight text-emerald-800 dark:text-emerald-300">
                        ANAK INDONESIA
                    </h1>
                    <p class="text-[11px] font-semibold tracking-widest text-slate-500 dark:text-slate-400">
                        7 KEBIASAAN HEBAT
                    </p>
                </div>
            </a>

            <!-- DESKTOP NAV -->
            <nav class="hidden items-center gap-8 md:flex">
                <a href="#beranda" class="nav-link text-sm font-semibold">Beranda</a>
                <a href="#kebiasaan" class="nav-link text-sm font-semibold">7 Kebiasaan</a>
                <a href="#manfaat" class="nav-link text-sm font-semibold">Manfaat</a>
                <a href="#aktivitas" class="nav-link text-sm font-semibold">Aktivitas</a>
            </nav>

            <div class="flex items-center gap-3">

                <!-- DARK MODE -->
                <button id="themeToggle"
                    aria-label="Ganti tema"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:bg-emerald-50 dark:border-white/10 dark:bg-white/5 dark:text-yellow-300 dark:hover:bg-white/10">
                    <i id="themeIcon" data-lucide="moon" class="h-5 w-5"></i>
                </button>

                <a href="{{route('login')}}"
                    class="hidden items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-1 hover:bg-emerald-700 sm:flex">
                    Mulai Sekarang
                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                </a>

                <!-- MOBILE MENU BUTTON -->
                <button id="menuToggle"
                    aria-label="Buka menu"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 dark:border-white/10 md:hidden">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
            </div>
        </div>

        <!-- MOBILE MENU -->
        <div id="mobileMenu"
            class="hidden border-t border-emerald-100 bg-white px-6 py-5 dark:border-white/10 dark:bg-[#101C19] md:hidden">
            <nav class="flex flex-col gap-5 text-sm font-semibold">
                <a href="#beranda">Beranda</a>
                <a href="#kebiasaan">7 Kebiasaan</a>
                <a href="#manfaat">Manfaat</a>
                <a href="#aktivitas">Aktivitas</a>
                <a href="#kebiasaan" class="rounded-xl bg-emerald-600 px-5 py-3 text-center text-white">
                    Mulai Sekarang
                </a>
            </nav>
        </div>
    </header>


    <!-- HERO SECTION -->
    <section id="beranda" class="hero-bg relative overflow-hidden pt-36 pb-24 lg:pt-44 lg:pb-32">

        <!-- Decorative elements -->
        <div class="pointer-events-none absolute left-[-70px] top-48 h-64 w-64 rounded-full bg-emerald-200/30 blur-3xl dark:bg-emerald-500/10"></div>
        <div class="pointer-events-none absolute right-[-70px] top-32 h-72 w-72 rounded-full bg-orange-200/40 blur-3xl dark:bg-orange-400/10"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 lg:grid-cols-2 lg:px-8">

            <!-- HERO TEXT -->
            <div class="reveal">
                <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white/80 px-4 py-2 text-xs font-bold text-emerald-700 shadow-sm dark:border-emerald-800 dark:bg-white/5 dark:text-emerald-300">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                    GENERASI SEHAT, CERDAS, DAN HEBAT
                    <i data-lucide="sparkles" class="h-4 w-4 text-orange-400"></i>
                </div>

                <h2 class="max-w-2xl text-5xl font-black leading-[1.13] tracking-tight sm:text-6xl lg:text-[68px]">
                    Kebiasaan Kecil,
                    <span class="gradient-text">Masa Depan</span>
                    yang Besar!
                </h2>

                <p class="mt-7 max-w-xl text-base leading-8 text-slate-600 dark:text-slate-300 sm:text-lg">
                    Yuk, tumbuhkan 7 kebiasaan baik setiap hari untuk menjadi anak Indonesia yang sehat, cerdas, disiplin, mandiri, dan berkarakter hebat!
                </p>

                <div class="mt-9 flex flex-wrap gap-4">
                    <a href="#kebiasaan"
                        class="group flex items-center gap-3 rounded-full bg-emerald-600 px-7 py-4 font-bold text-white shadow-xl shadow-emerald-600/20 transition hover:-translate-y-1 hover:bg-emerald-700">
                        Jelajahi 7 Kebiasaan
                        <i data-lucide="arrow-right" class="h-5 w-5 transition group-hover:translate-x-1"></i>
                    </a>

                    <a href="#manfaat"
                        class="flex items-center gap-2 rounded-full border border-slate-200 bg-white/80 px-7 py-4 font-bold transition hover:border-emerald-500 dark:border-white/10 dark:bg-white/5">
                        <i data-lucide="play-circle" class="h-5 w-5 text-emerald-600"></i>
                        Pelajari Manfaat
                    </a>
                </div>

                <div class="mt-12 flex flex-wrap items-center gap-7">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-orange-100 text-orange-500 dark:bg-orange-400/10">
                            <i data-lucide="heart" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-extrabold">Hidup Sehat</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Tubuh lebih bugar</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-400/10">
                            <i data-lucide="brain" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-extrabold">Pikiran Cerdas</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Karakter lebih baik</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- HERO ILLUSTRATION -->
            <div class="relative reveal">
                <div class="blob absolute inset-5 bg-gradient-to-br from-emerald-200 to-lime-100 dark:from-emerald-900/50 dark:to-emerald-800/20"></div>

                <div class="relative mx-auto flex aspect-square max-w-[530px] items-center justify-center">

                    <!-- Ilustrasi utama, ganti dengan gambar sendiri -->
                    <div class="relative z-10 flex h-[82%] w-[82%] items-center justify-center overflow-hidden rounded-[45%] bg-gradient-to-br from-[#B9EFCA] via-[#E6F8D9] to-[#FFDB9D] shadow-2xl dark:from-emerald-800 dark:via-emerald-900 dark:to-amber-900/40">
                        <img
                            src="{{ asset('images/anak-indonesia.jpeg') }}"
                            alt="Ilustrasi anak Indonesia hebat"
                            class="h-full w-full object-cover"
                            onerror="this.style.display='none'; document.getElementById('heroFallback').classList.remove('hidden')">

                        <div id="heroFallback" class="absolute inset-0 hidden flex-col items-center justify-center gap-4 text-emerald-800 dark:text-emerald-200">
                            <i data-lucide="users-round" class="h-28 w-28"></i>
                            <span class="text-center text-xl font-black">Anak Indonesia Hebat!</span>
                            <i data-lucide="sparkles" class="h-10 w-10 text-orange-500"></i>
                        </div>
                    </div>

                    <!-- Floating badges -->
                    <div class="floating absolute left-0 top-[18%] z-20 rounded-2xl bg-white p-4 shadow-xl dark:bg-[#243C33]">
                        <i data-lucide="sunrise" class="h-8 w-8 text-orange-500"></i>
                        <p class="mt-2 text-xs font-extrabold">Bangun Pagi!</p>
                    </div>

                    <div class="floating-delay absolute right-0 top-[38%] z-20 rounded-2xl bg-white p-4 shadow-xl dark:bg-[#243C33]">
                        <i data-lucide="dumbbell" class="h-8 w-8 text-emerald-500"></i>
                        <p class="mt-2 text-xs font-extrabold">Ayo Bergerak!</p>
                    </div>

                    <div class="floating absolute bottom-[9%] left-[12%] z-20 rounded-2xl bg-white p-4 shadow-xl dark:bg-[#243C33]">
                        <i data-lucide="apple" class="h-8 w-8 text-red-500"></i>
                        <p class="mt-2 text-xs font-extrabold">Makan Sehat!</p>
                    </div>

                    <div class="absolute right-[15%] top-[7%] text-orange-400">
                        <i data-lucide="sparkles" class="h-10 w-10"></i>
                    </div>

                    <div class="absolute bottom-[18%] right-[8%] text-emerald-500">
                        <i data-lucide="star" class="h-10 w-10"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom wave -->
        <div class="absolute bottom-0 left-0 h-8 w-full rounded-t-[50%] bg-[#FAFCF9] dark:bg-[#101C19]"></div>
    </section>


    <!-- INTRODUCTION / STATS -->
    <section class="relative py-12">
        <div class="mx-auto grid max-w-6xl grid-cols-2 gap-5 px-5 md:grid-cols-4">

            <div class="reveal rounded-3xl bg-emerald-50 p-6 text-center dark:bg-emerald-900/20">
                <i data-lucide="sprout" class="mx-auto h-8 w-8 text-emerald-600"></i>
                <h3 class="mt-3 text-3xl font-black text-emerald-700 dark:text-emerald-300">
                    7
                </h3>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Kebiasaan Baik</p>
            </div>

            <div class="reveal rounded-3xl bg-orange-50 p-6 text-center dark:bg-orange-900/10">
                <i data-lucide="calendar-days" class="mx-auto h-8 w-8 text-orange-500"></i>
                <h3 class="mt-3 text-3xl font-black text-orange-500">365</h3>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Hari Penuh Semangat</p>
            </div>

            <div class="reveal rounded-3xl bg-blue-50 p-6 text-center dark:bg-blue-900/20">
                <i data-lucide="heart-pulse" class="mx-auto h-8 w-8 text-blue-500"></i>
                <h3 class="mt-3 text-3xl font-black text-blue-600 dark:text-blue-300">Sehat</h3>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Tubuh dan Pikiran</p>
            </div>

            <div class="reveal rounded-3xl bg-yellow-50 p-6 text-center dark:bg-yellow-900/10">
                <i data-lucide="trophy" class="mx-auto h-8 w-8 text-yellow-600"></i>
                <h3 class="mt-3 text-3xl font-black text-yellow-600">Hebat</h3>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Generasi Indonesia</p>
            </div>

        </div>
    </section>


    <!-- 7 HABITS -->
    <section id="kebiasaan" class="py-24">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">

            <div class="reveal mx-auto mb-16 max-w-2xl text-center">
                <span class="rounded-full bg-emerald-100 px-5 py-2 text-xs font-extrabold tracking-wider text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                    7 LANGKAH MENUJU GENERASI HEBAT
                </span>

                <h2 class="mt-6 text-4xl font-black tracking-tight sm:text-5xl">
                    Kenali <span class="gradient-text">7 Kebiasaan</span>
                    Hebat!
                </h2>

                <p class="mt-5 leading-8 text-slate-500 dark:text-slate-400">
                    Mulai dari hal sederhana yang bisa dilakukan setiap hari. Lakukan dengan konsisten untuk membangun masa depan yang lebih baik.
                </p>
            </div>

            @php
                $habits = [
                    [
                        'number' => '01',
                        'title' => 'Bangun Pagi',
                        'description' => 'Memulai hari lebih awal dengan penuh semangat dan mempersiapkan diri untuk menjalani aktivitas.',
                        'icon' => 'sunrise',
                        'color' => 'orange',
                        'time' => '05.00 - 06.00',
                        'activity' => 'Rapikan tempat tidur dan bersiap menjalani hari.',
                    ],
                    [
                        'number' => '02',
                        'title' => 'Beribadah',
                        'description' => 'Menjalankan ibadah sesuai agama dan kepercayaan untuk membangun karakter serta nilai kebaikan.',
                        'icon' => 'hand-heart',
                        'color' => 'purple',
                        'time' => 'Setiap Hari',
                        'activity' => 'Luangkan waktu untuk beribadah dan bersyukur.',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Berolahraga',
                        'description' => 'Menjaga kesehatan tubuh dengan aktivitas fisik agar tetap bugar, kuat, dan berenergi.',
                        'icon' => 'dumbbell',
                        'color' => 'blue',
                        'time' => 'Pagi / Sore',
                        'activity' => 'Berjalan kaki, bersepeda, atau bermain olahraga.',
                    ],
                    [
                        'number' => '04',
                        'title' => 'Makan Sehat dan Bergizi',
                        'description' => 'Mengonsumsi makanan bergizi seimbang untuk mendukung pertumbuhan dan kesehatan tubuh.',
                        'icon' => 'apple',
                        'color' => 'red',
                        'time' => '3 Kali Sehari',
                        'activity' => 'Makan makanan bergizi dan minum air putih.',
                    ],
                    [
                        'number' => '05',
                        'title' => 'Gemar Belajar',
                        'description' => 'Mengembangkan rasa ingin tahu dan pengetahuan melalui kegiatan belajar sepanjang hayat.',
                        'icon' => 'book-open',
                        'color' => 'yellow',
                        'time' => 'Setiap Hari',
                        'activity' => 'Membaca buku dan mempelajari hal baru.',
                    ],
                    [
                        'number' => '06',
                        'title' => 'Bermasyarakat',
                        'description' => 'Membangun kepedulian sosial dengan saling membantu, menghormati, dan bekerja sama.',
                        'icon' => 'users-round',
                        'color' => 'teal',
                        'time' => 'Setiap Hari',
                        'activity' => 'Membantu orang lain dan menjaga lingkungan.',
                    ],
                    [
                        'number' => '07',
                        'title' => 'Tidur Cepat',
                        'description' => 'Membiasakan tidur tepat waktu agar tubuh mendapatkan istirahat yang cukup.',
                        'icon' => 'moon-star',
                        'color' => 'indigo',
                        'time' => 'Sebelum 21.00',
                        'activity' => 'Kurangi penggunaan gawai sebelum tidur.',
                    ],
                ];

                $colors = [
                    'orange' => ['bg' => 'bg-orange-100 dark:bg-orange-400/10', 'text' => 'text-orange-500', 'number' => 'text-orange-500'],
                    'purple' => ['bg' => 'bg-purple-100 dark:bg-purple-400/10', 'text' => 'text-purple-500', 'number' => 'text-purple-500'],
                    'blue' => ['bg' => 'bg-blue-100 dark:bg-blue-400/10', 'text' => 'text-blue-500', 'number' => 'text-blue-500'],
                    'red' => ['bg' => 'bg-red-100 dark:bg-red-400/10', 'text' => 'text-red-500', 'number' => 'text-red-500'],
                    'yellow' => ['bg' => 'bg-yellow-100 dark:bg-yellow-400/10', 'text' => 'text-yellow-600', 'number' => 'text-yellow-600'],
                    'teal' => ['bg' => 'bg-teal-100 dark:bg-teal-400/10', 'text' => 'text-teal-500', 'number' => 'text-teal-500'],
                    'indigo' => ['bg' => 'bg-indigo-100 dark:bg-indigo-400/10', 'text' => 'text-indigo-500', 'number' => 'text-indigo-500'],
                ];
            @endphp

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($habits as $habit)
                    <article class="habit-card reveal group relative overflow-hidden rounded-[28px] border border-slate-100 bg-white p-7 shadow-sm dark:border-white/10 dark:bg-[#192B24]">

                        <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-slate-50 transition-transform duration-500 group-hover:scale-150 dark:bg-white/[0.03]"></div>

                        <div class="relative flex items-center justify-between">
                            <span class="text-5xl font-black {{ $colors[$habit['color']]['number'] }} opacity-20">
                                {{ $habit['number'] }}
                            </span>

                            <div class="habit-icon flex h-16 w-16 items-center justify-center rounded-2xl {{ $colors[$habit['color']]['bg'] }} {{ $colors[$habit['color']]['text'] }}">
                                <i data-lucide="{{ $habit['icon'] }}" class="h-8 w-8"></i>
                            </div>
                        </div>

                        <h3 class="relative mt-7 text-xl font-extrabold">
                            {{ $habit['title'] }}
                        </h3>

                        <p class="mt-3 min-h-[78px] text-sm leading-7 text-slate-500 dark:text-slate-400">
                            {{ $habit['description'] }}
                        </p>

                        <div class="mt-6 flex items-center gap-2 border-t border-slate-100 pt-5 text-xs font-bold text-emerald-700 dark:border-white/10 dark:text-emerald-300">
                            <i data-lucide="clock-3" class="h-4 w-4"></i>
                            {{ $habit['time'] }}
                        </div>

                        <div class="mt-4 rounded-2xl bg-slate-50 p-4 text-xs leading-6 text-slate-600 dark:bg-white/5 dark:text-slate-300">
                            <i data-lucide="lightbulb" class="mr-1 inline h-4 w-4 text-yellow-500"></i>
                            {{ $habit['activity'] }}
                        </div>
                    </article>
                @endforeach
            </div>

        </div>
    </section>


    <!-- BENEFITS -->
    <section id="manfaat" class="relative overflow-hidden bg-[#087F5B] py-24 text-white">

        <div class="absolute -right-20 -top-20 h-96 w-96 rounded-full border-[60px] border-white/5"></div>
        <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full border-[60px] border-white/5"></div>

        <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
            <div class="grid items-center gap-14 lg:grid-cols-2">

                <div class="reveal">
                    <span class="rounded-full bg-white/15 px-4 py-2 text-xs font-bold tracking-wider">
                        MANFAAT KEBIASAAN BAIK
                    </span>

                    <h2 class="mt-7 text-4xl font-black leading-tight sm:text-5xl">
                        Tumbuh Menjadi
                        <span class="text-[#FFCE73]">Generasi Hebat!</span>
                    </h2>

                    <p class="mt-6 leading-8 text-emerald-50/80">
                        Kebiasaan baik yang dilakukan secara konsisten membantu anak tumbuh menjadi pribadi yang sehat, mandiri, bertanggung jawab, dan peduli terhadap sesama.
                    </p>

                    <a href="#aktivitas"
                        class="mt-8 inline-flex items-center gap-3 rounded-full bg-[#FFB547] px-7 py-4 font-extrabold text-emerald-950 transition hover:-translate-y-1 hover:bg-[#FFD078]">
                        Lihat Aktivitas Harian
                        <i data-lucide="arrow-right" class="h-5 w-5"></i>
                    </a>
                </div>

                <div class="reveal grid grid-cols-2 gap-4">

                    <div class="rounded-3xl bg-white/10 p-6 backdrop-blur-sm">
                        <i data-lucide="heart-pulse" class="h-10 w-10 text-[#FFCE73]"></i>
                        <h3 class="mt-5 text-lg font-extrabold">Tubuh Sehat</h3>
                        <p class="mt-2 text-sm leading-6 text-emerald-50/70">Membantu menjaga kebugaran dan kesehatan fisik.</p>
                    </div>

                    <div class="mt-10 rounded-3xl bg-white/10 p-6 backdrop-blur-sm">
                        <i data-lucide="brain" class="h-10 w-10 text-[#FFCE73]"></i>
                        <h3 class="mt-5 text-lg font-extrabold">Pikiran Cerdas</h3>
                        <p class="mt-2 text-sm leading-6 text-emerald-50/70">Meningkatkan pengetahuan dan rasa ingin tahu.</p>
                    </div>

                    <div class="-mt-10 rounded-3xl bg-white/10 p-6 backdrop-blur-sm">
                        <i data-lucide="shield-check" class="h-10 w-10 text-[#FFCE73]"></i>
                        <h3 class="mt-5 text-lg font-extrabold">Karakter Kuat</h3>
                        <p class="mt-2 text-sm leading-6 text-emerald-50/70">Membentuk disiplin dan tanggung jawab.</p>
                    </div>

                    <div class="rounded-3xl bg-white/10 p-6 backdrop-blur-sm">
                        <i data-lucide="handshake" class="h-10 w-10 text-[#FFCE73]"></i>
                        <h3 class="mt-5 text-lg font-extrabold">Peduli Sesama</h3>
                        <p class="mt-2 text-sm leading-6 text-emerald-50/70">Membangun kepedulian dan sikap gotong royong.</p>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- DAILY ROUTINE -->
    <section id="aktivitas" class="py-24">
        <div class="mx-auto max-w-6xl px-5 lg:px-8">

            <div class="reveal mb-16 text-center">
                <span class="rounded-full bg-orange-100 px-5 py-2 text-xs font-bold text-orange-600 dark:bg-orange-400/10 dark:text-orange-300">
                    JADWAL KEGIATAN
                </span>
                <h2 class="mt-6 text-4xl font-black sm:text-5xl">
                    Sehari Menjadi <span class="gradient-text">Anak Hebat</span>
                </h2>
                <p class="mt-5 text-slate-500 dark:text-slate-400">
                    Contoh rutinitas sederhana yang bisa dilakukan setiap hari.
                </p>
            </div>

            @php
                $routines = [
                    ['time' => '05.00', 'title' => 'Bangun Pagi', 'icon' => 'sunrise', 'color' => 'text-orange-500'],
                    ['time' => '05.30', 'title' => 'Beribadah', 'icon' => 'heart-handshake', 'color' => 'text-purple-500'],
                    ['time' => '06.00', 'title' => 'Berolahraga', 'icon' => 'bike', 'color' => 'text-blue-500'],
                    ['time' => '07.00', 'title' => 'Sarapan Sehat', 'icon' => 'apple', 'color' => 'text-red-500'],
                    ['time' => '08.00', 'title' => 'Belajar', 'icon' => 'book-open', 'color' => 'text-yellow-500'],
                    ['time' => '16.00', 'title' => 'Bermasyarakat', 'icon' => 'users', 'color' => 'text-teal-500'],
                    ['time' => '20.00', 'title' => 'Persiapan Tidur', 'icon' => 'moon-star', 'color' => 'text-indigo-500'],
                ];
            @endphp

            <div class="relative mx-auto max-w-3xl">
                <div class="absolute bottom-8 left-[27px] top-8 w-1 rounded-full bg-emerald-100 dark:bg-emerald-900/50"></div>

                <div class="space-y-5">
                    @foreach($routines as $routine)
                        <div class="reveal relative flex items-center gap-5 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-[#192B24]">

                            <div class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 dark:bg-emerald-900/40">
                                <i data-lucide="{{ $routine['icon'] }}" class="h-7 w-7 {{ $routine['color'] }}"></i>
                            </div>

                            <div class="flex-1">
                                <h3 class="font-extrabold">{{ $routine['title'] }}</h3>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Bangun kebiasaan positif</p>
                            </div>

                            <span class="rounded-full bg-emerald-50 px-4 py-2 text-sm font-extrabold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                {{ $routine['time'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>


    <!-- CTA -->
    <section class="px-5 pb-24">
        <div class="reveal relative mx-auto max-w-6xl overflow-hidden rounded-[40px] bg-gradient-to-r from-emerald-700 via-emerald-600 to-green-500 px-8 py-16 text-center text-white shadow-2xl shadow-emerald-600/20 sm:px-16">

            <div class="absolute -left-12 -top-12 h-48 w-48 rounded-full border-[35px] border-white/10"></div>
            <div class="absolute -bottom-20 -right-10 h-64 w-64 rounded-full border-[45px] border-white/10"></div>

            <div class="relative">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-white/20">
                    <i data-lucide="sparkles" class="h-9 w-9 text-yellow-300"></i>
                </div>

                <h2 class="mx-auto mt-7 max-w-3xl text-4xl font-black leading-tight sm:text-5xl">
                    Yuk, Mulai Kebiasaan Hebatmu Hari Ini!
                </h2>

                <p class="mx-auto mt-6 max-w-xl leading-8 text-emerald-50/80">
                    Tidak perlu menunggu esok hari. Mulailah dari satu kebiasaan kecil dan lakukan secara konsisten!
                </p>

                <a href="#kebiasaan"
                    class="mt-9 inline-flex items-center gap-3 rounded-full bg-white px-8 py-4 font-extrabold text-emerald-700 shadow-xl transition hover:-translate-y-1 hover:bg-yellow-100">
                    Ayo Mulai Sekarang
                    <i data-lucide="arrow-up-right" class="h-5 w-5"></i>
                </a>
            </div>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="border-t border-slate-100 bg-white pt-16 dark:border-white/10 dark:bg-[#0B1511]">
        <div class="mx-auto grid max-w-7xl gap-12 px-5 pb-12 md:grid-cols-3 lg:px-8">

            <div>
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-600 text-white">
                        <i data-lucide="sprout" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-emerald-700 dark:text-emerald-300">ANAK INDONESIA</h3>
                        <p class="text-xs text-slate-500">7 Kebiasaan Hebat</p>
                    </div>
                </div>

                <p class="mt-6 max-w-sm text-sm leading-7 text-slate-500 dark:text-slate-400">
                    Bersama membangun generasi Indonesia yang sehat, cerdas, berkarakter, dan berakhlak mulia melalui kebiasaan positif setiap hari.
                </p>
            </div>

            <div>
                <h3 class="font-extrabold">Navigasi</h3>
                <div class="mt-6 flex flex-col gap-4 text-sm text-slate-500 dark:text-slate-400">
                    <a href="#beranda" class="transition hover:text-emerald-600">Beranda</a>
                    <a href="#kebiasaan" class="transition hover:text-emerald-600">7 Kebiasaan</a>
                    <a href="#manfaat" class="transition hover:text-emerald-600">Manfaat</a>
                    <a href="#aktivitas" class="transition hover:text-emerald-600">Aktivitas Harian</a>
                </div>
            </div>

            <div>
                <h3 class="font-extrabold">Pesan Inspirasi</h3>
                <div class="mt-6 rounded-2xl bg-emerald-50 p-5 dark:bg-emerald-900/20">
                    <i data-lucide="quote" class="h-7 w-7 text-emerald-600"></i>
                    <p class="mt-3 text-sm italic leading-7 text-slate-600 dark:text-slate-300">
                        "Kebiasaan baik hari ini adalah investasi untuk masa depan yang lebih hebat."
                    </p>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-100 px-5 py-6 text-center dark:border-white/10">
            <p class="text-xs text-slate-500 dark:text-slate-400">
                © {{ date('Y') }} 7 Kebiasaan Anak Indonesia Hebat. Semua Hak Dilindungi.
            </p>
        </div>
    </footer>


    <!-- JAVASCRIPT -->
    <script>
        // Render Lucide Icons
        function renderIcons() {
            if (window.lucide) {
                lucide.createIcons();
            }
        }

        renderIcons();

        // DARK MODE
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        function updateThemeIcon() {
            const isDark = document.documentElement.classList.contains('dark');

            themeIcon.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
            renderIcons();
        }

        themeToggle.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');

            localStorage.setItem('theme', isDark ? 'dark' : 'light');

            updateThemeIcon();
        });

        updateThemeIcon();

        // MOBILE MENU
        const menuToggle = document.getElementById('menuToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');

            const isOpen = !mobileMenu.classList.contains('hidden');

            menuToggle.innerHTML = isOpen
                ? '<i data-lucide="x" class="h-5 w-5"></i>'
                : '<i data-lucide="menu" class="h-5 w-5"></i>';

            renderIcons();
        });

        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');

                menuToggle.innerHTML =
                    '<i data-lucide="menu" class="h-5 w-5"></i>';

                renderIcons();
            });
        });

        // NAVBAR SHADOW
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');

            navbar.classList.toggle('shadow-lg', window.scrollY > 30);
        }, { passive: true });

        // REVEAL ANIMATION
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    entry.target.style.transitionDelay =
                        `${(index % 4) * 100}ms`;

                    entry.target.classList.add('active');

                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        document.querySelectorAll('.reveal').forEach(element => {
            observer.observe(element);
        });
    </script>

</body>
</html>
