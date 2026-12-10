
@extends('administrator.layouts.app')

@section('title', 'Aktivitas Siswa')
@section('header-title', 'Aktivitas Siswa')

@section('content')
<div class="space-y-6">

    {{-- HEADER HALAMAN --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Aktivitas Siswa
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Pantau dan kelola catatan aktivitas 7 Kebiasaan seluruh siswa.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3">
            <i data-lucide="calendar-days" class="h-5 w-5 text-emerald-600"></i>
            <span class="text-sm font-medium text-emerald-700">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Total Laporan --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Laporan</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-800">
                        {{ number_format($totalLaporan) }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">
                        Laporan sesuai filter
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                    <i data-lucide="clipboard-list" class="h-6 w-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        {{-- Siswa Aktif --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Siswa Beraktivitas</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-800">
                        {{ number_format($totalSiswaAktif) }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">
                        Siswa dengan laporan
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
                    <i data-lucide="users" class="h-6 w-6 text-emerald-600"></i>
                </div>
            </div>
        </div>

        {{-- Total Aktivitas --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Aktivitas</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-800">
                        {{ number_format($totalAktivitas) }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">
                        Catatan kebiasaan siswa
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50">
                    <i data-lucide="activity" class="h-6 w-6 text-amber-600"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="mb-5 flex items-center gap-2">
            <i data-lucide="filter" class="h-5 w-5 text-emerald-600"></i>
            <h3 class="font-semibold text-gray-800">Filter Aktivitas</h3>
        </div>

        <form action="{{ route('administrator.aktivitas-siswa.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-6">

            {{-- Pencarian --}}
            <div class="xl:col-span-2">
                <label class="mb-2 block text-sm font-medium text-gray-600">
                    Cari Siswa
                </label>
                <div class="relative">
                    <i data-lucide="search"
                       class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Nama, NISN, atau email..."
                           class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                </div>
            </div>

            {{-- Tanggal --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-600">
                    Tanggal
                </label>
                <input type="date"
                       name="tanggal"
                       value="{{ request('tanggal') }}"
                       class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
            </div>

            {{-- Kelas --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-600">
                    Kelas
                </label>
                <select name="kelas"
                        class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Semua Kelas</option>
                    @foreach(['X', 'XI', 'XII'] as $kelas)
                        <option value="{{ $kelas }}"
                            @selected(request('kelas') === $kelas)>
                            Kelas {{ $kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Kebiasaan --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-600">
                    Kebiasaan
                </label>
                <select name="kebiasaan"
                        class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Semua Kebiasaan</option>
                    @foreach($daftarKebiasaan as $kebiasaan)
                        <option value="{{ $kebiasaan->id }}"
                            @selected((string) request('kebiasaan') === (string) $kebiasaan->id)>
                            {{ $kebiasaan->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-600">
                    Status Laporan
                </label>
                <select name="status"
                        class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Semua Status</option>
                    <option value="DRAFT" @selected(request('status') === 'DRAFT')>
                        Draft
                    </option>
                    <option value="SUBMITTED" @selected(request('status') === 'SUBMITTED')>
                        Terkirim
                    </option>
                    <option value="REVIEWED" @selected(request('status') === 'REVIEWED')>
                        Telah Dinilai
                    </option>
                </select>
            </div>

            {{-- Tombol --}}
            <div class="flex items-end gap-2 sm:col-span-2 xl:col-span-6">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    <i data-lucide="search" class="h-4 w-4"></i>
                    Terapkan Filter
                </button>

                <a href="{{ route('administrator.aktivitas-siswa.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TABEL AKTIVITAS --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-gray-100 p-5 sm:flex-row sm:items-center">
            <div>
                <h3 class="font-semibold text-gray-800">Daftar Aktivitas Siswa</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Menampilkan laporan aktivitas seluruh siswa.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                {{ $aktivitas->total() }} laporan ditemukan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Siswa</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Aktivitas</th>
                        <th class="px-5 py-4 font-semibold">Progres</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($aktivitas as $laporan)
                        @php
                            $jumlahSelesai = $laporan->entries
                                ->where('is_completed', true)
                                ->count();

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

                            $inisial = collect(explode(' ', $laporan->student->name ?? 'Siswa'))
                                ->filter()
                                ->take(2)
                                ->map(fn($kata) => mb_substr($kata, 0, 1))
                                ->implode('');
                        @endphp

                        <tr class="transition hover:bg-gray-50">

                            {{-- IDENTITAS SISWA --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($laporan->student->image)
                                        <img src="{{ asset('storage/' . $laporan->student->image) }}"
                                             alt="{{ $laporan->student->name }}"
                                             class="h-10 w-10 rounded-xl object-cover">
                                    @else
                                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-sm font-bold text-emerald-700">
                                            {{ strtoupper($inisial) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $laporan->student->name }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-gray-500">
                                            NISN: {{ $laporan->student->nisn ?? '-' }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-gray-400">
                                            Kelas {{ $laporan->student->kelas ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- TANGGAL --}}
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-700">
                                    {{ $laporan->report_date->translatedFormat('d M Y') }}
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $laporan->report_date->translatedFormat('l') }}
                                </p>
                            </td>

                            {{-- JUMLAH AKTIVITAS --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50">
                                        <i data-lucide="activity" class="h-4 w-4 text-amber-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $jumlahSelesai }} Kebiasaan
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            Dari {{ $laporan->entries->count() }} entri
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- PROGRES --}}
                            <td class="px-5 py-4">
                                @php
                                    $persentase = round(($jumlahSelesai / 7) * 100);
                                @endphp

                                <div class="w-32">
                                    <div class="mb-1.5 flex items-center justify-between">
                                        <span class="text-xs font-medium text-gray-600">
                                            {{ $jumlahSelesai }}/7
                                        </span>
                                        <span class="text-xs font-semibold text-emerald-600">
                                            {{ $persentase }}%
                                        </span>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                        <div class="h-full rounded-full bg-emerald-500"
                                             style="width: {{ min($persentase, 100) }}%">
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('administrator.aktivitas-siswa.show', $laporan->id) }}"
                                   class="inline-flex items-center gap-2 rounded-lg border border-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100">
                                    <i data-lucide="clipboard-list" class="h-8 w-8 text-gray-400"></i>
                                </div>
                                <h4 class="mt-4 font-semibold text-gray-700">
                                    Belum Ada Aktivitas
                                </h4>
                                <p class="mt-1 text-sm text-gray-400">
                                    Belum ada laporan aktivitas siswa yang sesuai dengan filter.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($aktivitas->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $aktivitas->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
