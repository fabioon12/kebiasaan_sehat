
@extends('siswa.layouts.app')

@section('title', 'Progress Kebiasaan')
@section('header-title', 'Progress Kebiasaan')

@section('content')

@php
    $jumlahKebiasaan = $progressKebiasaan->count();

    $warna = [
        'bangun-pagi' => [
            'bg' => 'bg-amber-50',
            'text' => 'text-amber-600',
            'bar' => 'bg-amber-500',
        ],
        'beribadah' => [
            'bg' => 'bg-purple-50',
            'text' => 'text-purple-600',
            'bar' => 'bg-purple-500',
        ],
        'berolahraga' => [
            'bg' => 'bg-blue-50',
            'text' => 'text-blue-600',
            'bar' => 'bg-blue-500',
        ],
        'makan-sehat-dan-bergizi' => [
            'bg' => 'bg-green-50',
            'text' => 'text-green-600',
            'bar' => 'bg-green-500',
        ],
        'gemar-belajar' => [
            'bg' => 'bg-indigo-50',
            'text' => 'text-indigo-600',
            'bar' => 'bg-indigo-500',
        ],
        'bermasyarakat' => [
            'bg' => 'bg-pink-50',
            'text' => 'text-pink-600',
            'bar' => 'bg-pink-500',
        ],
        'tidur-cepat' => [
            'bg' => 'bg-cyan-50',
            'text' => 'text-cyan-600',
            'bar' => 'bg-cyan-500',
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-400">
            <a href="{{ route('siswa.dashboard') }}"
               class="transition hover:text-emerald-600">
                Dashboard
            </a>

            <i data-lucide="chevron-right" class="h-4 w-4"></i>

            <span class="font-medium text-emerald-600">
                Progress Kebiasaan
            </span>
        </div>

        <h2 class="mt-2 text-2xl font-bold text-gray-800">
            Progress Kebiasaan Saya
        </h2>

        <p class="mt-1 text-sm leading-relaxed text-gray-500">
            Pantau perkembangan dan konsistensimu dalam membangun
            tujuh kebiasaan baik setiap hari.
        </p>
    </div>

    {{-- FILTER PERIODE --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

        <form action="{{ route('siswa.progress.index') }}"
              method="GET"
              class="flex flex-col gap-3 sm:flex-row sm:items-end">

            <div class="flex-1">
                <label for="bulan"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Pilih periode progress
                </label>

                <input type="month"
                       name="bulan"
                       id="bulan"
                       value="{{ $bulan }}"
                       max="{{ now()->format('Y-m') }}"
                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-100">
            </div>

            <div class="flex gap-2">

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    <i data-lucide="filter" class="h-4 w-4"></i>
                    Tampilkan
                </button>

                <a href="{{ route('siswa.progress.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    Reset
                </a>

            </div>
        </form>

        <p class="mt-3 text-xs text-gray-400">
            Periode:
            {{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}
        </p>

    </div>

    {{-- RINGKASAN PROGRESS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- PERSENTASE --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50">
                    <i data-lucide="target" class="h-5 w-5 text-emerald-600"></i>
                </div>

                <span class="text-xs font-semibold text-emerald-600">
                    Pencapaian
                </span>
            </div>

            <h3 class="mt-4 text-3xl font-bold text-gray-800">
                {{ $persentaseKeseluruhan }}%
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Progress keseluruhan
            </p>
        </div>

        {{-- TOTAL AKTIVITAS --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                <i data-lucide="activity" class="h-5 w-5 text-blue-600"></i>
            </div>

            <h3 class="mt-4 text-3xl font-bold text-gray-800">
                {{ $totalAktivitas }}
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Aktivitas berhasil dicatat
            </p>
        </div>

        {{-- HARI AKTIF --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50">
                <i data-lucide="calendar-check" class="h-5 w-5 text-amber-600"></i>
            </div>

            <h3 class="mt-4 text-3xl font-bold text-gray-800">
                {{ $jumlahHariAktif }}
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Hari aktif mencatat
            </p>
        </div>

        {{-- TARGET --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50">
                <i data-lucide="list-checks" class="h-5 w-5 text-purple-600"></i>
            </div>

            <h3 class="mt-4 text-3xl font-bold text-gray-800">
                {{ $totalTarget }}
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Target pencatatan
            </p>
        </div>

    </div>

    {{-- PROGRESS KESELURUHAN --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    Pencapaian Bulan Ini
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Perbandingan aktivitas yang tercatat dengan target periode.
                </p>
            </div>

            <div class="sm:text-right">
                <span class="text-3xl font-bold text-emerald-600">
                    {{ $persentaseKeseluruhan }}%
                </span>
            </div>

        </div>

        <div class="mt-5 h-4 overflow-hidden rounded-full bg-gray-100">
            <div class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                 style="width: {{ min($persentaseKeseluruhan, 100) }}%">
            </div>
        </div>

        <div class="mt-3 flex justify-between text-xs text-gray-400">
            <span>0%</span>
            <span>Target 100%</span>
        </div>

        @if($totalTarget > 0)
            <p class="mt-4 text-sm text-gray-500">
                Kamu telah mencatat
                <span class="font-bold text-gray-800">{{ $totalAktivitas }}</span>
                dari
                <span class="font-bold text-gray-800">{{ $totalTarget }}</span>
                target aktivitas pada periode ini.
            </p>
        @else
            <p class="mt-4 text-sm text-gray-500">
                Belum ada periode pencatatan yang dapat dihitung.
            </p>
        @endif

    </div>

    {{-- PROGRESS SETIAP KEBIASAAN --}}
    <div>

        <div class="mb-4">
            <h3 class="text-lg font-bold text-gray-800">
                Progress 7 Kebiasaan
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Lihat pencapaian dari setiap kebiasaan baikmu.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

            @forelse($progressKebiasaan as $item)

                @php
                    $habit = $item['habit'];

                    $style = $warna[$habit->slug] ?? [
                        'bg' => 'bg-emerald-50',
                        'text' => 'text-emerald-600',
                        'bar' => 'bg-emerald-500',
                    ];
                @endphp

                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:shadow-md">

                    <div class="flex items-start gap-4">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $style['bg'] }}">
                            <i data-lucide="{{ $habit->icon ?? 'heart' }}"
                               class="h-6 w-6 {{ $style['text'] }}"></i>
                        </div>

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">

                                <div>
                                    <h4 class="font-bold text-gray-800">
                                        {{ $habit->name }}
                                    </h4>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $item['jumlah_dicatat'] }} kali berhasil dicatat
                                    </p>
                                </div>

                                <span class="text-lg font-bold {{ $style['text'] }}">
                                    {{ $item['persentase'] }}%
                                </span>

                            </div>

                            <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full {{ $style['bar'] }} transition-all duration-500"
                                     style="width: {{ $item['persentase'] }}%">
                                </div>
                            </div>

                            <div class="mt-2 flex items-center justify-between text-xs text-gray-400">
                                <span>Progress kebiasaan</span>
                                <span>
                                    {{ $item['jumlah_dicatat'] }}/{{ $jumlahHari }} hari
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center">
                    <i data-lucide="chart-no-axes-combined"
                       class="mx-auto h-10 w-10 text-gray-300"></i>

                    <h4 class="mt-3 font-bold text-gray-700">
                        Belum Ada Data Progress
                    </h4>

                    <p class="mt-1 text-sm text-gray-500">
                        Data progress kebiasaan akan muncul setelah kamu mulai mencatat aktivitas.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

    {{-- AKTIVITAS HARIAN --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-800">
                Aktivitas Terakhir
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Ringkasan pencatatan aktivitas dalam tujuh tanggal terakhir yang memiliki laporan.
            </p>
        </div>

        @forelse($progressHarian as $item)

            @php
                $tanggal = \Carbon\Carbon::parse($item['tanggal']);
                $persentaseHarian = $jumlahKebiasaan > 0
                    ? round(($item['jumlah_dicatat'] / $jumlahKebiasaan) * 100)
                    : 0;
            @endphp

            <div class="mb-5 last:mb-0">

                <div class="mb-2 flex items-center justify-between gap-3">

                    <div>
                        <p class="text-sm font-semibold text-gray-700">
                            {{ $tanggal->translatedFormat('l, d F Y') }}
                        </p>

                        <p class="mt-0.5 text-xs text-gray-400">
                            {{ $item['jumlah_dicatat'] }} dari {{ $jumlahKebiasaan }} kebiasaan
                        </p>
                    </div>

                    <span class="text-sm font-bold text-emerald-600">
                        {{ $persentaseHarian }}%
                    </span>

                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full rounded-full bg-emerald-500"
                         style="width: {{ min($persentaseHarian, 100) }}%">
                    </div>
                </div>

            </div>

        @empty

            <div class="py-8 text-center">
                <i data-lucide="calendar-days"
                   class="mx-auto h-9 w-9 text-gray-300"></i>

                <p class="mt-3 text-sm font-semibold text-gray-600">
                    Belum ada aktivitas harian.
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Mulai catat kebiasaan baikmu untuk melihat perkembangannya.
                </p>
            </div>

        @endforelse

        <div class="mt-6 border-t border-gray-100 pt-5">
            <a href="{{ route('siswa.riwayat.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 transition hover:text-emerald-700">

                Lihat seluruh riwayat aktivitas

                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

    </div>

</div>

@endsection
