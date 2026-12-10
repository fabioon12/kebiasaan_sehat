
<header class="sticky top-0 z-30 flex h-[76px] items-center justify-between border-b border-slate-100 bg-white/95 px-4 backdrop-blur-xl sm:px-6 lg:px-8">

    {{-- LEFT --}}
    <div class="flex items-center gap-3">

        <button id="mobileSidebarToggle"
            class="rounded-xl border border-slate-200 p-2.5 text-slate-600 hover:bg-slate-50 md:hidden">
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>

        <div class="hidden md:block">
            <p class="text-xs font-medium text-slate-400">
                Halaman Administrator
            </p>
            <h2 class="text-sm font-bold text-slate-800">
                @yield('page-heading', 'Dashboard')
            </h2>
        </div>

        <div class="md:hidden">
            <h2 class="text-sm font-bold text-slate-800">
                @yield('page-heading', 'Dashboard')
            </h2>
        </div>

    </div>


    {{-- RIGHT --}}
    <div class="flex items-center gap-3">

        {{-- DATE --}}
        <div class="hidden items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 sm:flex">
            <i data-lucide="calendar-days" class="h-4 w-4 text-emerald-600"></i>
            <span class="text-xs font-semibold text-slate-600">
                {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>


        {{-- NOTIFICATION --}}
        <div class="relative">
            <button id="notificationButton"
                class="relative rounded-xl border border-slate-200 p-2.5 text-slate-500 transition hover:bg-slate-50">
                <i data-lucide="bell" class="h-5 w-5"></i>
                <span class="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-rose-500"></span>
            </button>

            <div id="notificationDropdown"
                class="absolute right-0 top-14 hidden w-72 rounded-2xl border border-slate-100 bg-white p-4 shadow-xl">

                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800">Notifikasi</h3>
                    <span class="rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-600">
                        Terbaru
                    </span>
                </div>

                <div class="mt-4 rounded-xl bg-slate-50 p-3">
                    <p class="text-xs font-semibold text-slate-700">
                        Selamat datang!
                    </p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Selamat mengelola platform Anak Indonesia Hebat.
                    </p>
                </div>

            </div>
        </div>


        {{-- PROFILE --}}
        <div class="relative">
            <button id="profileButton"
                class="flex items-center gap-2 rounded-xl border border-slate-200 p-1.5 pr-3 transition hover:bg-slate-50">

                <div class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-lg bg-emerald-100 text-sm font-bold text-emerald-700">
                    @if(auth()->user()?->image)
                        <img src="{{ asset('storage/' . auth()->user()->image) }}"
                             alt="Foto profil"
                             class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    @endif
                </div>

                <div class="hidden text-left sm:block">
                    <p class="max-w-[120px] truncate text-xs font-bold text-slate-800">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </p>
                    <p class="text-[10px] text-slate-400">
                        Administrator
                    </p>
                </div>

                <i data-lucide="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block"></i>
            </button>


            {{-- DROPDOWN --}}
            <div id="profileDropdown"
                class="absolute right-0 top-14 hidden w-56 rounded-2xl border border-slate-100 bg-white p-2 shadow-xl">

                <div class="border-b border-slate-100 px-3 py-3">
                    <p class="truncate text-sm font-bold text-slate-800">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </p>
                    <p class="truncate text-xs text-slate-400">
                        {{ auth()->user()->email ?? '' }}
                    </p>
                </div>

                <a href="#"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-50">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                    Profil Saya
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-50">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        Keluar
                    </button>
                </form>

            </div>
        </div>

    </div>

</header>
