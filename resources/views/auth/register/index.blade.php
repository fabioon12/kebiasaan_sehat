
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#087F5B">

    <title>Daftar Akun - Anak Indonesia Hebat</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#087F5B',
                            light: '#20B978',
                            dark: '#056044'
                        }
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f7faf8;
        }

        .page-background {
            background:
                radial-gradient(circle at 5% 5%, rgba(32,185,120,.12), transparent 28%),
                radial-gradient(circle at 95% 95%, rgba(250,204,21,.10), transparent 28%),
                #f7faf8;
        }

        .register-card {
            animation: fadeUp .7s cubic-bezier(.22,1,.36,1) both;
        }

        .illustration-panel {
            animation: fadeIn .9s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .float-item {
            animation: floating 5s ease-in-out infinite;
        }

        .float-item.delay {
            animation-delay: 1.5s;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .input-wrapper {
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .input-wrapper:focus-within {
            border-color: #20B978;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(32,185,120,.10);
        }

        .role-option {
            transition: all .2s ease;
        }

        .role-option:hover {
            transform: translateY(-2px);
        }

        .submit-button {
            transition: all .2s ease;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(8,127,91,.20);
        }

        .submit-button:active {
            transform: scale(.98);
        }

        /* Loader */
        #pageLoader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(248,250,249,.96);
            backdrop-filter: blur(10px);
            transition: opacity .35s ease, visibility .35s ease;
        }

        #pageLoader.hidden-loader {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .loader-logo {
            animation: pulseLogo 1.5s ease-in-out infinite;
        }

        @keyframes pulseLogo {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(.93);
                opacity: .75;
            }
        }

        .loader-bar {
            width: 150px;
            height: 5px;
            overflow: hidden;
            border-radius: 20px;
            background: #d1fae5;
        }

        .loader-bar::after {
            content: '';
            display: block;
            width: 45%;
            height: 100%;
            border-radius: 20px;
            background: #087F5B;
            animation: loading 1.2s ease-in-out infinite;
        }

        @keyframes loading {
            0% { transform: translateX(-110%); }
            100% { transform: translateX(330%); }
        }

        .form-section {
            animation: fadeUp .3s ease both;
        }

        @media (max-width: 640px) {
            .register-card {
                padding: 28px 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body class="page-background min-h-screen">

    <!-- ==========================================
         PAGE LOADER
    =========================================== -->
    <div id="pageLoader">
        <div class="flex flex-col items-center text-center px-6">
            <div class="loader-logo mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-600 text-white shadow-xl shadow-emerald-200">
                <i data-lucide="graduation-cap" class="h-10 w-10"></i>
            </div>

            <h2 class="text-xl font-black text-gray-800">
                Anak Indonesia Hebat
            </h2>

            <p id="loaderMessage" class="mt-2 text-sm text-gray-500">
                Menyiapkan halaman pendaftaran...
            </p>

            <div class="loader-bar mt-6"></div>
        </div>
    </div>


    <!-- ==========================================
         MAIN
    =========================================== -->
    <main class="flex min-h-screen items-center justify-center px-3 py-5 sm:px-6 sm:py-8 lg:px-8">

        <div class="grid w-full max-w-6xl overflow-hidden rounded-3xl bg-white shadow-2xl shadow-emerald-950/10 lg:grid-cols-[.9fr_1.1fr] lg:rounded-[32px]">

            <!-- ==================================
                 LEFT ILLUSTRATION
            =================================== -->
            <section class="illustration-panel relative hidden min-h-[850px] flex-col justify-between overflow-hidden bg-gradient-to-br from-emerald-800 via-emerald-700 to-lime-600 p-10 text-white xl:flex xl:p-12">

                <!-- Decorative elements -->
                <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full border-[40px] border-white/10"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full border-[50px] border-white/10"></div>
                <div class="absolute right-20 top-1/2 h-3 w-3 rounded-full bg-lime-200/70"></div>
                <div class="absolute bottom-1/3 left-16 h-2 w-2 rounded-full bg-white/50"></div>

                <!-- Brand -->
                <div class="relative z-10">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 backdrop-blur">
                            <i data-lucide="graduation-cap" class="h-7 w-7"></i>
                        </div>

                        <div>
                            <h2 class="text-lg font-extrabold">
                                Anak Indonesia Hebat
                            </h2>
                            <p class="text-xs text-emerald-100">
                                Platform Pembiasaan Positif
                            </p>
                        </div>
                    </div>

                    <div class="mt-14">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold tracking-wide">
                            <i data-lucide="sparkles" class="h-4 w-4"></i>
                            MULAI PERJALANANMU
                        </span>

                        <h1 class="mt-7 max-w-md text-4xl font-black leading-tight xl:text-5xl">
                            Satu Langkah Kecil,
                            <span class="text-lime-200">
                                Awal Perubahan Besar!
                            </span>
                        </h1>

                        <p class="mt-5 max-w-md text-sm leading-7 text-emerald-50">
                            Bergabunglah dan mulai bangun kebiasaan positif untuk menjadi generasi Indonesia yang sehat, cerdas, disiplin, dan berkarakter.
                        </p>
                    </div>
                </div>

                <!-- Illustration -->
                <div class="relative z-10 mx-auto flex w-full max-w-sm items-center justify-center py-8">
                    <div class="absolute h-72 w-72 rounded-full bg-white/10"></div>

                    <div class="relative aspect-square w-full overflow-hidden rounded-[42%] border-[8px] border-white/20 bg-gradient-to-br from-lime-100 to-orange-100 shadow-2xl">
                        <img
                            src="{{ asset('images/anak-indonesia.jpeg') }}"
                            alt="Ilustrasi Anak Indonesia"
                            class="h-full w-full object-cover"
                            onerror="this.style.display='none'; document.getElementById('illustrationFallback').classList.remove('hidden')"
                        >

                        <div id="illustrationFallback" class="absolute inset-0 hidden flex-col items-center justify-center gap-4 text-emerald-700">
                            <i data-lucide="users-round" class="h-24 w-24"></i>
                            <span class="text-center text-xl font-black">
                                Anak Indonesia Hebat!
                            </span>
                        </div>
                    </div>

                    <div class="float-item absolute -left-5 top-10 rounded-2xl bg-white p-4 text-emerald-700 shadow-xl">
                        <i data-lucide="book-open" class="h-7 w-7"></i>
                        <p class="mt-1 text-xs font-extrabold">Terus Belajar</p>
                    </div>

                    <div class="float-item delay absolute -right-5 bottom-12 rounded-2xl bg-white p-4 text-emerald-700 shadow-xl">
                        <i data-lucide="heart" class="h-7 w-7"></i>
                        <p class="mt-1 text-xs font-extrabold">Hidup Sehat</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="relative z-10 flex items-center justify-between border-t border-white/20 pt-6 text-xs text-emerald-100">
                    <span>© {{ date('Y') }} Anak Indonesia Hebat</span>

                    <span class="flex items-center gap-2">
                        <i data-lucide="sparkles" class="h-4 w-4"></i>
                        Tumbuh Bersama
                    </span>
                </div>
            </section>


            <!-- ==================================
                 RIGHT REGISTER FORM
            =================================== -->
            <section class="register-card flex min-w-0 flex-col justify-center px-5 py-8 sm:px-10 sm:py-10 lg:px-12 xl:px-14">

                <!-- Mobile Brand -->
                <div class="mb-8 flex items-center gap-3 xl:hidden">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-lg shadow-emerald-600/20">
                        <i data-lucide="graduation-cap" class="h-6 w-6"></i>
                    </div>

                    <div class="min-w-0">
                        <h2 class="truncate text-sm font-extrabold text-gray-800 sm:text-base">
                            Anak Indonesia Hebat
                        </h2>
                        <p class="text-xs text-gray-500">
                            Platform Pembiasaan Positif
                        </p>
                    </div>
                </div>


                <!-- Heading -->
                <div class="mb-7">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="user-plus" class="h-6 w-6"></i>
                    </div>

                    <h2 class="text-2xl font-black tracking-tight text-gray-900 sm:text-3xl">
                        Buat Akun Baru
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Lengkapi informasi berikut untuk memulai perjalanan menjadi Anak Indonesia Hebat.
                    </p>
                </div>


                <!-- Error Message -->
                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <div class="flex items-center gap-2 font-bold">
                            <i data-lucide="alert-circle" class="h-5 w-5 shrink-0"></i>
                            Pendaftaran belum berhasil
                        </div>

                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                <!-- ==================================
                     REGISTER FORM
                =================================== -->
                <form
                    id="registerForm"
                    action="{{ url('/register') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-5"
                >
                    @csrf

                    @php
                        $selectedRole = old('role', 'STUDENT');
                    @endphp

                    {{-- ==========================================
                        PILIH JENIS AKUN
                    =========================================== --}}
                    <div>
                        <label class="mb-3 block text-sm font-bold text-gray-700">
                            Daftar Sebagai
                        </label>

                        <div class="grid grid-cols-2 gap-3">
                            <button
                                type="button"
                                id="studentOption"
                                class="role-option rounded-2xl border-2 p-3 text-left transition sm:p-4"
                                aria-pressed="{{ $selectedRole === 'STUDENT' ? 'true' : 'false' }}"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white">
                                        <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                                    </div>

                                    <div>
                                        <p class="text-sm font-extrabold text-gray-800">Siswa</p>
                                        <p class="text-xs text-gray-500">Akun pelajar</p>
                                    </div>
                                </div>
                            </button>

                            <button
                                type="button"
                                id="teacherOption"
                                class="role-option rounded-2xl border-2 p-3 text-left transition sm:p-4"
                                aria-pressed="{{ $selectedRole === 'TEACHER' ? 'true' : 'false' }}"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white">
                                        <i data-lucide="user-round-check" class="h-5 w-5"></i>
                                    </div>

                                    <div>
                                        <p class="text-sm font-extrabold text-gray-800">Guru</p>
                                        <p class="text-xs text-gray-500">Akun pengajar</p>
                                    </div>
                                </div>
                            </button>
                        </div>

                        <input
                            type="hidden"
                            name="role"
                            id="role"
                            value="{{ $selectedRole }}"
                        >

                        @error('role')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- ==========================================
                        DATA UMUM
                    =========================================== --}}
                    <div class="space-y-4 border-t border-gray-100 pt-5">

                        <div>
                            <h3 class="text-sm font-extrabold text-gray-800">
                                Informasi Pribadi
                            </h3>
                            <p class="mt-1 text-xs text-gray-400">
                                Masukkan informasi dasar akun Anda.
                            </p>
                        </div>

                        {{-- Nama --}}
                        <div>
                            <label for="name" class="mb-2 block text-sm font-bold text-gray-700">
                                Nama Lengkap
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="user-round" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Masukkan nama lengkap"
                                    autocomplete="name"
                                    maxlength="255"
                                    required
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >
                            </div>

                            @error('name')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="mb-2 block text-sm font-bold text-gray-700">
                                Email
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="mail" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    autocomplete="email"
                                    required
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >
                            </div>

                            @error('email')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div>
                            <label for="jenis_kelamin" class="mb-2 block text-sm font-bold text-gray-700">
                                Jenis Kelamin
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="users" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <select
                                    id="jenis_kelamin"
                                    name="jenis_kelamin"
                                    required
                                    class="w-full bg-transparent text-sm font-medium text-gray-800 outline-none"
                                >
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>
                                    <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>
                                </select>
                            </div>

                            @error('jenis_kelamin')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nomor Telepon --}}
                        <div>
                            <label for="no_telepon" class="mb-2 block text-sm font-bold text-gray-700">
                                Nomor Telepon
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="phone" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="tel"
                                    id="no_telepon"
                                    name="no_telepon"
                                    value="{{ old('no_telepon') }}"
                                    placeholder="Contoh: 081234567890"
                                    maxlength="20"
                                    autocomplete="tel"
                                    required
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >
                            </div>

                            @error('no_telepon')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Foto Profil --}}
                        <div>
                            <label for="image" class="mb-2 block text-sm font-bold text-gray-700">
                                Foto Profil
                                <span class="font-normal text-gray-400">(Opsional)</span>
                            </label>

                            <div class="flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 p-3">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-emerald-100">
                                    <img
                                        id="imagePreview"
                                        src=""
                                        alt="Preview foto profil"
                                        class="hidden h-full w-full object-cover"
                                    >

                                    <i
                                        id="imagePlaceholder"
                                        data-lucide="user-round"
                                        class="h-7 w-7 text-emerald-600"
                                    ></i>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <input
                                        type="file"
                                        name="image"
                                        id="image"
                                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                        class="block w-full min-w-0 text-xs text-gray-500 file:mr-2 file:rounded-lg file:border-0 file:bg-emerald-100 file:px-3 file:py-2 file:font-bold file:text-emerald-700 hover:file:bg-emerald-200"
                                    >

                                    <p class="mt-1 text-[11px] text-gray-400">
                                        JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                    </p>
                                </div>
                            </div>

                            <p id="imageError" class="mt-1 hidden text-xs text-red-500"></p>

                            @error('image')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>


                    {{-- ==========================================
                        DATA SISWA
                    =========================================== --}}
                    <div
                        id="studentFields"
                        class="space-y-4 border-t border-gray-100 pt-5"
                    >
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                <h3 class="text-sm font-extrabold text-emerald-700">
                                    Informasi Siswa
                                </h3>
                            </div>

                            <p class="mt-1 text-xs text-gray-400">
                                Lengkapi identitas akademik Anda.
                            </p>
                        </div>

                        {{-- NISN --}}
                        <div>
                            <label for="nisn" class="mb-2 block text-sm font-bold text-gray-700">
                                NISN
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="id-card" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="nisn"
                                    name="nisn"
                                    value="{{ old('nisn') }}"
                                    placeholder="Masukkan NISN"
                                    inputmode="numeric"
                                    maxlength="20"
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >
                            </div>

                            @error('nisn')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jurusan --}}
                        <div>
                            <label for="jurusan" class="mb-2 block text-sm font-bold text-gray-700">
                                Jurusan
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="book-open" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="jurusan"
                                    name="jurusan"
                                    value="{{ old('jurusan') }}"
                                    placeholder="Contoh: Rekayasa Perangkat Lunak"
                                    maxlength="255"
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >
                            </div>

                            @error('jurusan')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kelas --}}
                        <div>
                            <label for="kelas" class="mb-2 block text-sm font-bold text-gray-700">
                                Kelas
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="graduation-cap" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <select
                                    id="kelas"
                                    name="kelas"
                                    class="w-full bg-transparent text-sm font-medium text-gray-800 outline-none"
                                >
                                    <option value="">Pilih kelas</option>
                                    <option value="X" {{ old('kelas') === 'X' ? 'selected' : '' }}>Kelas X</option>
                                    <option value="XI" {{ old('kelas') === 'XI' ? 'selected' : '' }}>Kelas XI</option>
                                    <option value="XII" {{ old('kelas') === 'XII' ? 'selected' : '' }}>Kelas XII</option>
                                </select>
                            </div>

                            @error('kelas')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Offering --}}
                        <div>
                            <label for="offering" class="mb-2 block text-sm font-bold text-gray-700">
                                Offering / Rombongan Belajar
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="users" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="offering"
                                    name="offering"
                                    value="{{ old('offering') }}"
                                    placeholder="Contoh: X RPL 1"
                                    maxlength="255"
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >
                            </div>

                            @error('offering')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>


                    {{-- ==========================================
                        DATA GURU
                    =========================================== --}}
                    <div
                        id="teacherFields"
                        class="hidden space-y-4 border-t border-gray-100 pt-5"
                    >
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                                <h3 class="text-sm font-extrabold text-blue-700">
                                    Informasi Guru
                                </h3>
                            </div>

                            <p class="mt-1 text-xs text-gray-400">
                                Lengkapi identitas dan bidang pengajaran Anda.
                            </p>
                        </div>

                        {{-- NIDN --}}
                        <div>
                            <label for="nidn" class="mb-2 block text-sm font-bold text-gray-700">
                                NIDN
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="id-card" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="nidn"
                                    name="nidn"
                                    value="{{ old('nidn') }}"
                                    placeholder="Masukkan NIDN"
                                    maxlength="30"
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >
                            </div>

                            @error('nidn')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- NUPTK --}}
                        <div>
                            <label for="nuptk" class="mb-2 block text-sm font-bold text-gray-700">
                                NUPTK
                                <span class="font-normal text-gray-400">(Opsional)</span>
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="badge-check" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="nuptk"
                                    name="nuptk"
                                    value="{{ old('nuptk') }}"
                                    placeholder="Masukkan NUPTK"
                                    maxlength="30"
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >
                            </div>

                            @error('nuptk')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Mata Pelajaran --}}
                        <div>
                            <label for="mapel" class="mb-2 block text-sm font-bold text-gray-700">
                                Mata Pelajaran
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="book-marked" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="mapel"
                                    name="mapel"
                                    value="{{ old('mapel') }}"
                                    placeholder="Contoh: Pemrograman Web"
                                    maxlength="255"
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >
                            </div>

                            @error('mapel')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>


                    {{-- ==========================================
                        PASSWORD
                    =========================================== --}}
                    <div class="space-y-4 border-t border-gray-100 pt-5">

                        {{-- Password --}}
                        <div>
                            <label for="password" class="mb-2 block text-sm font-bold text-gray-700">
                                Password
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="lock" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >

                                <button
                                    type="button"
                                    class="password-toggle shrink-0 text-gray-400 transition hover:text-emerald-600"
                                    data-target="password"
                                    aria-label="Tampilkan password"
                                >
                                    <i data-lucide="eye" class="h-5 w-5"></i>
                                </button>
                            </div>

                            @error('password')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-bold text-gray-700">
                                Konfirmasi Password
                            </label>

                            <div class="input-wrapper flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                                <i data-lucide="shield-check" class="h-5 w-5 shrink-0 text-gray-400"></i>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Ulangi password"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                    class="w-full min-w-0 bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400"
                                >

                                <button
                                    type="button"
                                    class="password-toggle shrink-0 text-gray-400 transition hover:text-emerald-600"
                                    data-target="password_confirmation"
                                    aria-label="Tampilkan konfirmasi password"
                                >
                                    <i data-lucide="eye" class="h-5 w-5"></i>
                                </button>
                            </div>

                            <p id="passwordMessage" class="mt-2 hidden text-xs font-medium text-red-500">
                                Password dan konfirmasi password tidak sama.
                            </p>
                        </div>
                    </div>


                    {{-- ==========================================
                        PERSETUJUAN
                    =========================================== --}}
                    <div class="pt-1">
                        <label class="flex cursor-pointer items-start gap-2.5 text-xs leading-5 text-gray-500">
                            <input
                                type="checkbox"
                                id="terms"
                                required
                                class="mt-0.5 h-4 w-4 shrink-0 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                            >

                            <span>
                                Saya menyetujui ketentuan penggunaan dan kebijakan privasi
                                platform Anak Indonesia Hebat.
                            </span>
                        </label>
                    </div>


                    {{-- ==========================================
                        TOMBOL DAFTAR
                    =========================================== --}}
                    <button
                        type="submit"
                        id="registerButton"
                        class="submit-button flex w-full items-center justify-center gap-3 rounded-xl bg-emerald-600 px-5 py-4 text-sm font-extrabold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700"
                    >
                        <span id="buttonText">
                            {{ $selectedRole === 'TEACHER' ? 'Daftar sebagai Guru' : 'Daftar sebagai Siswa' }}
                        </span>

                        <i data-lucide="arrow-right" class="h-5 w-5"></i>
                    </button>

                </form>

                <!-- LOGIN LINK -->
                <div class="mt-7 text-center">
                    <p class="text-sm text-gray-500">
                        Sudah memiliki akun?

                        <a
                            href="{{ route('login') }}"
                            class="font-extrabold text-emerald-700 transition hover:text-emerald-900"
                        >
                            Masuk di sini
                        </a>
                    </p>
                </div>


                <!-- INFO CARD -->
                <div class="mt-7 rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-emerald-600">
                            <i data-lucide="lightbulb" class="h-5 w-5"></i>
                        </div>

                        <div>
                            <p class="text-xs font-extrabold text-emerald-800">
                                Mulai dari Sekarang!
                            </p>

                            <p class="mt-1 text-xs leading-5 text-emerald-700">
                                Kebiasaan baik yang dilakukan setiap hari akan membentuk masa depan yang lebih baik.
                            </p>
                        </div>
                    </div>
                </div>


                <!-- FOOTER -->
                <p class="mt-7 text-center text-xs text-gray-400">
                    © {{ date('Y') }} Anak Indonesia Hebat. Semua hak dilindungi.
                </p>

            </section>
        </div>
    </main>


    <!-- ==========================================
         JAVASCRIPT
    =========================================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --------------------------------------
            // RENDER ICON
            // --------------------------------------
            function renderIcons() {
                if (window.lucide) {
                    lucide.createIcons();
                }
            }

            renderIcons();


            // --------------------------------------
            // LOADER
            // --------------------------------------
            const pageLoader = document.getElementById('pageLoader');
            const loaderMessage = document.getElementById('loaderMessage');

            window.addEventListener('load', function () {
                setTimeout(function () {
                    pageLoader.classList.add('hidden-loader');
                }, 350);
            });


            // --------------------------------------
            // ROLE SELECTOR
            // --------------------------------------
            const studentOption = document.getElementById('studentOption');
            const teacherOption = document.getElementById('teacherOption');

            const studentFields = document.getElementById('studentFields');
            const teacherFields = document.getElementById('teacherFields');

            const roleInput = document.getElementById('role');
            const registerButton = document.getElementById('registerButton');
            const buttonText = document.getElementById('buttonText');

            function setRole(role) {

                role = role === 'TEACHER' ? 'TEACHER' : 'STUDENT';

                roleInput.value = role;

                const isStudent = role === 'STUDENT';

                // Tampilkan dan sembunyikan form
                studentFields.classList.toggle('hidden', !isStudent);
                teacherFields.classList.toggle('hidden', isStudent);

                // Atur required dan disabled pada field sesuai role
                studentFields.querySelectorAll('input').forEach(function (input) {
                    input.required = isStudent;
                    input.disabled = !isStudent;
                });

                teacherFields.querySelectorAll('input').forEach(function (input) {
                    input.required = !isStudent;
                    input.disabled = isStudent;
                });

                // Styling pilihan siswa
                studentOption.classList.toggle('border-emerald-600', isStudent);
                studentOption.classList.toggle('bg-emerald-50', isStudent);
                studentOption.classList.toggle('border-gray-200', !isStudent);
                studentOption.classList.toggle('bg-white', !isStudent);

                // Styling pilihan guru
                teacherOption.classList.toggle('border-blue-600', !isStudent);
                teacherOption.classList.toggle('bg-blue-50', !isStudent);
                teacherOption.classList.toggle('border-gray-200', isStudent);
                teacherOption.classList.toggle('bg-white', isStudent);

                // Accessibility
                studentOption.setAttribute('aria-pressed', String(isStudent));
                teacherOption.setAttribute('aria-pressed', String(!isStudent));

                // Warna tombol submit
                registerButton.classList.toggle('bg-emerald-600', isStudent);
                registerButton.classList.toggle('hover:bg-emerald-700', isStudent);
                registerButton.classList.toggle('bg-blue-600', !isStudent);
                registerButton.classList.toggle('hover:bg-blue-700', !isStudent);

                buttonText.textContent = isStudent
                    ? 'Daftar sebagai Siswa'
                    : 'Daftar sebagai Guru';
            }

            studentOption.addEventListener('click', function () {
                setRole('STUDENT');
            });

            teacherOption.addEventListener('click', function () {
                setRole('TEACHER');
            });

            // Pertahankan pilihan jika validasi Laravel gagal
            setRole(roleInput.value);


            // --------------------------------------
            // PASSWORD VISIBILITY
            // --------------------------------------
            document.querySelectorAll('.password-toggle').forEach(function (button) {

                button.addEventListener('click', function () {

                    const target = document.getElementById(this.dataset.target);
                    const isPassword = target.type === 'password';

                    target.type = isPassword ? 'text' : 'password';

                    this.innerHTML = isPassword
                        ? '<i data-lucide="eye-off" class="h-5 w-5"></i>'
                        : '<i data-lucide="eye" class="h-5 w-5"></i>';

                    renderIcons();
                });
            });


            // --------------------------------------
            // PASSWORD CONFIRMATION
            // --------------------------------------
            const password = document.getElementById('password');
            const passwordConfirmation = document.getElementById('password_confirmation');
            const passwordMessage = document.getElementById('passwordMessage');

            function checkPassword() {

                if (
                    passwordConfirmation.value &&
                    password.value !== passwordConfirmation.value
                ) {
                    passwordConfirmation.setCustomValidity('Konfirmasi password tidak sama.');
                    passwordMessage.classList.remove('hidden');
                    return false;
                }

                passwordConfirmation.setCustomValidity('');
                passwordMessage.classList.add('hidden');

                return true;
            }

            password.addEventListener('input', checkPassword);
            passwordConfirmation.addEventListener('input', checkPassword);


            // --------------------------------------
            // IMAGE PREVIEW & VALIDATION
            // --------------------------------------
            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('imagePreview');
            const imagePlaceholder = document.getElementById('imagePlaceholder');
            const imageError = document.getElementById('imageError');

            imageInput.addEventListener('change', function () {

                const file = this.files[0];

                imageError.classList.add('hidden');

                if (!file) {
                    imagePreview.classList.add('hidden');
                    imagePlaceholder.classList.remove('hidden');
                    return;
                }

                const maxSize = 2 * 1024 * 1024;

                if (file.size > maxSize) {
                    this.value = '';
                    imagePreview.classList.add('hidden');
                    imagePlaceholder.classList.remove('hidden');
                    imageError.classList.remove('hidden');
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    this.value = '';
                    imagePreview.classList.add('hidden');
                    imagePlaceholder.classList.remove('hidden');
                    imageError.textContent = 'Format foto harus JPG, PNG, atau WEBP.';
                    imageError.classList.remove('hidden');
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {
                    imagePreview.src = event.target.result;
                    imagePreview.classList.remove('hidden');
                    imagePlaceholder.classList.add('hidden');
                };

                reader.readAsDataURL(file);
            });


            // --------------------------------------
            // FORM SUBMISSION
            // --------------------------------------
            const registerForm = document.getElementById('registerForm');

            registerForm.addEventListener('submit', function (event) {

                if (!checkPassword()) {
                    event.preventDefault();
                    passwordConfirmation.reportValidity();
                    return;
                }

                if (!registerForm.checkValidity()) {
                    event.preventDefault();
                    registerForm.reportValidity();
                    return;
                }

                const button = document.getElementById('registerButton');

                button.disabled = true;
                button.classList.add('opacity-80', 'cursor-not-allowed');

                buttonText.textContent = 'Memproses Pendaftaran...';

                button.querySelector('svg, i')?.remove();

                button.insertAdjacentHTML('beforeend', `
                    <svg class="h-5 w-5 animate-spin"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24">
                        <circle class="opacity-25"
                                cx="12" cy="12" r="10"
                                stroke="currentColor"
                                stroke-width="4"></circle>
                        <path class="opacity-75"
                              fill="currentColor"
                              d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                `);

                loaderMessage.textContent = 'Sedang memproses pendaftaran Anda...';

                pageLoader.classList.remove('hidden-loader');
            });

        });
    </script>

</body>
</html>
