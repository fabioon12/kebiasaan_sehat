
@extends('siswa.layouts.app')

@section('title', 'Umpan Balik Guru')
@section('header-title', 'Umpan Balik Guru')

@section('content')

@php
    $statusEvaluasi = [
        'BAIK' => [
            'label' => 'Baik',
            'icon' => 'check-circle',
            'bg' => 'bg-emerald-50',
            'text' => 'text-emerald-700',
            'border' => 'border-emerald-100',
        ],
        'CUKUP' => [
            'label' => 'Cukup',
            'icon' => 'minus-circle',
            'bg' => 'bg-amber-50',
            'text' => 'text-amber-700',
            'border' => 'border-amber-100',
        ],
        'PERLU_PENDAMPINGAN' => [
            'label' => 'Perlu Pendampingan',
            'icon' => 'heart-handshake',
            'bg' => 'bg-rose-50',
            'text' => 'text-rose-700',
            'border' => 'border-rose-100',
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
                Umpan Balik Guru
            </span>
        </div>

        <h2 class="mt-2 text-2xl font-bold text-gray-800">
            Umpan Balik Guru
        </h2>

        <p class="mt-1 text-sm leading-relaxed text-gray-500">
            Lihat penilaian, pesan, dan arahan dari guru pembimbing
            untuk membantu kamu membangun kebiasaan baik.
        </p>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                <i data-lucide="messages-square"
                   class="h-5 w-5 text-blue-600"></i>
            </div>

            <h3 class="mt-4 text-2xl font-bold text-gray-800">
                {{ $totalUmpanBalik }}
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Total umpan balik
            </p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50">
                <i data-lucide="check-circle"
                   class="h-5 w-5 text-emerald-600"></i>
            </div>

            <h3 class="mt-4 text-2xl font-bold text-gray-800">
                {{ $totalBaik }}
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Penilaian baik
            </p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50">
                <i data-lucide="minus-circle"
                   class="h-5 w-5 text-amber-600"></i>
            </div>

            <h3 class="mt-4 text-2xl font-bold text-gray-800">
                {{ $totalCukup }}
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Penilaian cukup
            </p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50">
                <i data-lucide="heart-handshake"
                   class="h-5 w-5 text-rose-600"></i>
            </div>

            <h3 class="mt-4 text-2xl font-bold text-gray-800">
                {{ $totalPendampingan }}
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Perlu pendampingan
            </p>
        </div>

    </div>

    {{-- FILTER BULAN --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

        <form action="{{ route('siswa.umpan-balik.index') }}"
              method="GET"
              class="flex flex-col gap-3 sm:flex-row sm:items-end">

            <div class="flex-1">
                <label for="bulan"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Filter berdasarkan bulan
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
                    Terapkan
                </button>

                <a href="{{ route('siswa.umpan-balik.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    Reset
                </a>

            </div>

        </form>
    </div>

    {{-- DAFTAR UMPAN BALIK --}}
    <div class="space-y-4">

        <div>
            <h3 class="text-lg font-bold text-gray-800">
                Pesan dari Guru Pembimbing
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Berikut adalah penilaian dan catatan guru atas aktivitasmu.
            </p>
        </div>

        @forelse($umpanBalik as $laporan)

            @php
                $review = $laporan->review;

                $evaluasi = $statusEvaluasi[$review->evaluation] ?? [
                    'label' => 'Belum ada evaluasi',
                    'icon' => 'info',
                    'bg' => 'bg-gray-100',
                    'text' => 'text-gray-600',
                    'border' => 'border-gray-200',
                ];

                $tanggal = \Carbon\Carbon::parse($laporan->report_date);
                $guru = $review->teacher;
            @endphp

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                {{-- HEADER KARTU --}}
                <div class="flex flex-col gap-4 border-b border-gray-100 bg-gray-50/70 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-3">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50">
                            <i data-lucide="calendar-check"
                               class="h-6 w-6 text-blue-600"></i>
                        </div>

                        <div>
                            <h4 class="font-bold text-gray-800">
                                Aktivitas {{ $tanggal->translatedFormat('d F Y') }}
                            </h4>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $tanggal->translatedFormat('l') }}
                            </p>
                        </div>

                    </div>

                    <span class="inline-flex w-fit items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-bold {{ $evaluasi['bg'] }} {{ $evaluasi['text'] }} {{ $evaluasi['border'] }}">
                        <i data-lucide="{{ $evaluasi['icon'] }}"
                           class="h-4 w-4"></i>
                        {{ $evaluasi['label'] }}
                    </span>

                </div>

                {{-- ISI KARTU --}}
                <div class="space-y-5 p-5">

                    {{-- GURU --}}
                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-emerald-100">

                            @if($guru?->image)
                                <img src="{{ asset('storage/' . $guru->image) }}"
                                     alt="{{ $guru->name }}"
                                     class="h-full w-full object-cover">
                            @else
                                <span class="text-sm font-bold text-emerald-700">
                                    {{ strtoupper(substr($guru?->name ?? 'G', 0, 1)) }}
                                </span>
                            @endif

                        </div>

                        <div>
                            <p class="text-sm font-bold text-gray-800">
                                {{ $guru?->name ?? 'Guru Pembimbing' }}
                            </p>

                            <p class="mt-0.5 text-xs text-gray-500">
                                Guru Pembimbing
                            </p>
                        </div>

                        @if($review->reviewed_at)
                            <div class="ml-auto text-right">
                                <p class="text-[11px] text-gray-400">
                                    Diperiksa pada
                                </p>

                                <p class="mt-1 text-xs font-semibold text-gray-600">
                                    {{ $review->reviewed_at->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }}
                                </p>
                            </div>
                        @endif

                    </div>

                    {{-- PESAN GURU --}}
                    <div class="rounded-xl border border-blue-100 bg-blue-50/70 p-4">

                        <div class="flex items-center gap-2">
                            <i data-lucide="message-circle"
                               class="h-4 w-4 text-blue-600"></i>

                            <h5 class="text-sm font-bold text-blue-800">
                                Pesan dan Umpan Balik
                            </h5>
                        </div>

                        <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-blue-900">
                            {{ $review->feedback ?: 'Guru belum memberikan pesan atau catatan khusus.' }}
                        </p>

                    </div>

                    {{-- RINGKASAN --}}
                    <div class="flex flex-col gap-3 rounded-xl bg-gray-50 p-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <p class="text-xs font-semibold text-gray-500">
                                Hasil evaluasi
                            </p>

                            <p class="mt-1 text-sm font-bold {{ $evaluasi['text'] }}">
                                {{ $evaluasi['label'] }}
                            </p>
                        </div>

                        <a href="{{ route('siswa.riwayat.index', ['bulan' => $tanggal->format('Y-m')]) }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 transition hover:text-emerald-700">

                            Lihat riwayat aktivitas
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100">
                    <i data-lucide="message-square"
                       class="h-8 w-8 text-gray-400"></i>
                </div>

                <h4 class="mt-4 font-bold text-gray-700">
                    Belum Ada Umpan Balik
                </h4>

                <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-gray-500">
                    @if($bulan)
                        Belum ada umpan balik guru pada bulan yang dipilih.
                    @else
                        Umpan balik dari guru pembimbing akan muncul di halaman ini setelah aktivitasmu diperiksa.
                    @endif
                </p>

                <a href="{{ route('siswa.riwayat.index') }}"
                   class="mt-5 inline-flex items-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">

                    <i data-lucide="history" class="h-4 w-4"></i>
                    Lihat riwayat aktivitas

                </a>

            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    @if($umpanBalik->hasPages())
        <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
            {{ $umpanBalik->links() }}
        </div>
    @endif

</div>

@endsection
