
@extends('siswa.layouts.app')

@section('title', 'Lencana Saya')
@section('header-title', 'Lencana Saya')

@section('content')

@php
    $warnaLencana = [
        'amber' => [
            'bg' => 'bg-amber-50',
            'text' => 'text-amber-600',
            'bar' => 'bg-amber-500',
            'border' => 'border-amber-100',
        ],
        'rose' => [
            'bg' => 'bg-rose-50',
            'text' => 'text-rose-600',
            'bar' => 'bg-rose-500',
            'border' => 'border-rose-100',
        ],
        'blue' => [
            'bg' => 'bg-blue-50',
            'text' => 'text-blue-600',
            'bar' => 'bg-blue-500',
            'border' => 'border-blue-100',
        ],
        'indigo' => [
            'bg' => 'bg-indigo-50',
            'text' => 'text-indigo-600',
            'bar' => 'bg-indigo-500',
            'border' => 'border-indigo-100',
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
                Lencana Saya
            </span>
        </div>

        <h2 class="mt-2 text-2xl font-bold text-gray-800">
            Lencana Pencapaian Saya
        </h2>

        <p class="mt-1 text-sm leading-relaxed text-gray-500">
            Setiap kebiasaan baik yang kamu lakukan adalah sebuah pencapaian.
            Terus semangat dan kumpulkan semua lencanamu!
        </p>
    </div>

    {{-- HERO PENCAPAIAN --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-700 p-6 text-white shadow-sm sm:p-8">

        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-16 right-24 h-40 w-40 rounded-full bg-white/5"></div>

        <div class="relative z-10 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="flex items-center gap-2 text-emerald-100">
                    <i data-lucide="trophy" class="h-5 w-5"></i>
                    <span class="text-sm font-semibold">
                        Perjalanan Pencapaianmu
                    </span>
                </div>

                <h3 class="mt-3 text-3xl font-extrabold">
                    {{ $lencanaTerbuka }} dari {{ $totalLencana }}
                </h3>

                <p class="mt-1 text-sm text-emerald-100">
                    Lencana berhasil kamu kumpulkan.
                </p>

                <div class="mt-5 max-w-sm">
                    <div class="h-2.5 overflow-hidden rounded-full bg-white/20">
                        <div class="h-full rounded-full bg-white transition-all duration-500"
                             style="width: {{ $totalLencana > 0 ? ($lencanaTerbuka / $totalLencana) * 100 : 0 }}%">
                        </div>
                    </div>

                    <p class="mt-2 text-xs text-emerald-100">
                        {{ $totalLencana > 0 ? round(($lencanaTerbuka / $totalLencana) * 100) : 0 }}%
                        koleksi lencana telah terbuka
                    </p>
                </div>
            </div>

            <div class="flex h-28 w-28 shrink-0 items-center justify-center self-center rounded-full border border-white/20 bg-white/10 sm:self-auto">
                <i data-lucide="award" class="h-16 w-16 text-amber-200"></i>
            </div>

        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50">
                <i data-lucide="award" class="h-5 w-5 text-emerald-600"></i>
            </div>

            <h4 class="mt-4 text-2xl font-bold text-gray-800">
                {{ $lencanaTerbuka }}
            </h4>

            <p class="mt-1 text-sm text-gray-500">
                Lencana diperoleh
            </p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50">
                <i data-lucide="lock" class="h-5 w-5 text-amber-600"></i>
            </div>

            <h4 class="mt-4 text-2xl font-bold text-gray-800">
                {{ $lencanaTerkunci }}
            </h4>

            <p class="mt-1 text-sm text-gray-500">
                Lencana belum terbuka
            </p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                <i data-lucide="medal" class="h-5 w-5 text-blue-600"></i>
            </div>

            <h4 class="mt-4 text-2xl font-bold text-gray-800">
                {{ $totalLencana }}
            </h4>

            <p class="mt-1 text-sm text-gray-500">
                Total koleksi lencana
            </p>
        </div>

    </div>

    {{-- DAFTAR LENCANA --}}
    <div>

        <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    Koleksi Lencana
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Selesaikan tantangan untuk membuka lencana berikutnya.
                </p>
            </div>

            <span class="text-xs font-medium text-gray-400">
                {{ $totalLencana }} lencana tersedia
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-2">

            @foreach($lencana as $item)

                @php
                    $style = $warnaLencana[$item['warna']] ?? $warnaLencana['amber'];
                @endphp

                <div class="relative overflow-hidden rounded-2xl border bg-white p-5 shadow-sm transition hover:shadow-md
                    {{ $item['terbuka'] ? $style['border'] : 'border-gray-100' }}">

                    <div class="flex items-start gap-4">

                        {{-- IKON LENCANA --}}
                        <div class="relative flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl
                            {{ $item['terbuka'] ? $style['bg'] : 'bg-gray-100' }}">

                            <i data-lucide="{{ $item['ikon'] }}"
                               class="h-8 w-8 {{ $item['terbuka'] ? $style['text'] : 'text-gray-400' }}">
                            </i>

                            @if($item['terbuka'])
                                <span class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-emerald-500 text-white">
                                    <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                </span>
                            @else
                                <span class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-gray-400 text-white">
                                    <i data-lucide="lock" class="h-3 w-3"></i>
                                </span>
                            @endif

                        </div>

                        {{-- INFORMASI LENCANA --}}
                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center justify-between gap-2">

                                <h4 class="font-bold text-gray-800">
                                    {{ $item['nama'] }}
                                </h4>

                                @if($item['terbuka'])
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-600">
                                        Terbuka
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-gray-500">
                                        Terkunci
                                    </span>
                                @endif

                            </div>

                            <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                {{ $item['deskripsi'] }}
                            </p>

                        </div>

                    </div>

                    {{-- SYARAT --}}
                    <div class="mt-5 rounded-xl bg-gray-50 p-3">

                        <p class="text-xs font-semibold text-gray-500">
                            Syarat pencapaian
                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-gray-600">
                            {{ $item['syarat'] }}
                        </p>

                    </div>

                    {{-- PROGRESS --}}
                    <div class="mt-4">

                        <div class="mb-2 flex items-center justify-between text-xs">

                            <span class="font-medium text-gray-500">
                                Progress
                            </span>

                            <span class="font-bold {{ $item['terbuka'] ? $style['text'] : 'text-gray-600' }}">
                                {{ min($item['jumlah'], $item['target']) }}/{{ $item['target'] }}
                            </span>

                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full transition-all duration-500
                                {{ $item['terbuka'] ? $style['bar'] : 'bg-gray-400' }}"
                                 style="width: {{ $item['progress'] }}%">
                            </div>
                        </div>

                        <p class="mt-2 text-right text-[11px] text-gray-400">
                            {{ $item['progress'] }}% tercapai
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

    {{-- MOTIVASI --}}
    <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5 sm:p-6">

        <div class="flex items-start gap-3">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white">
                <i data-lucide="sparkles" class="h-5 w-5 text-emerald-600"></i>
            </div>

            <div>
                <h4 class="font-bold text-emerald-800">
                    Terus Bangun Kebiasaan Baik!
                </h4>

                <p class="mt-1 text-sm leading-relaxed text-emerald-700">
                    Lencana bukan sekadar penghargaan, tetapi bukti bahwa
                    kamu terus berusaha menjadi anak Indonesia yang hebat.
                    Pertahankan konsistensimu setiap hari!
                </p>

                <a href="{{ route('siswa.aktivitas.index') }}"
                   class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-emerald-700 hover:text-emerald-900">

                    Catat kebiasaan hari ini
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>

                </a>
            </div>

        </div>

    </div>

</div>

@endsection
