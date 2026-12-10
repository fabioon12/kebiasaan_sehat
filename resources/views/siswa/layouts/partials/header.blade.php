
@php
    $user = auth()->user();

    $inisial = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn($word) => mb_substr($word, 0, 1))
        ->implode('');
@endphp

<header class="sticky top-0 z-50 flex h-[78px] items-center justify-between border-b border-slate-100 bg-white/95 px-4 backdrop-blur-xl sm:px-6 lg:px-8">

    <div class="flex items-center gap-3">
        <button id="desktopSidebarToggle"
                class="hidden h-10 w-10 items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 lg:flex"
                type="button">
            <i data-lucide="panel-left" class="h-5 w-5"></i>
        </button>

        <button id="mobileSidebarToggle"
                class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-50 text-primary-700 lg:hidden"
                type="button">
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>

        <div>
            <h2 class="text-sm font-black text-slate-800 sm:text-base">
                @yield('header-title', 'Dashboard Saya')
            </h2>
            <p class="hidden text-xs text-slate-400 sm:block">
                Mari bangun kebiasaan baik setiap hari!
            </p>
        </div>
    </div>

    <div class="flex items-center gap-3">

        {{-- Tanggal --}}
        <div class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 md:flex">
            <i data-lucide="calendar-days" class="h-4 w-4 text-slate-400"></i>
            <span class="text-xs font-bold text-slate-600">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>

        {{-- Notifikasi --}}
        <button type="button"
                class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50 text-slate-500 hover:bg-primary-50 hover:text-primary-600">
            <i data-lucide="bell" class="h-5 w-5"></i>
            <span class="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-red-500"></span>
        </button>

        {{-- Dropdown Profil --}}
        <div class="relative">

            {{-- Tombol Profil --}}
            <button
                type="button"
                id="profileDropdownButton"
                onclick="document.getElementById('profileDropdown').classList.toggle('hidden')"
                class="flex items-center gap-2 rounded-xl p-1.5 transition hover:bg-slate-100"
            >
                @if($user->image)
                    <img
                        src="{{ asset('storage/' . $user->image) }}"
                        alt="Foto profil {{ $user->name }}"
                        class="h-10 w-10 rounded-xl border border-slate-100 object-cover"
                    >
                @else
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-sm font-bold uppercase text-emerald-700">
                        {{ $inisial }}
                    </div>
                @endif

                <span class="hidden text-sm font-medium text-slate-700 sm:block">
                    {{ $user->name }}
                </span>

                <svg class="h-4 w-4 text-slate-500" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="m19 9-7 7-7-7"/>
                </svg>
            </button>

            {{-- Dropdown Menu --}}
            <div
                id="profileDropdown"
                class="absolute right-0 z-50 mt-3 hidden w-64 overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-xl"
            >

                {{-- Informasi User --}}
                <div class="border-b border-slate-100 px-4 py-4">
                    <div class="flex items-center gap-3">

                        @if($user->image)
                            <img
                                src="{{ asset('storage/' . $user->image) }}"
                                alt="Foto profil {{ $user->name }}"
                                class="h-10 w-10 rounded-xl border border-slate-100 object-cover"
                            >
                        @else
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-sm font-bold uppercase text-emerald-700">
                                {{ $inisial }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">
                                {{ $user->name }}
                            </p>
                            <p class="truncate text-xs text-slate-500">
                                {{ $user->email }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Menu --}}
                <div class="p-2">

                    <a href="{{ route('siswa.profil.index') }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-blue-600">
                        <i data-lucide="user-round" class="h-5 w-5"></i>
                        Profil Saya
                    </a>

                    <a href="{{ route('siswa.profil.edit') }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-blue-600">
                        <i data-lucide="user-pen" class="h-5 w-5"></i>
                        Edit Profil
                    </a>

                    <div class="my-1 border-t border-slate-100"></div>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            onclick="return confirm('Apakah Anda yakin ingin keluar?')"
                            class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-red-600 transition hover:bg-red-50">
                            <i data-lucide="log-out" class="h-5 w-5"></i>
                            Logout
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>
</header>

<script>
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('profileDropdown');
        const button = document.getElementById('profileDropdownButton');

        if (
            dropdown &&
            !dropdown.contains(event.target) &&
            !button.contains(event.target)
        ) {
            dropdown.classList.add('hidden');
        }
    });
</script>
