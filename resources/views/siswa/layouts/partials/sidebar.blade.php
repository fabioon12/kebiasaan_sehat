
@php
    $menus = [
        [
            'heading' => 'MENU UTAMA',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'icon' => 'layout-dashboard',
                    'route' => 'siswa.dashboard',
                    'active' => 'siswa.dashboard',
                ],
                [
                    'label' => 'Isi Aktivitas Harian',
                    'icon' => 'clipboard-pen-line',
                    'route' => 'siswa.aktivitas.index',
                    'active' => 'siswa.aktivitas.*',
                ],
                [
                    'label' => 'Riwayat Aktivitas',
                    'icon' => 'history',
                    'route' => 'siswa.riwayat.index',
                    'active' => 'siswa.riwayat.*',
                ],
            ],
        ],
        [
            'heading' => 'PERKEMBANGAN',
            'items' => [
                [
                    'label' => 'Progres Kebiasaan',
                    'icon' => 'chart-no-axes-column-increasing',
                    'route' => 'siswa.progress.index',
                    'active' => 'siswa.progress.*',
                ],
                [
                    'label' => 'Lencana Saya',
                    'icon' => 'medal',
                    'route' => 'siswa.lencana.index',
                    'active' => 'siswa.lencana.*',
                ],
            ],
        ],
        [
            'heading' => 'PENDAMPINGAN',
            'items' => [
                [
                    'label' => 'Umpan Balik Guru',
                    'icon' => 'message-circle',
                    'route' => 'siswa.umpan-balik.index',
                    'active' => 'siswa.umpan-balik.*',
                ],
            ],
        ],
    ];
@endphp

<aside class="sidebar fixed left-0 top-0 flex h-screen flex-col border-r border-indigo-100 bg-white">

    {{-- Brand --}}
    <div class="flex h-[78px] shrink-0 items-center gap-3 border-b border-indigo-50 px-5">

        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/25">
            <i data-lucide="sprout" class="h-6 w-6"></i>
        </div>

        <div class="sidebar-text">
            <h1 class="text-sm font-black leading-tight text-slate-800">
                Anak Indonesia
            </h1>

            <p class="text-xs font-extrabold text-indigo-600">
                HEBAT!
            </p>
        </div>

    </div>

    {{-- Navigation --}}
    <div class="custom-scrollbar flex-1 overflow-y-auto px-3 py-6">

        @foreach($menus as $group)

            <div class="mb-7">

                {{-- Heading Menu --}}
                <p class="sidebar-heading mb-3 px-3 text-[10px] font-black tracking-widest text-slate-400">
                    {{ $group['heading'] }}
                </p>

                <div class="space-y-1">

                    @foreach($group['items'] as $item)

                        @php
                            $active = request()->routeIs($item['active']);

                            $routeExists = Route::has($item['route']);
                        @endphp

                        <a href="{{ $routeExists ? route($item['route']) : '#' }}"
                           class="sidebar-link flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition-all duration-200
                           {{ $active
                                ? 'active bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100'
                                : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-700' }}"
                           title="{{ $item['label'] }}">

                            {{-- Icon --}}
                            <i data-lucide="{{ $item['icon'] }}"
                               class="h-5 w-5 shrink-0 {{ $active ? 'text-indigo-600' : '' }}">
                            </i>

                            {{-- Label --}}
                            <span class="sidebar-text whitespace-nowrap">
                                {{ $item['label'] }}
                            </span>

                            {{-- Active Indicator --}}
                            @if($active)
                                <span class="ml-auto h-2 w-2 rounded-full bg-indigo-500"></span>
                            @endif

                        </a>

                    @endforeach

                </div>

            </div>

        @endforeach

    </div>

    {{-- Motivational Card --}}
    <div class="sidebar-text mt-auto shrink-0 p-3 pt-0">

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-600 p-4 text-white shadow-lg shadow-indigo-500/20">

            {{-- Decorative Elements --}}
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-8 -left-5 h-20 w-20 rounded-full bg-white/10"></div>

            <div class="relative z-10">

                {{-- Icon --}}
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-white/20">
                    <i data-lucide="star" class="h-5 w-5"></i>
                </div>

                {{-- Motivation Text --}}
                <p class="text-sm font-black">
                    Kamu Anak Hebat!
                </p>

                <p class="mt-1 text-xs leading-relaxed text-indigo-100">
                    Lakukan kebiasaan baik setiap hari untuk masa depan yang lebih baik.
                </p>

                <div class="mt-3 flex items-center gap-1.5 text-[10px] font-bold text-white/80">
                    <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                    Terus tumbuh dan berprestasi!
                </div>

            </div>

        </div>

    </div>

</aside>
