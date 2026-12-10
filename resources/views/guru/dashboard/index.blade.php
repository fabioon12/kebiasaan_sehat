
@extends('guru.layouts.app')

@section('title', 'Dashboard Guru')
@section('page-heading', 'Dashboard Guru')

@section('content')

<div class="space-y-6">

    {{-- WELCOME BANNER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-700 to-emerald-500 p-6 text-white shadow-lg shadow-emerald-100 sm:p-8">

        <div class="relative z-10 max-w-2xl">

            <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white">
                <i class="fa-solid fa-graduation-cap"></i>
                Panel Guru Pembimbing
            </div>

            <h2 class="text-2xl font-extrabold sm:text-3xl">
                Selamat datang,
                {{ auth()->user()->name }}!
            </h2>

            <p class="mt-3 max-w-xl text-sm leading-relaxed text-emerald-50">
                Mari dampingi siswa membangun tujuh kebiasaan baik.
                Pantau perkembangan mereka dan berikan pendampingan terbaik
                untuk mewujudkan generasi Indonesia yang hebat.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">

                @if(Route::has('guru.siswa.index'))
                    <a
                        href="{{ route('guru.siswa.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50"
                    >
                        <i class="fa-solid fa-users"></i>
                        Lihat Siswa Bimbingan
                    </a>
                @endif

                @if(Route::has('guru.monitoring.index'))
                    <a
                        href="{{ route('guru.monitoring.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20"
                    >
                        <i class="fa-solid fa-chart-line"></i>
                        Monitoring Aktivitas
                    </a>
                @endif

            </div>

        </div>

        <div class="pointer-events-none absolute -right-8 -top-12 hidden h-72 w-72 rounded-full border-[35px] border-white/10 lg:block"></div>
        <div class="pointer-events-none absolute -bottom-28 right-40 hidden h-64 w-64 rounded-full border-[30px] border-white/10 lg:block"></div>

        <i class="fa-solid fa-award pointer-events-none absolute bottom-8 right-12 hidden text-8xl text-white/10 lg:block"></i>

    </div>

    {{-- STATISTIK UTAMA --}}
    <div>
        <div class="mb-4">
            <h3 class="text-lg font-extrabold text-slate-800">
                Ringkasan Pendampingan
            </h3>
            <p class="mt-1 text-xs text-slate-400">
                Informasi siswa dan aktivitas yang menjadi tanggung jawab Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL SISWA --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Siswa Bimbingan
                        </p>
                        <h3 class="mt-2 text-3xl font-extrabold text-slate-800">
                            {{ $totalSiswa }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <i class="fa-solid fa-user-graduate text-xl"></i>
                    </div>
                </div>

                <p class="mt-3 text-xs text-slate-400">
                    Siswa yang ditugaskan kepada Anda
                </p>
            </div>

            {{-- SUDAH MENGISI --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Sudah Mengisi Hari Ini
                        </p>
                        <h3 class="mt-2 text-3xl font-extrabold text-emerald-600">
                            {{ $siswaMengisiHariIni }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                    </div>
                </div>

                <p class="mt-3 text-xs text-slate-400">
                    Siswa yang sudah mengirim laporan hari ini
                </p>
            </div>

            {{-- BELUM MENGISI --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Belum Mengisi Hari Ini
                        </p>
                        <h3 class="mt-2 text-3xl font-extrabold text-amber-600">
                            {{ $siswaBelumMengisiHariIni }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                        <i class="fa-solid fa-clock text-xl"></i>
                    </div>
                </div>

                <p class="mt-3 text-xs text-slate-400">
                    Siswa yang belum mengirim laporan hari ini
                </p>
            </div>

            {{-- PERLU DIPERIKSA --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Perlu Diperiksa
                        </p>
                        <h3 class="mt-2 text-3xl font-extrabold text-purple-600">
                            {{ $perluDiperiksa }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-purple-600">
                        <i class="fa-solid fa-clipboard-list text-xl"></i>
                    </div>
                </div>

                <p class="mt-3 text-xs text-slate-400">
                    Laporan yang menunggu penilaian
                </p>
            </div>

        </div>
    </div>

    {{-- AKTIVITAS HARI INI --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

        {{-- AKTIVITAS SELESAI --}}
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm lg:col-span-1">

            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                    <i class="fa-solid fa-list-check text-lg"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Aktivitas Selesai
                    </h3>
                    <p class="text-xs text-slate-400">
                        Hari ini
                    </p>
                </div>
            </div>

            <h2 class="mt-5 text-4xl font-extrabold text-slate-800">
                {{ $aktivitasSelesaiHariIni }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Jumlah aktivitas kebiasaan yang ditandai selesai oleh siswa.
            </p>

        </div>

        {{-- INFORMASI PENDAMPINGAN --}}
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm lg:col-span-2">

            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <i class="fa-solid fa-lightbulb text-lg"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Panduan Pendampingan
                    </h3>
                    <p class="text-xs text-slate-400">
                        Hal yang dapat dilakukan guru pembimbing
                    </p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="flex gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-eye text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">
                            Pantau Aktivitas
                        </p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">
                            Periksa laporan kebiasaan harian siswa secara berkala.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-comments text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">
                            Berikan Umpan Balik
                        </p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">
                            Berikan masukan yang membangun terhadap perkembangan siswa.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-chart-simple text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">
                            Evaluasi Perkembangan
                        </p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">
                            Amati konsistensi siswa dalam menjalankan tujuh kebiasaan.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-handshake-angle text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">
                            Berikan Pendampingan
                        </p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">
                            Bantu siswa yang mengalami kesulitan membangun kebiasaan baik.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- LAPORAN TERBARU --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">

            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Laporan Aktivitas Terbaru
                    </h3>
                    <p class="text-xs text-slate-400">
                        Laporan dari siswa bimbingan Anda
                    </p>
                </div>
            </div>

            @if(Route::has('guru.monitoring.index'))
                <a
                    href="{{ route('guru.monitoring.index') }}"
                    class="text-xs font-bold text-emerald-600 transition hover:text-emerald-700"
                >
                    Lihat Semua
                    <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            @endif

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[650px] text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Tanggal Laporan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Catatan Siswa</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($laporanTerbaru as $laporan)

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-slate-800">
                                    {{ $laporan->student?->name ?? 'Siswa tidak ditemukan' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $laporan->student?->nisn ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ \Carbon\Carbon::parse($laporan->report_date)->translatedFormat('d F Y') }}
                            </td>

                            <td class="px-6 py-4">

                                @if($laporan->status === 'SUBMITTED')

                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                        <i class="fa-solid fa-clock"></i>
                                        Menunggu Pemeriksaan
                                    </span>

                                @elseif($laporan->status === 'REVIEWED')

                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Sudah Dinilai
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                                        <i class="fa-solid fa-file-pen"></i>
                                        Draft
                                    </span>

                                @endif

                            </td>

                            <td class="px-6 py-4">
                                <p class="max-w-xs truncate text-xs text-slate-500">
                                    {{ $laporan->general_notes ?: 'Tidak ada catatan.' }}
                                </p>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                    <i class="fa-solid fa-folder-open text-xl text-slate-400"></i>
                                </div>

                                <p class="mt-3 text-sm font-bold text-slate-600">
                                    Belum ada laporan aktivitas
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Laporan siswa bimbingan akan muncul di sini.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
