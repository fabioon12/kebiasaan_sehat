                                                                                                    8 
@extends('guru.layouts.app')

@section('title', 'Siswa Bimbingan')
@section('page-heading', 'Siswa Bimbingan')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800">
                Daftar Siswa Bimbingan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola dan pantau siswa yang menjadi tanggung jawab Anda.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 self-start rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3">
            <i class="fa-solid fa-user-shield text-emerald-600"></i>
            <span class="text-sm font-semibold text-emerald-700">
                Guru Pembimbing
            </span>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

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

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <i class="fa-solid fa-user-graduate text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Seluruh siswa yang ditugaskan kepada Anda.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Hasil Pencarian
                    </p>
                    <h3 class="mt-2 text-3xl font-extrabold text-blue-600">
                        {{ $siswa->total() }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                    <i class="fa-solid fa-magnifying-glass text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Jumlah siswa sesuai filter yang diterapkan.
            </p>
        </div>

    </div>

    {{-- TABEL SISWA --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        {{-- HEADER TABEL --}}
        <div class="border-b border-slate-100 p-5 sm:p-6">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>
                    <h3 class="font-bold text-slate-800">
                        Data Siswa
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">
                        Daftar siswa yang berada dalam pendampingan Anda.
                    </p>
                </div>

                {{-- FILTER --}}
                <form
                    action="{{ route('guru.siswa.index') }}"
                    method="GET"
                    class="flex flex-col gap-2 sm:flex-row"
                >

                    <div class="relative">
                        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama, NISN, email..."
                            class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-4 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 sm:w-64"
                        >
                    </div>

                    <select
                        name="kelas"
                        class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-emerald-500"
                    >
                        <option value="">Semua Kelas</option>

                        <option value="X" @selected(request('kelas') === 'X')>
                            Kelas X
                        </option>

                        <option value="XI" @selected(request('kelas') === 'XI')>
                            Kelas XI
                        </option>

                        <option value="XII" @selected(request('kelas') === 'XII')>
                            Kelas XII
                        </option>
                    </select>

                    <button
                        type="submit"
                        class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700"
                    >
                        <i class="fa-solid fa-filter mr-1"></i>
                        Filter
                    </button>

                    @if(request()->hasAny(['search', 'kelas']))
                        <a
                            href="{{ route('guru.siswa.index') }}"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                        >
                            Reset
                        </a>
                    @endif

                </form>

            </div>

        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-4 text-center">No.</th>
                        <th class="px-6 py-4">Identitas Siswa</th>
                        <th class="px-6 py-4">Informasi Akademik</th>
                        <th class="px-6 py-4">Kontak</th>
                        <th class="px-6 py-4">Status Bimbingan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($siswa as $item)

                        <tr class="transition hover:bg-slate-50/70">

                            {{-- NOMOR --}}
                            <td class="px-6 py-4 text-center text-sm font-semibold text-slate-500">
                                {{ $loop->iteration + ($siswa->currentPage() - 1) * $siswa->perPage() }}
                            </td>

                            {{-- IDENTITAS --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    @if($item->image)
                                        <img
                                            src="{{ asset('storage/' . $item->image) }}"
                                            alt="{{ $item->name }}"
                                            class="h-11 w-11 rounded-full border border-slate-100 object-cover"
                                        >
                                    @else
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                                            {{ strtoupper(substr($item->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="text-sm font-bold text-slate-800">
                                            {{ $item->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            NISN: {{ $item->nisn ?: '-' }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- AKADEMIK --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $item->kelas ? 'Kelas ' . $item->kelas : '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $item->jurusan ?: '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $item->offering ?: '-' }}
                                </p>
                            </td>

                            {{-- KONTAK --}}
                            <td class="px-6 py-4">
                                <p class="text-xs text-slate-600">
                                    <i class="fa-regular fa-envelope mr-1 text-slate-400"></i>
                                    {{ $item->email }}
                                </p>

                                <p class="mt-2 text-xs text-slate-600">
                                    <i class="fa-solid fa-phone mr-1 text-slate-400"></i>
                                    {{ $item->no_telepon ?: '-' }}
                                </p>
                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4">
                                @if($item->guru_pembimbing_id == auth()->id())
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                                    <i class="fa-solid fa-user-graduate text-2xl text-slate-400"></i>
                                </div>

                                <h3 class="mt-4 font-bold text-slate-700">
                                    Belum ada siswa bimbingan
                                </h3>

                                <p class="mx-auto mt-1 max-w-sm text-sm text-slate-400">
                                    @if(request()->hasAny(['search', 'kelas']))
                                        Tidak ditemukan siswa yang sesuai dengan pencarian atau filter.
                                    @else
                                        Saat ini belum ada siswa yang ditugaskan kepada Anda. Silakan hubungi administrator.
                                    @endif
                                </p>

                                @if(request()->hasAny(['search', 'kelas']))
                                    <a
                                        href="{{ route('guru.siswa.index') }}"
                                        class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-emerald-600 hover:text-emerald-700"
                                    >
                                        <i class="fa-solid fa-rotate-left"></i>
                                        Tampilkan Semua Siswa
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER / PAGINATION --}}
        <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

            <p class="text-xs text-slate-400">
                Menampilkan
                <span class="font-bold text-slate-700">
                    {{ $siswa->firstItem() ?? 0 }}
                </span>
                -
                <span class="font-bold text-slate-700">
                    {{ $siswa->lastItem() ?? 0 }}
                </span>
                dari
                <span class="font-bold text-slate-700">
                    {{ $siswa->total() }}
                </span>
                siswa
            </p>

            @if($siswa->hasPages())
                <div>
                    {{ $siswa->links() }}
                </div>
            @endif

        </div>

    </div>

</div>

@endsection
