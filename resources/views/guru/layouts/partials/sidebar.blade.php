

@php
    $menuItems = [
        [
            'section' => 'MENU UTAMA',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'icon' => 'fa-solid fa-house',
                    'route' => 'guru.dashboard',
                    'active' => 'guru.dashboard',
                ],
            ],
        ],
        [
            'section' => 'PENDAMPINGAN',
            'items' => [
                [
                    'label' => 'Siswa Bimbingan',
                    'icon' => 'fa-solid fa-user-graduate',
                    'route' => 'guru.siswa.index',
                    'active' => 'guru.siswa.*',
                ],
                [
                    'label' => 'Monitoring Aktivitas',
                    'icon' => 'fa-solid fa-chart-line',
                    'route' => 'guru.monitoring.index',
                    'active' => 'guru.monitoring.*',
                ],
                [
                    'label' => 'Aktivitas Siswa',
                    'icon' => 'fa-solid fa-list-check',
                    'route' => 'guru.aktivitas.index',
                    'active' => 'guru.aktivitas.*',
                ],
                [
                    'label' => 'Penilaian Siswa',
                    'icon' => 'fa-solid fa-clipboard-check',
                    'route' => 'guru.penilaian.index',
                    'active' => 'guru.penilaian.*',
                ],
            ],
        ],
        [
            'section' => 'LAPORAN',
            'items' => [
                [
                    'label' => 'Rekapitulasi',
                    'icon' => 'fa-solid fa-file-lines',
                    'route' => 'guru.rekapitulasi.index',
                    'active' => 'guru.rekapitulasi.*',
                ],
            ],
        ],
        [
            'section' => 'PENGATURAN',
            'items' => [
                [
                    'label' => 'Profil Saya',
                    'icon' => 'fa-solid fa-user-gear',
                    'route' => 'guru.profil.index',
                    'active' => 'guru.profil.*',
                ],
            ],
        ],
    ];
@endphp


<aside
    id="guruSidebar"
    class="sidebar-transition fixed left-0 top-0 z-50 flex h-screen w-72 -translate-x-full flex-col border-r border-slate-200 bg-white lg:translate-x-0"
>

    {{-- BRAND --}}
    <div class="flex h-20 shrink-0 items-center gap-3 border-b border-slate-100 px-6">

        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-lg shadow-emerald-200">
            <i class="fa-solid fa-graduation-cap text-xl"></i>
        </div>

        <div class="sidebar-brand-text min-w-0">
            <h2 class="text-lg font-extrabold tracking-tight text-slate-800">
                SIHEBAT
            </h2>

            <p class="text-[10px] font-medium text-slate-400">
                Panel Guru Pembimbing
            </p>
        </div>

        {{-- TUTUP SIDEBAR MOBILE --}}
        <button
            type="button"
            onclick="document.getElementById('mobileSidebarButton').click()"
            class="ml-auto flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 lg:hidden"
        >
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    {{-- IDENTITAS GURU --}}
    <div class="mx-4 mt-5 rounded-2xl bg-emerald-50 p-3">

        <div class="flex items-center gap-3">

            @if(auth()->user()->image)
                <img
                    src="{{ asset('storage/' . auth()->user()->image) }}"
                    alt="{{ auth()->user()->name }}"
                    class="h-10 w-10 shrink-0 rounded-full border-2 border-white object-cover"
                >
            @else
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-200 font-bold text-emerald-800">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif

            <div class="sidebar-label min-w-0">
                <p class="truncate text-xs font-bold text-slate-800">
                    {{ auth()->user()->name }}
                </p>

                <p class="mt-0.5 text-[10px] font-medium text-emerald-700">
                    Guru Pembimbing
                </p>
            </div>

        </div>

    </div>

    {{-- MENU --}}
    <nav class="mt-5 flex-1 space-y-6 overflow-y-auto px-4 pb-5">

        @foreach($menuItems as $group)

            <div>

                <p class="sidebar-section-title mb-2 px-3 text-[10px] font-extrabold tracking-widest text-slate-400">
                    {{ $group['section'] }}
                </p>

                <div class="space-y-1">

                    @foreach($group['items'] as $item)

                        @php
                            $isActive = request()->routeIs($item['active']);
                        @endphp

                        <a
                            href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                            title="{{ $item['label'] }}"
                            class="sidebar-link {{ $isActive ? 'active' : 'text-slate-500' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold"
                        >

                            <i class="{{ $item['icon'] }} w-5 text-center text-base"></i>

                            <span class="sidebar-label">
                                {{ $item['label'] }}
                            </span>

                            @if($isActive)
                                <span class="sidebar-label ml-auto h-2 w-2 rounded-full bg-emerald-500"></span>
                            @endif

                        </a>

                    @endforeach

                </div>

            </div>

        @endforeach

    </nav>

    {{-- FOOTER SIDEBAR --}}
    <div class="shrink-0 border-t border-slate-100 p-4">

        <div class="sidebar-label rounded-xl bg-slate-50 p-3">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-emerald-600"></i>

                <p class="text-[10px] font-semibold text-slate-600">
                    SIHEBAT - Guru
                </p>
            </div>

            <p class="mt-1 text-[10px] leading-relaxed text-slate-400">
                Dampingi siswa membangun tujuh kebiasaan baik setiap hari.
            </p>
        </div>

    </div>

</aside>
