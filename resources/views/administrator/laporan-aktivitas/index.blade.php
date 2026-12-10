
@extends('administrator.layouts.app')

@section('title', 'Laporan Aktivitas')
@section('header-title', 'Laporan Aktivitas')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Laporan Aktivitas Siswa
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Rekapitulasi pencatatan 7 Kebiasaan Anak Indonesia Hebat.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3">
            <i data-lucide="calendar-days" class="h-5 w-5 text-emerald-600"></i>
            <span class="text-sm font-medium text-emerald-700">
                {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            <i data-lucide="check-circle-2" class="h-5 w-5 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <i data-lucide="alert-circle" class="h-5 w-5 shrink-0"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- TOTAL LAPORAN --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Laporan</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $totalLaporan ?? 0 }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">
                        Seluruh laporan siswa
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                    <i data-lucide="clipboard-list" class="h-6 w-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        {{-- SUDAH DINILAI --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Sudah Dinilai</p>
                    <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                        {{ $sudahDinilai ?? 0 }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">
                        Laporan telah direview
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
                    <i data-lucide="clipboard-check" class="h-6 w-6 text-emerald-600"></i>
                </div>
            </div>
        </div>

        {{-- MENUNGGU PENILAIAN --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Menunggu Penilaian</p>
                    <h3 class="mt-2 text-3xl font-bold text-amber-600">
                        {{ $menungguPenilaian ?? 0 }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">
                        Menunggu review guru
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50">
                    <i data-lucide="clock-3" class="h-6 w-6 text-amber-600"></i>
                </div>
            </div>
        </div>

        {{-- DRAFT --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Belum Dikirim</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-500">
                        {{ $draft ?? 0 }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">
                        Masih berupa draft
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100">
                    <i data-lucide="file-edit" class="h-6 w-6 text-gray-500"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI --}}
    <div class="flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-5">
        <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600"></i>
        <div>
            <h3 class="font-semibold text-blue-800">
                Informasi Laporan Aktivitas
            </h3>
            <p class="mt-1 text-sm leading-relaxed text-blue-700">
                Halaman ini menyajikan rekapitulasi aktivitas seluruh siswa.
                Administrator dapat memantau jumlah kebiasaan yang dicatat,
                status pengiriman laporan, serta hasil penilaian guru.
            </p>
        </div>
    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

        <div class="mb-5 flex items-center gap-2">
            <i data-lucide="filter" class="h-5 w-5 text-emerald-600"></i>
            <h3 class="font-bold text-gray-800">
                Filter Laporan
            </h3>
        </div>

        <form action="{{ route('administrator.laporan-aktivitas.index') }}"
              method="GET"
              class="space-y-4">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

                {{-- PENCARIAN --}}
                <div class="xl:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Cari Siswa
                    </label>
                    <div class="relative">
                        <i data-lucide="search"
                           class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Nama siswa atau NISN..."
                            class="w-full rounded-xl border border-gray-200 py-3 pl-10 pr-4 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                        >
                    </div>
                </div>

                {{-- TANGGAL MULAI --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Dari Tanggal
                    </label>
                    <input
                        type="date"
                        name="dari"
                        value="{{ request('dari') }}"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                </div>

                {{-- TANGGAL SELESAI --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Sampai Tanggal
                    </label>
                    <input
                        type="date"
                        name="sampai"
                        value="{{ request('sampai') }}"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                </div>

                {{-- KELAS --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Kelas
                    </label>
                    <select
                        name="kelas"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                        <option value="">Semua Kelas</option>
                        @foreach(['X', 'XI', 'XII'] as $kelas)
                            <option value="{{ $kelas }}" @selected(request('kelas') == $kelas)>
                                Kelas {{ $kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- STATUS --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Status Laporan
                    </label>
                    <select
                        name="status"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                        <option value="">Semua Status</option>
                        <option value="DRAFT" @selected(request('status') == 'DRAFT')>
                            Draft
                        </option>
                        <option value="SUBMITTED" @selected(request('status') == 'SUBMITTED')>
                            Menunggu Penilaian
                        </option>
                        <option value="REVIEWED" @selected(request('status') == 'REVIEWED')>
                            Sudah Dinilai
                        </option>
                    </select>
                </div>

            </div>

            <div class="flex flex-col gap-2 border-t border-gray-100 pt-4 sm:flex-row sm:justify-end">
                <a href="{{ route('administrator.laporan-aktivitas.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    Reset Filter
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    <i data-lucide="search" class="h-4 w-4"></i>
                    Terapkan Filter
                </button>
            </div>

        </form>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center">
            <div>
                <h3 class="font-bold text-gray-800">
                    Rekapitulasi Laporan Siswa
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar laporan aktivitas berdasarkan filter yang dipilih.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-lg bg-gray-50 px-3 py-2 text-xs font-medium text-gray-500">
                <i data-lucide="files" class="h-4 w-4"></i>
                {{ $laporan->total() }} Data Laporan
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Siswa
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Tanggal
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Aktivitas
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Status Laporan
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Penilaian
                        </th>
                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($laporan as $item)
                        @php
                            $statusLaporan = [
                                'DRAFT' => [
                                    'label' => 'Draft',
                                    'class' => 'bg-gray-100 text-gray-600',
                                ],
                                'SUBMITTED' => [
                                    'label' => 'Menunggu Penilaian',
                                    'class' => 'bg-amber-50 text-amber-700',
                                ],
                                'REVIEWED' => [
                                    'label' => 'Sudah Dinilai',
                                    'class' => 'bg-emerald-50 text-emerald-700',
                                ],
                            ];

                            $status = $statusLaporan[$item->status] ?? [
                                'label' => $item->status,
                                'class' => 'bg-gray-100 text-gray-600',
                            ];

                            $evaluasi = $item->review->evaluation ?? null;

                            $warnaEvaluasi = [
                                'BAIK' => 'bg-emerald-50 text-emerald-700',
                                'CUKUP' => 'bg-blue-50 text-blue-700',
                                'PERLU_PENDAMPINGAN' => 'bg-red-50 text-red-700',
                            ];
                        @endphp

                        <tr class="transition hover:bg-gray-50/70">

                            {{-- SISWA --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($item->student?->image)
                                        <img
                                            src="{{ asset('storage/' . $item->student->image) }}"
                                            alt="{{ $item->student->name }}"
                                            class="h-10 w-10 rounded-full object-cover"
                                        >
                                    @else
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                                            {{ strtoupper(substr($item->student?->name ?? 'S', 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $item->student?->name ?? 'Siswa tidak ditemukan' }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-gray-400">
                                            NISN: {{ $item->student?->nisn ?? '-' }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-gray-400">
                                            Kelas {{ $item->student?->kelas ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- TANGGAL --}}
                            <td class="px-5 py-4">
                                <p class="text-sm font-medium text-gray-700">
                                    {{ $item->report_date?->translatedFormat('d F Y') ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $item->created_at?->format('H:i') ?? '-' }} WIB
                                </p>
                            </td>

                            {{-- JUMLAH AKTIVITAS --}}
                            <td class="px-5 py-4 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <span class="text-lg font-bold text-gray-800">
                                        {{ $item->entries_count ?? $item->entries->count() }}/7
                                    </span>
                                    <span class="text-xs text-gray-400">
                                        Kebiasaan tercatat
                                    </span>
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold {{ $status['class'] }}">
                                    {{ $status['label'] }}
                                </span>
                            </td>

                            {{-- PENILAIAN --}}
                            <td class="px-5 py-4 text-center">
                                @if($evaluasi)
                                    <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold {{ $warnaEvaluasi[$evaluasi] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ str_replace('_', ' ', $evaluasi) }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">
                                        Belum dinilai
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('administrator.laporan-aktivitas.show', $item->id) }}"
                                    class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50"
                                >
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100">
                                        <i data-lucide="clipboard-list" class="h-8 w-8 text-gray-400"></i>
                                    </div>

                                    <h4 class="mt-4 font-semibold text-gray-700">
                                        Belum Ada Laporan Aktivitas
                                    </h4>

                                    <p class="mt-1 max-w-sm text-sm text-gray-400">
                                        Tidak ditemukan laporan aktivitas yang sesuai dengan filter pencarian.
                                    </p>

                                    <a
                                        href="{{ route('administrator.laporan-aktivitas.index') }}"
                                        class="mt-4 text-sm font-semibold text-emerald-600 hover:text-emerald-700"
                                    >
                                        Reset pencarian
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($laporan->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $laporan->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
