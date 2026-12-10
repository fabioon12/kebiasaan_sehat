
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Anak Indonesia Hebat</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Configuration -->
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

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f8faf9;
        }

        /* Background decoration */
        .login-bg {
            background:
                radial-gradient(circle at 10% 10%, rgba(185,239,202,.5), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(255,219,157,.35), transparent 30%),
                #f8faf9;
        }

        /* Entrance animation */
        .login-card {
            animation: fadeUp .8s cubic-bezier(.22,1,.36,1) both;
        }

        .illustration {
            animation: fadeIn .9s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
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

        /* Floating decoration */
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

        /* Input focus */
        .input-field {
            transition: all .25s ease;
        }

        .input-field:focus-within {
            border-color: #20B978;
            box-shadow: 0 0 0 4px rgba(32,185,120,.10);
        }

        /* Button */
        .login-button {
            transition: all .25s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(8,127,91,.22);
        }

        .login-button:active {
            transform: scale(.98);
        }

        /* Loader overlay */
        #pageLoader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(248,250,249,.96);
            backdrop-filter: blur(8px);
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
                transform: scale(.92);
                opacity: .7;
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

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body class="login-bg min-h-screen">

    <!-- LOADER -->
    <div id="pageLoader">
        <div class="flex flex-col items-center text-center">
            <div class="loader-logo mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-600 text-white shadow-xl shadow-emerald-200">
                <i data-lucide="graduation-cap" class="h-10 w-10"></i>
            </div>

            <h2 class="text-xl font-black text-gray-800">
                Anak Indonesia Hebat
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                Menyiapkan pengalaman belajar terbaik...
            </p>

            <div class="loader-bar mt-6"></div>
        </div>
    </div>


    <!-- MAIN CONTENT -->
    <main class="flex min-h-screen items-center justify-center px-4 py-8 sm:px-6">

        <div class="grid w-full max-w-6xl overflow-hidden rounded-[32px] bg-white shadow-2xl shadow-emerald-900/10 lg:grid-cols-2">

            <!-- LEFT PANEL -->
            <section class="illustration relative hidden min-h-[680px] flex-col justify-between overflow-hidden bg-gradient-to-br from-emerald-700 via-emerald-600 to-lime-600 p-12 text-white lg:flex">

                <!-- Decorative circles -->
                <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full border-[40px] border-white/10"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full border-[50px] border-white/10"></div>

                <!-- Header -->
                <div class="relative z-10">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 backdrop-blur">
                            <i data-lucide="graduation-cap" class="h-7 w-7"></i>
                        </div>

                        <div>
                            <h2 class="text-lg font-extrabold">Anak Indonesia Hebat</h2>
                            <p class="text-xs text-emerald-100">Platform Pembiasaan Positif</p>
                        </div>
                    </div>

                    <div class="mt-14">
                        <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold tracking-wide">
                            ✨ GENERASI HEBAT INDONESIA
                        </span>

                        <h1 class="mt-7 max-w-md text-4xl font-black leading-tight xl:text-5xl">
                            Mulai Kebiasaan Baik,
                            <span class="text-lime-200">Raih Masa Depan Hebat!</span>
                        </h1>

                        <p class="mt-5 max-w-md text-sm leading-7 text-emerald-50">
                            Bangun tujuh kebiasaan positif setiap hari untuk menjadi generasi Indonesia yang sehat, cerdas, disiplin, dan berkarakter.
                        </p>
                    </div>
                </div>

                <!-- Illustration -->
                <div class="relative z-10 mx-auto flex w-full max-w-sm items-center justify-center py-8">

                    <div class="absolute h-72 w-72 rounded-full bg-white/10"></div>

                    <div class="relative flex aspect-square w-full items-center justify-center overflow-hidden rounded-[45%] border-8 border-white/20 bg-gradient-to-br from-lime-100 to-orange-100 shadow-2xl">

                        <img
                            src="{{ asset('images/anak-indonesia.jpeg') }}"
                            alt="Ilustrasi anak Indonesia"
                            class="h-full w-full object-cover"
                            onerror="this.style.display='none'; document.getElementById('illustrationFallback').classList.remove('hidden')">

                        <div id="illustrationFallback" class="absolute inset-0 hidden flex-col items-center justify-center gap-4 text-emerald-700">
                            <i data-lucide="users-round" class="h-28 w-28"></i>
                            <span class="text-center text-xl font-black">Anak Indonesia Hebat!</span>
                        </div>
                    </div>

                    <!-- Floating badges -->
                    <div class="float-item absolute -left-5 top-10 rounded-2xl bg-white p-4 text-emerald-700 shadow-xl">
                        <i data-lucide="sunrise" class="h-7 w-7"></i>
                        <p class="mt-1 text-xs font-extrabold">Bangun Pagi</p>
                    </div>

                    <div class="float-item delay absolute -right-5 bottom-12 rounded-2xl bg-white p-4 text-emerald-700 shadow-xl">
                        <i data-lucide="heart-pulse" class="h-7 w-7"></i>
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


            <!-- RIGHT PANEL / LOGIN FORM -->
            <section class="login-card flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-14">

                <!-- Mobile Logo -->
                <div class="mb-10 flex items-center gap-3 lg:hidden">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-600 text-white">
                        <i data-lucide="graduation-cap" class="h-7 w-7"></i>
                    </div>

                    <div>
                        <h2 class="font-extrabold text-gray-800">Anak Indonesia Hebat</h2>
                        <p class="text-xs text-gray-500">Platform Pembiasaan Positif</p>
                    </div>
                </div>

                <!-- Heading -->
                <div class="mb-9">
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="lock-keyhole" class="h-7 w-7"></i>
                    </div>

                    <h2 class="text-3xl font-black tracking-tight text-gray-900">
                        Selamat Datang!
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-gray-500">
                        Silakan masuk ke akun Anda untuk melanjutkan perjalanan menjadi Anak Indonesia Hebat.
                    </p>
                </div>

                <!-- Error Message -->
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <div class="flex items-center gap-2 font-bold">
                            <i data-lucide="alert-circle" class="h-5 w-5"></i>
                            Login gagal
                        </div>

                        <ul class="mt-2 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Login Form -->
                <form id="loginForm"
                    action="{{ route('login.process') }}"
                    method="POST"
                    class="space-y-5">

                    @csrf

                    <!-- Notifikasi sukses -->
                    @if (session('success'))
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                            <div class="flex items-center gap-2">
                                <i data-lucide="check-circle" class="h-5 w-5 shrink-0"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Notifikasi error -->
                    @if (session('error'))
                        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
                            <div class="flex items-center gap-2">
                                <i data-lucide="alert-circle" class="h-5 w-5 shrink-0"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Email -->
                    <div>
                        <label for="email" class="mb-2 block text-sm font-bold text-gray-700">
                            Email
                        </label>

                        <div class="input-field flex items-center gap-3 rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3.5 transition focus-within:border-emerald-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-emerald-500/10">
                            <i data-lucide="mail" class="h-5 w-5 shrink-0 text-gray-400"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email Anda"
                                autocomplete="email"
                                required
                                autofocus
                                class="w-full bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400">
                        </div>

                        @error('email')
                            <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-red-500">
                                <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label for="password" class="block text-sm font-bold text-gray-700">
                                Password
                            </label>
                        </div>

                        <div class="input-field flex items-center gap-3 rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3.5 transition focus-within:border-emerald-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-emerald-500/10">
                            <i data-lucide="lock" class="h-5 w-5 shrink-0 text-gray-400"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                                class="w-full bg-transparent text-sm font-medium text-gray-800 outline-none placeholder:text-gray-400">

                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="shrink-0 text-gray-400 transition hover:text-emerald-600"
                                    aria-label="Tampilkan password">

                                    <i data-lucide="eye" class="h-5 w-5"></i>
                                </button>
                        </div>

                        @error('password')
                            <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-red-500">
                                <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between gap-3">
                        <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">

                            Ingat saya
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                            class="text-sm font-bold text-emerald-700 transition hover:text-emerald-900">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        id="loginButton"
                        class="login-button flex w-full items-center justify-center gap-3 rounded-2xl bg-emerald-600 px-5 py-4 text-sm font-extrabold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 hover:shadow-xl disabled:cursor-not-allowed disabled:opacity-70">

                        <span id="buttonText">Masuk ke Akun</span>

                        <i data-lucide="arrow-right" id="buttonIcon" class="h-5 w-5"></i>
                    </button>

                </form>

                <!-- Bottom Info -->
                <div class="mt-9 rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-emerald-600">
                            <i data-lucide="lightbulb" class="h-5 w-5"></i>
                        </div>

                        <div>
                            <p class="text-xs font-extrabold text-emerald-800">
                                Siap Menjadi Lebih Hebat?
                            </p>

                            <p class="mt-1 text-xs leading-5 text-emerald-700">
                                Mulailah dari kebiasaan kecil dan lakukan secara konsisten setiap hari.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-500">
                        Belum memiliki akun?

                        <a href="{{ route('register') }}"
                        class="font-extrabold text-emerald-700 transition hover:text-emerald-900 hover:underline">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
                <p class="mt-8 text-center text-xs text-gray-400">
                    © {{ date('Y') }} Anak Indonesia Hebat. Semua hak dilindungi.
                </p>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // =====================================================
        // 1. RENDER LUCIDE ICONS
        // =====================================================
        function renderIcons() {
            if (window.lucide) {
                lucide.createIcons();
            }
        }

        renderIcons();


        // =====================================================
        // 2. KONFIGURASI SWEETALERT
        // =====================================================
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            background: '#ffffff',
            color: '#1f2937',
            customClass: {
                popup: 'rounded-2xl shadow-xl'
            }
        });


        // =====================================================
        // 3. NOTIFIKASI ERROR VALIDASI LARAVEL
        // =====================================================
        @if ($errors->any())

            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                html: `
                    <div class="text-sm text-gray-600 space-y-2">
                        @foreach ($errors->all() as $error)
                            <div class="rounded-xl bg-red-50 border border-red-100 p-3 text-red-700">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ addslashes($error) }}
                            </div>
                        @endforeach
                    </div>
                `,
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#087F5B',
                allowOutsideClick: false,
                customClass: {
                    popup: 'rounded-3xl',
                    confirmButton: 'rounded-xl px-6 py-3 font-bold'
                }
            });

        @endif


        // =====================================================
        // 4. NOTIFIKASI BERHASIL
        // =====================================================
        @if (session('success'))

            Toast.fire({
                icon: 'success',
                title: @json(session('success'))
            });

        @endif


        // =====================================================
        // 5. NOTIFIKASI ERROR DARI SESSION
        // =====================================================
        @if (session('error'))

            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: @json(session('error')),
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#087F5B',
                customClass: {
                    popup: 'rounded-3xl',
                    confirmButton: 'rounded-xl px-6 py-3 font-bold'
                }
            });

        @endif


        // =====================================================
        // 6. NOTIFIKASI STATUS
        // =====================================================
        @if (session('status'))

            Toast.fire({
                icon: 'success',
                title: @json(session('status'))
            });

        @endif


        // =====================================================
        // 7. HIDE PAGE LOADER
        // =====================================================
        window.addEventListener('load', function () {
            setTimeout(function () {
                const loader = document.getElementById('pageLoader');

                if (loader) {
                    loader.classList.add('hidden-loader');
                }
            }, 500);
        });





        // =====================================================
        // 9. LOGIN LOADING
        // =====================================================
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');
        const buttonText = document.getElementById('buttonText');
        const buttonIcon = document.getElementById('buttonIcon');

        if (loginForm) {

            loginForm.addEventListener('submit', function (event) {

                if (!loginForm.checkValidity()) {
                    return;
                }

                loginButton.disabled = true;

                loginButton.classList.add(
                    'opacity-80',
                    'cursor-not-allowed'
                );

                buttonText.textContent = 'Memproses Login...';

                buttonIcon.outerHTML = `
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
                `;

                // Tampilkan loader
                document.getElementById('pageLoader')
                    .classList.remove('hidden-loader');

            });
        }
    </script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // RENDER LUCIDE ICON
    // ==========================================
    function renderIcons() {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    renderIcons();


    // ==========================================
    // TOGGLE PASSWORD
    // ==========================================
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {

        togglePassword.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            // Ubah tipe input
            passwordInput.type = isHidden ? 'text' : 'password';

            // Ubah icon
            togglePassword.innerHTML = isHidden
                ? '<i data-lucide="eye-off" class="h-5 w-5"></i>'
                : '<i data-lucide="eye" class="h-5 w-5"></i>';

            // Ubah accessibility label
            togglePassword.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            renderIcons();
        });
    }


    // ==========================================
    // LOGIN LOADING
    // ==========================================
    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');
    const buttonText = document.getElementById('buttonText');

    if (loginForm) {

        loginForm.addEventListener('submit', function () {

            if (!loginForm.checkValidity()) {
                return;
            }

            loginButton.disabled = true;

            loginButton.classList.add(
                'opacity-80',
                'cursor-not-allowed'
            );

            buttonText.textContent = 'Memproses Login...';

            loginButton.querySelector('#buttonIcon').outerHTML = `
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
            `;

            // Tampilkan loader
            document.getElementById('pageLoader')
                ?.classList.remove('hidden-loader');

        });
    }

});
</script>

</body>
</html>
