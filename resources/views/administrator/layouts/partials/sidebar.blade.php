
@php
    $currentRoute = Route::currentRouteName();

    $menuItems = [
        [
            'title' => 'MENU UTAMA',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'icon' => 'layout-dashboard',
                    'route' => 'administrator.dashboard',
                    'active' => ['administrator.dashboard'],
                ],
            ],
        ],
        [
            'title' => 'MANAJEMEN PENGGUNA',
            'items' => [
                [
                    'label' => 'Data Siswa',
                    'icon' => 'users',
                    'route' => 'administrator.siswa.index',
                    'active' => ['administrator.siswa.*'],
                ],
                [
                    'label' => 'Data Guru',
                    'icon' => 'graduation-cap',
                    'route' => 'administrator.guru.index',
                    'active' => ['administrator.guru.*'],
                ],
                [
                    'label' => 'Guru Pembimbing',
                    'icon' => 'user-round-check',
                    'route' => 'administrator.guru-pembimbing.index',
                    'active' => ['administrator.guru-pembimbing.*'],
                ],
            ],
        ],
        [
            'title' => 'MONITORING',
            'items' => [
                [
                    'label' => 'Aktivitas Siswa',
                    'icon' => 'clipboard-check',
                    'route' => 'administrator.aktivitas-siswa.index',
                    'active' => ['administrator.aktivitas-siswa.*'],
                ],
                [
                    'label' => '7 Kebiasaan',
                    'icon' => 'heart-pulse',
                    'route' => 'administrator.kebiasaan.index',
                    'active' => ['administrator.kebiasaan.*'],
                ],
            ],
        ],
        [
            'title' => 'LAPORAN',
            'items' => [
                [
                    'label' => 'Laporan Aktivitas',
                    'icon' => 'chart-no-axes-combined',
                    'route' => 'administrator.laporan-aktivitas.index',
                    'active' => ['administrator.laporan-aktivitas.*'],
                ],
            ],
        ],
        [
            'title' => 'PENGATURAN',
            'items' => [
                [
                    'label' => 'Pengaturan Sistem',
                    'icon' => 'settings',
                    'route' => 'administrator.pengaturan.index',
                    'active' => ['administrator.pengaturan.*'],
                ],
            ],
        ],
    ];
@endphp

<aside id="sidebar"
    class="sidebar-transition fixed inset-y-0 left-0 z-50 flex w-[270px] flex-col border-r border-slate-100 bg-white md:translate-x-0">

    {{-- BRAND --}}
    <div class="sidebar-brand flex h-[76px] items-center justify-between border-b border-slate-100 px-5">

        <a href="{{ Route::has('administrator.dashboard') ? route('administrator.dashboard') : '#' }}"
           class="flex min-w-0 items-center gap-3">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-lg shadow-emerald-600/20">
                <i data-lucide="heart-handshake" class="h-6 w-6"></i>
            </div>

            <div class="brand-text min-w-0">
                <h1 class="truncate text-sm font-extrabold text-slate-800">
                    Anak Indonesia
                </h1>
                <p class="text-xs font-semibold text-emerald-600">
                    Hebat
                </p>
            </div>
        </a>

        <button id="closeSidebar"
            class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 md:hidden">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>
    </div>


    {{-- ADMIN PROFILE --}}
    <div class="mx-4 mt-5 rounded-2xl bg-emerald-50 p-3">
        <div class="flex items-center gap-3">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
            </div>

            <div class="sidebar-label min-w-0">
                <p class="truncate text-sm font-bold text-emerald-900">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </p>
                <p class="text-xs font-medium text-emerald-700">
                    Administrator
                </p>
            </div>
        </div>
    </div>


    {{-- NAVIGATION --}}
    <nav class="mt-6 flex-1 space-y-6 overflow-y-auto px-4 pb-6">

        @foreach($menuItems as $group)
            <div>
                <p class="sidebar-section-title mb-3 px-3 text-[10px] font-extrabold tracking-[1.5px] text-slate-400">
                    {{ $group['title'] }}
                </p>

                <div class="space-y-1">

                    @foreach($group['items'] as $item)

                        @php
                            $isActive = collect($item['active'])->contains(
                                fn($pattern) => request()->routeIs($pattern)
                            );

                            $routeExists = Route::has($item['route']);
                        @endphp

                        <a href="{{ $routeExists ? route($item['route']) : '#' }}"
                           title="{{ $item['label'] }}"
                           class="sidebar-link group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                           {{ $isActive
                                ? 'nav-active'
                                : 'text-slate-500 hover:bg-emerald-50 hover:text-emerald-700' }}">

                            <i data-lucide="{{ $item['icon'] }}"
                               class="h-[19px] w-[19px] shrink-0"></i>

                            <span class="sidebar-label flex-1">
                                {{ $item['label'] }}
                            </span>

                            @if($isActive)
                                <span class="sidebar-label h-1.5 w-1.5 rounded-full bg-white"></span>
                            @endif

                        </a>

                    @endforeach

                </div>
            </div>
        @endforeach

    </nav>


    {{-- SIDEBAR FOOTER --}}
    <div class="border-t border-slate-100 p-4">
        <div class="sidebar-label mb-3 rounded-xl bg-slate-50 p-3">
            <div class="flex items-center gap-2 text-emerald-600">
                <i data-lucide="heart" class="h-4 w-4"></i>
                <span class="text-xs font-bold">Anak Indonesia Hebat</span>
            </div>
            <p class="mt-1 text-[10px] leading-relaxed text-slate-400">
                Membentuk generasi sehat, cerdas, dan berkarakter.
            </p>
        </div>

        <button id="toggleSidebar"
            class="hidden w-full items-center justify-center gap-2 rounded-xl border border-slate-200 py-2.5 text-xs font-semibold text-slate-500 transition hover:bg-slate-50 md:flex">
            <i data-lucide="panel-left-close" class="h-4 w-4"></i>
            <span class="sidebar-label">Ciutkan Sidebar</span>
        </button>
    </div>

</aside>
