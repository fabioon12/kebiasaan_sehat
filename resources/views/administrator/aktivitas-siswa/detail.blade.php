
@extends('administrator.layouts.app')

@section('title', 'Detail Aktivitas Siswa')
@section('header-title', 'Detail Aktivitas Siswa')

@section('content')
@php
    $siswa = $laporan->student;

    $entries = $laporan->entries->sortBy(function ($entry) {
        return $entry->habit->sort_order ?? 999;
    });

    $jumlahSelesai = $entries->where('is_completed', true)->count();
    $persentase = round(($jumlahSelesai / 7) * 100);

    $statusLabel = match($laporan->status) {
        'DRAFT' => 'Draft',
        'SUBMITTED' => 'Terkirim',
        'REVIEWED' => 'Telah Dinilai',
        default => $laporan->status,
    };

    $statusClass = match($laporan->status) {
        'DRAFT' => 'bg-gray-100 text-gray-600',
        'SUBMITTED' => 'bg-blue-50 text-blue-700',
        'REVIEWED' => 'bg-emerald-50 text-emerald-700',
        default => 'bg-gray-100 text-gray-600',
    };

    $inisial = collect(explode(' ', trim($siswa->name ?? 'Siswa')))
        ->filter()
        ->take(2)
        ->map(fn($kata) => mb_substr($kata, 0, 1))
        ->implode('');

    $warnaEvaluasi = match($laporan->review?->evaluation) {
        'BAIK' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'CUKUP' => 'bg-blue-50 text-blue-700 border-blue-200',
        'PERLU_PENDAMPINGAN' => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-gray-50 text-gray-600 border-gray-200',
    };

    $labelEvaluasi = match($laporan->review?->evaluation) {
        'BAIK' => 'Baik',
        'CUKUP' => 'Cukup',
        'PERLU_PENDAMPINGAN' => 'Perlu Pendampingan',
        default => '-',
    };
@endphp

