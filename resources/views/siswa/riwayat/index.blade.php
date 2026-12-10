
@extends('siswa.layouts.app')

@section('title', 'Riwayat Aktivitas')
@section('header-title', 'Riwayat Aktivitas Saya')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-400">
            <a href="{{ route('siswa.dashboard') }}"
               class="hover:text-emerald-600">
                Dashboard
            </a>

            <i data-lucide="chevron-right" class="h-4 w-4"></i>

            <span class="font-medium text-emerald-600">
                Riwayat Aktivitas
            </span>
        </div>

        <h2 class="mt-2 text-2xl font-bold text-gray-800">
            Riwayat Aktivitas Saya
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Lihat kembali kebiasaan baik yang telah kamu catat setiap hari.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
                    <i data-lucide="calendar-check"
                       class="h-6 w-6 text-emerald-600"></i>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Hari dengan aktivitas
                    </p>

                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $totalHari }}
                    </h3>
                </div>

            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                    <i data-lucide="activity"
                       class="h-6 w-6 text-blue-600"></i>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Total aktivitas tercatat
                    </p>

                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $totalAktivitas }}
                    </h3>
                </div>

            </div>
        </div>

    </div>

    {{-- FILTER BULAN --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

        <form action="{{ route('siswa.riwayat.index') }}"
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
                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-100">

            </div>

            <div class="flex gap-2">

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">

                    <i data-lucide="filter" class="h-4 w-4"></i>
                    Terapkan
                </button>

                <a href="{{ route('siswa.riwayat.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">

                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    Reset
                </a>

            </div>

        </form>

    </div>

    {{-- DAFTAR RIWAYAT --}}
    <div class="space-y-5">

        <div>
            <h3 class="text-lg font-bold text-gray-800">
                Catatan Aktivitas
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Daftar kebiasaan yang telah kamu catat.
            </p>
        </div>

        @forelse($riwayat as $laporan)

            @php
                $tanggal = \Carbon\Carbon::parse($laporan->report_date);

                $jumlahDicatat = $laporan->entries
                    ->whereNotNull('recorded_at')
                    ->count();

                $jumlahKebiasaan = 7;

                $persentase = $jumlahKebiasaan > 0
                    ? round(($jumlahDicatat / $jumlahKebiasaan) * 100)
                    : 0;
            @endphp

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                {{-- TANGGAL LAPORAN --}}
                <div class="flex flex-col gap-4 border-b border-gray-100 bg-gray-50/70 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-3">

                        <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">

                            <span class="text-lg font-bold leading-none">
                                {{ $tanggal->format('d') }}
                            </span>

                            <span class="mt-1 text-[10px] font-semibold uppercase">
                                {{ $tanggal->translatedFormat('M') }}
                            </span>

                        </div>

                        <div>
                            <h4 class="font-bold text-gray-800">
                                {{ $tanggal->translatedFormat('l, d F Y') }}
                            </h4>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $jumlahDicatat }} kebiasaan berhasil dicatat
                            </p>
                        </div>

                    </div>

                    <div class="sm:text-right">

                        @if($laporan->status === 'REVIEWED')
                            <span class="inline-flex items-center gap-1 rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                <i data-lucide="badge-check" class="h-3.5 w-3.5"></i>
                                Sudah diperiksa guru
                            </span>
                        @elseif($laporan->status === 'SUBMITTED')
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                                Menunggu pemeriksaan
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                <i data-lucide="file-edit" class="h-3.5 w-3.5"></i>
                                Masih berupa draft
                            </span>
                        @endif

                    </div>

                </div>

                {{-- PROGRES HARIAN --}}
                <div class="border-b border-gray-100 px-5 py-4">

                    <div class="flex items-center justify-between text-xs">

                        <span class="font-semibold text-gray-600">
                            Progres kebiasaan
                        </span>

                        <span class="font-bold text-emerald-600">
                            {{ $jumlahDicatat }}/{{ $jumlahKebiasaan }}
                        </span>

                    </div>

                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-emerald-500"
                             style="width: {{ min($persentase, 100) }}%">
                        </div>
                    </div>

                </div>

                {{-- DETAIL AKTIVITAS --}}
                <div class="divide-y divide-gray-100">

                    @foreach($laporan->entries->sortBy(function ($entry) {
                        return $entry->habit->sort_order ?? 999;
                    }) as $entry)

                        @php
                            $habit = $entry->habit;

                            $isRecorded = $entry->recorded_at !== null;
                        @endphp

                        <div class="p-5">

                            <div class="flex items-start gap-3">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50">

                                    <i data-lucide="{{ $habit->icon ?? 'heart' }}"
                                       class="h-5 w-5 text-emerald-600"></i>

                                </div>

                                <div class="min-w-0 flex-1">

                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                                        <div>
                                            <h5 class="text-sm font-bold text-gray-800">
                                                {{ $habit->name ?? 'Kebiasaan tidak tersedia' }}
                                            </h5>

                                            @if($isRecorded)
                                                <p class="mt-1 text-xs text-gray-500">
                                                    Dicatat pukul
                                                    <span class="font-semibold text-gray-700">
                                                        {{ $entry->recorded_at->timezone(config('app.timezone'))->format('H:i') }}
                                                        WIB
                                                    </span>
                                                </p>
                                            @endif
                                        </div>

                                        @if($isRecorded && $entry->is_completed)
                                            <span class="inline-flex w-fit items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                                                Berhasil dicatat
                                            </span>
                                        @else
                                            <span class="inline-flex w-fit items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                                                Belum tercatat
                                            </span>
                                        @endif

                                    </div>

                                    {{-- CATATAN --}}
                                    @if($entry->notes)
                                        <div class="mt-3 rounded-lg bg-gray-50 p-3">

                                            <p class="text-xs font-semibold text-gray-500">
                                                Catatan kegiatan
                                            </p>

                                            <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-gray-600">
                                                {{ $entry->notes }}
                                            </p>

                                        </div>
                                    @endif

                                    {{-- FOTO BUKTI --}}
                                    @if($entry->evidence)
                                        <div class="mt-3">

                                            <a href="{{ asset('storage/' . $entry->evidence) }}"
                                               target="_blank"
                                               class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-600 hover:text-emerald-700">

                                                <i data-lucide="image" class="h-4 w-4"></i>
                                                Lihat foto bukti aktivitas

                                                <i data-lucide="external-link" class="h-3 w-3"></i>
                                            </a>

                                        </div>
                                    @endif

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- CATATAN GURU --}}
                @if($laporan->review)
                    <div class="border-t border-blue-100 bg-blue-50 p-5">

                        <div class="flex items-start gap-3">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100">
                                <i data-lucide="message-circle"
                                   class="h-5 w-5 text-blue-600"></i>
                            </div>

                            <div class="flex-1">

                                <h5 class="text-sm font-bold text-blue-800">
                                    Umpan Balik Guru
                                </h5>

                                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-blue-700">
                                    {{ $laporan->review->feedback ?: 'Guru belum memberikan catatan.' }}
                                </p>

                                @if($laporan->review->evaluation)
                                    <span class="mt-3 inline-block rounded-full bg-white px-3 py-1 text-xs font-semibold text-blue-700">
                                        Penilaian:
                                        {{ str_replace('_', ' ', $laporan->review->evaluation) }}
                                    </span>
                                @endif

                            </div>

                        </div>

                    </div>
                @endif

            </div>

        @empty

            <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100">
                    <i data-lucide="calendar-search"
                       class="h-8 w-8 text-gray-400"></i>
                </div>

                <h4 class="mt-4 font-bold text-gray-700">
                    Belum Ada Riwayat Aktivitas
                </h4>

                <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-gray-500">
                    Kamu belum memiliki aktivitas yang tercatat
                    @if($bulan)
                        pada bulan yang dipilih.
                    @else
                        . Mulailah mencatat tujuh kebiasaan baikmu setiap hari!
                    @endif
                </p>

                <a href="{{ route('siswa.aktivitas.index') }}"
                   class="mt-5 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">

                    <i data-lucide="plus-circle" class="h-4 w-4"></i>
                    Catat Aktivitas
                </a>

            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    @if($riwayat->hasPages())
        <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
            {{ $riwayat->links() }}
        </div>
    @endif

</div>

@endsection
