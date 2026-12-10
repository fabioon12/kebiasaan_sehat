
@extends('administrator.layouts.app')

@section('title', 'Dashboard Administrator')
@section('page-heading', 'Dashboard Overview')

@section('content')

<div class="mx-auto max-w-[1600px] space-y-7">

    {{-- WELCOME BANNER --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-700 via-emerald-600 to-teal-500 p-6 text-white shadow-xl shadow-emerald-900/10 md:p-9">

        <div class="relative z-10 max-w-2xl">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold backdrop-blur">
                <span class="h-2 w-2 rounded-full bg-emerald-200"></span>
                Administrator Panel
            </div>

            <h1 class="text-2xl font-extrabold leading-tight md:text-3xl">
                Selamat Datang,
                {{ auth()->user()->name ?? 'Administrator' }}!
            </h1>

            <p class="mt-3 max-w-xl text-sm leading-relaxed text-emerald-50 md:text-base">
                Pantau perkembangan dan pengelolaan Gerakan 7 Kebiasaan Anak Indonesia Hebat.
                Bersama kita bangun generasi yang sehat, cerdas, dan berkarakter.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ Route::has('administrator.guru-pembimbing.index') ? route('administrator.guru-pembimbing.index') : '#' }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow-lg transition hover:bg-emerald-50">
                    <i data-lucide="user-round-check" class="h-4 w-4"></i>
                    Kelola Guru Pembimbing
                </a>

                <a href="{{ Route::has('administrator.aktivitas.index') ? route('administrator.aktivitas.index') : '#' }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                    <i data-lucide="chart-no-axes-combined" class="h-4 w-4"></i>
                    Lihat Monitoring
                </a>
            </div>
        </div>

        <div class="pointer-events-none absolute -right-12 -top-24 h-80 w-80 rounded-full border-[35px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-40 right-36 h-80 w-80 rounded-full border-[35px] border-white/10"></div>

        <div class="pointer-events-none absolute bottom-0 right-8 hidden opacity-20 lg:block">
            <i data-lucide="heart-handshake" class="h-64 w-64"></i>
        </div>

    </section>


    {{-- STATISTICS --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-slate-800">
                Ringkasan Platform
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Gambaran umum data pengguna dan aktivitas platform.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- SISWA --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <i data-lucide="users" class="h-6 w-6"></i>
                    </div>
                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-600">
                        SISWA
                    </span>
                </div>

                <h3 class="mt-5 text-3xl font-extrabold text-slate-800">
                    {{ $totalSiswa ?? 0 }}
                </h3>
                <p class="mt-1 text-sm text-slate-500">Total siswa terdaftar</p>
            </div>


            {{-- GURU --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                        <i data-lucide="graduation-cap" class="h-6 w-6"></i>
                    </div>
                    <span class="rounded-full bg-violet-50 px-2.5 py-1 text-[10px] font-bold text-violet-600">
                        GURU
                    </span>
                </div>

                <h3 class="mt-5 text-3xl font-extrabold text-slate-800">
                    {{ $totalGuru ?? 0 }}
                </h3>
                <p class="mt-1 text-sm text-slate-500">Total guru terdaftar</p>
            </div>


            {{-- TERBIMBING --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="user-check" class="h-6 w-6"></i>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-600">
                        PEMBIMBING
                    </span>
                </div>

                <h3 class="mt-5 text-3xl font-extrabold text-slate-800">
                    {{ $siswaTerbimbing ?? 0 }}
                </h3>
                <p class="mt-1 text-sm text-slate-500">Siswa sudah memiliki guru</p>
            </div>


            {{-- BELUM TERBIMBING --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <i data-lucide="user-round-search" class="h-6 w-6"></i>
                    </div>
                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-600">
                        PERLU TINDAKAN
                    </span>
                </div>

                <h3 class="mt-5 text-3xl font-extrabold text-slate-800">
                    {{ $siswaBelumTerbimbing ?? 0 }}
                </h3>
                <p class="mt-1 text-sm text-slate-500">Belum memiliki guru pembimbing</p>
            </div>

        </div>
    </section>


    {{-- MONITORING --}}
    <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- AKTIVITAS --}}
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm xl:col-span-2 md:p-6">

            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-bold text-slate-800">
                        Monitoring Aktivitas Siswa
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Ringkasan penginputan aktivitas hari ini.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Hari ini
                </span>
            </div>

            <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium text-slate-500">Sudah Mengisi</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-emerald-600">
                        {{ $siswaMengisiHariIni ?? 0 }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Siswa</p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium text-slate-500">Belum Mengisi</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-amber-500">
                        {{ $siswaBelumMengisiHariIni ?? 0 }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Siswa</p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium text-slate-500">Total Aktivitas</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-blue-600">
                        {{ $totalAktivitasHariIni ?? 0 }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Catatan aktivitas</p>
                </div>

            </div>

            <div class="mt-6 rounded-xl border border-slate-100 p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="lightbulb" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-700">
                            Informasi Monitoring
                        </p>
                        <p class="mt-1 text-xs text-slate-400">
                            Pantau konsistensi siswa dalam mengisi aktivitas 7 kebiasaan.
                        </p>
                    </div>
                </div>
            </div>

        </div>


        {{-- RINGKASAN KEBIASAAN --}}
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm md:p-6">

            <h2 class="font-bold text-slate-800">
                7 Kebiasaan Anak Hebat
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Program kebiasaan yang dimonitor.
            </p>

            @php
                $habits = [
                    ['name' => 'Bangun Pagi', 'icon' => 'sunrise', 'color' => 'bg-amber-100 text-amber-600'],
                    ['name' => 'Beribadah', 'icon' => 'heart-handshake', 'color' => 'bg-violet-100 text-violet-600'],
                    ['name' => 'Berolahraga', 'icon' => 'bike', 'color' => 'bg-blue-100 text-blue-600'],
                    ['name' => 'Makan Sehat dan Bergizi', 'icon' => 'apple', 'color' => 'bg-rose-100 text-rose-600'],
                    ['name' => 'Gemar Belajar', 'icon' => 'book-open', 'color' => 'bg-indigo-100 text-indigo-600'],
                    ['name' => 'Bermasyarakat', 'icon' => 'users-round', 'color' => 'bg-emerald-100 text-emerald-600'],
                    ['name' => 'Tidur Cepat', 'icon' => 'moon', 'color' => 'bg-sky-100 text-sky-600'],
                ];
            @endphp

            <div class="mt-5 space-y-3">
                @foreach($habits as $habit)
                    <div class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $habit['color'] }}">
                            <i data-lucide="{{ $habit['icon'] }}" class="h-4 w-4"></i>
                        </div>
                        <p class="text-xs font-semibold text-slate-600">
                            {{ $habit['name'] }}
                        </p>
                    </div>
                @endforeach
            </div>

        </div>

    </section>


    {{-- QUICK ACTION --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-slate-800">
                Akses Cepat
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola bagian penting platform melalui menu berikut.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            @php
                $quickActions = [
                    [
                        'title' => 'Data Siswa',
                        'description' => 'Kelola akun dan data siswa.',
                        'icon' => 'users',
                        'color' => 'bg-blue-50 text-blue-600',
                        'route' => 'administrator.siswa.index',
                    ],
                    [
                        'title' => 'Data Guru',
                        'description' => 'Kelola akun guru platform.',
                        'icon' => 'graduation-cap',
                        'color' => 'bg-violet-50 text-violet-600',
                        'route' => 'administrator.guru.index',
                    ],
                    [
                        'title' => 'Guru Pembimbing',
                        'description' => 'Atur pembagian guru dan siswa.',
                        'icon' => 'user-round-check',
                        'color' => 'bg-emerald-50 text-emerald-600',
                        'route' => 'administrator.guru-pembimbing.index',
                    ],
                    [
                        'title' => 'Laporan Aktivitas',
                        'description' => 'Lihat rekap aktivitas siswa.',
                        'icon' => 'chart-no-axes-combined',
                        'color' => 'bg-amber-50 text-amber-600',
                        'route' => 'administrator.laporan.index',
                    ],
                ];
            @endphp

            @foreach($quickActions as $action)
                <a href="{{ Route::has($action['route']) ? route($action['route']) : '#' }}"
                   class="group flex items-center gap-4 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $action['color'] }}">
                        <i data-lucide="{{ $action['icon'] }}" class="h-6 w-6"></i>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-bold text-slate-800 group-hover:text-emerald-700">
                            {{ $action['title'] }}
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">
                            {{ $action['description'] }}
                        </p>
                    </div>

                    <i data-lucide="arrow-up-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:text-emerald-600"></i>

                </a>
            @endforeach

        </div>
    </section>

</div>

@endsection