<div class="space-y-6">

    {{-- BREADCRUMB DAN TOMBOL KEMBALI --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-gray-400">
                <a href="{{ route('administrator.aktivitas-siswa.index') }}"
                   class="transition hover:text-emerald-600">
                    Aktivitas Siswa
                </a>
                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                <span class="font-medium text-emerald-600">Detail Aktivitas</span>
            </div>

            <h2 class="text-2xl font-bold text-gray-800">
                Detail Aktivitas Siswa
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap laporan kebiasaan harian siswa.
            </p>
        </div>

        <a href="{{ route('administrator.aktivitas-siswa.index', request()->query()) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 shadow-sm transition hover:bg-gray-50">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Kembali
        </a>
    </div>

    {{-- IDENTITAS SISWA --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="h-2 bg-emerald-500"></div>

        <div class="flex flex-col gap-5 p-6 md:flex-row md:items-center md:justify-between">

            <div class="flex items-center gap-4">
                @if($siswa->image)
                    <img src="{{ asset('storage/' . $siswa->image) }}"
                         alt="{{ $siswa->name }}"
                         class="h-20 w-20 rounded-2xl object-cover shadow-sm">
                @else
                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-emerald-100 text-2xl font-bold text-emerald-700">
                        {{ strtoupper($inisial) }}
                    </div>
                @endif

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">
                        Identitas Siswa
                    </p>
                    <h3 class="mt-1 text-xl font-bold text-gray-800">
                        {{ $siswa->name }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $siswa->email }}
                    </p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <span class="rounded-lg bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                            NISN: {{ $siswa->nisn ?? '-' }}
                        </span>
                        <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                            Kelas {{ $siswa->kelas ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 md:min-w-[220px]">
                <p class="text-xs font-medium text-gray-500">
                    Tanggal Laporan
                </p>
                <p class="mt-1 text-lg font-bold text-gray-800">
                    {{ $laporan->report_date->translatedFormat('d F Y') }}
                </p>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $laporan->report_date->translatedFormat('l') }}
                </p>
            </div>

        </div>
    </div>

    {{-- RINGKASAN LAPORAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Kebiasaan Selesai</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $jumlahSelesai }}<span class="text-lg text-gray-400">/7</span>
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
                    <i data-lucide="check-circle-2" class="h-6 w-6 text-emerald-600"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Progres Harian</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $persentase }}%
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                    <i data-lucide="chart-no-axes-combined" class="h-6 w-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Status Laporan</p>
                    <span class="mt-3 inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50">
                    <i data-lucide="clipboard-check" class="h-6 w-6 text-amber-600"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- PROGRES KESELURUHAN --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <h3 class="font-semibold text-gray-800">
                    Progres 7 Kebiasaan
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Capaian kebiasaan siswa pada hari tersebut.
                </p>
            </div>
            <span class="text-lg font-bold text-emerald-600">
                {{ $persentase }}%
            </span>
        </div>

        <div class="h-3 overflow-hidden rounded-full bg-gray-100">
            <div class="h-full rounded-full bg-emerald-500 transition-all"
                 style="width: {{ min($persentase, 100) }}%">
            </div>
        </div>

        <div class="mt-3 flex justify-between text-xs text-gray-400">
            <span>{{ $jumlahSelesai }} kebiasaan selesai</span>
            <span>{{ max(0, 7 - $jumlahSelesai) }} belum tercatat</span>
        </div>
    </div>

    {{-- DETAIL TUJUH KEBIASAAN --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h3 class="font-semibold text-gray-800">
                Rincian Aktivitas 7 Kebiasaan
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                Detail aktivitas yang dicatat oleh siswa.
            </p>
        </div>

        <div class="divide-y divide-gray-100">

            @forelse($entries as $entry)
                @php
                    $selesai = (bool) $entry->is_completed;
                @endphp

                <div class="p-5 transition hover:bg-gray-50/70">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">

                        {{-- IKON DAN NAMA KEBIASAAN --}}
                        <div class="flex min-w-0 flex-1 items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                                {{ $selesai ? 'bg-emerald-50 text-emerald-600' : 'bg-gray-100 text-gray-400' }}">
                                <i data-lucide="{{ $entry->habit->icon ?? 'activity' }}"
                                   class="h-5 w-5"></i>
                            </div>

                            <div class="min-w-0">
                                <h4 class="font-semibold text-gray-800">
                                    {{ $entry->habit->name ?? 'Kebiasaan tidak ditemukan' }}
                                </h4>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $entry->habit->description ?? 'Tidak ada deskripsi.' }}
                                </p>

                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    @if($selesai)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                            <i data-lucide="check-circle-2" class="h-3.5 w-3.5"></i>
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-500">
                                            <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                                            Belum selesai
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- WAKTU PENCATATAN --}}
                        <div class="sm:min-w-[150px]">
                            <p class="text-xs font-medium text-gray-400">
                                Waktu Pencatatan
                            </p>
                            <p class="mt-1 flex items-center gap-2 text-sm font-semibold text-gray-700">
                                <i data-lucide="clock-3" class="h-4 w-4 text-emerald-500"></i>
                                {{ $entry->recorded_at
                                    ? $entry->recorded_at->format('H:i') . ' WIB'
                                    : ($entry->activity_time ? \Illuminate\Support\Str::of($entry->activity_time)->substr(0, 5) . ' WIB' : '-') }}
                            </p>
                        </div>

                    </div>

                    {{-- CATATAN SISWA --}}
                    @if($entry->notes)
                        <div class="ml-0 mt-4 rounded-xl bg-gray-50 p-4 sm:ml-14">
                            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Catatan Siswa
                            </p>
                            <p class="whitespace-pre-line text-sm leading-relaxed text-gray-600">
                                {{ $entry->notes }}
                            </p>
                        </div>
                    @endif

                    {{-- BUKTI FOTO --}}
                    @if($entry->evidence)
                        <div class="ml-0 mt-4 sm:ml-14">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Bukti Aktivitas
                            </p>

                            <a href="{{ asset('storage/' . $entry->evidence) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="group inline-block overflow-hidden rounded-xl border border-gray-200">
                                <img src="{{ asset('storage/' . $entry->evidence) }}"
                                     alt="Bukti aktivitas siswa"
                                     class="h-40 w-48 object-cover transition duration-300 group-hover:scale-105">
                            </a>

                            <p class="mt-1 text-xs text-gray-400">
                                Klik gambar untuk melihat ukuran penuh.
                            </p>
                        </div>
                    @endif

                </div>

            @empty
                <div class="px-5 py-12 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100">
                        <i data-lucide="clipboard-list" class="h-7 w-7 text-gray-400"></i>
                    </div>
                    <p class="mt-3 font-semibold text-gray-700">
                        Belum Ada Rincian Aktivitas
                    </p>
                    <p class="mt-1 text-sm text-gray-400">
                        Siswa belum mencatat aktivitas pada laporan ini.
                    </p>
                </div>
            @endforelse

        </div>
    </div>

    {{-- CATATAN UMUM SISWA --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center gap-2">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50">
                <i data-lucide="notebook-pen" class="h-5 w-5 text-blue-600"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800">Catatan Umum Siswa</h3>
                <p class="text-xs text-gray-400">Catatan tambahan untuk laporan harian.</p>
            </div>
        </div>

        @if($laporan->general_notes)
            <div class="rounded-xl bg-gray-50 p-4">
                <p class="whitespace-pre-line text-sm leading-relaxed text-gray-600">
                    {{ $laporan->general_notes }}
                </p>
            </div>
        @else
            <p class="rounded-xl bg-gray-50 p-4 text-sm italic text-gray-400">
                Siswa tidak memberikan catatan tambahan.
            </p>
        @endif
    </div>

    {{-- PENILAIAN DAN UMPAN BALIK GURU --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50">
                    <i data-lucide="message-square-text" class="h-5 w-5 text-amber-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">
                        Penilaian Guru Pembimbing
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Hasil evaluasi dan umpan balik terhadap aktivitas siswa.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-5">

            @if($laporan->review)

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-3">
                        @if($laporan->review->teacher?->image)
                            <img src="{{ asset('storage/' . $laporan->review->teacher->image) }}"
                                 alt="{{ $laporan->review->teacher->name }}"
                                 class="h-12 w-12 rounded-xl object-cover">
                        @else
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-600">
                                {{ strtoupper(mb_substr($laporan->review->teacher->name ?? 'G', 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <p class="font-semibold text-gray-800">
                                {{ $laporan->review->teacher->name ?? 'Guru Pembimbing' }}
                            </p>
                            <p class="mt-1 text-xs text-gray-400">
                                {{ $laporan->review->reviewed_at
                                    ? $laporan->review->reviewed_at->translatedFormat('d F Y, H:i') . ' WIB'
                                    : 'Waktu penilaian tidak tersedia' }}
                            </p>
                        </div>
                    </div>

                    <span class="inline-flex w-fit rounded-full border px-4 py-2 text-xs font-bold {{ $warnaEvaluasi }}">
                        {{ $labelEvaluasi }}
                    </span>

                </div>

                <div class="mt-5 rounded-xl bg-gray-50 p-4">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                        Umpan Balik Guru
                    </p>
                    <p class="whitespace-pre-line text-sm leading-relaxed text-gray-600">
                        {{ $laporan->review->feedback ?: 'Guru belum memberikan catatan umpan balik.' }}
                    </p>
                </div>

            @else

                <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-5 py-8 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-white">
                        <i data-lucide="message-circle" class="h-6 w-6 text-gray-400"></i>
                    </div>
                    <p class="mt-3 font-semibold text-gray-700">
                        Belum Ada Penilaian
                    </p>
                    <p class="mt-1 text-sm text-gray-400">
                        Guru pembimbing belum memberikan penilaian untuk laporan ini.
                    </p>
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
