
@extends('administrator.layouts.app')

@section('title', 'Data Siswa')
@section('page-heading', 'Data Siswa')

@section('content')

<div class="mx-auto max-w-[1600px] space-y-6">

    {{-- HEADER HALAMAN --}}
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs text-slate-400">
                <span>Manajemen Pengguna</span>
                <i data-lucide="chevron-right" class="h-3 w-3"></i>
                <span class="font-semibold text-emerald-600">Data Siswa</span>
            </div>

            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800">
                Data Siswa
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Kelola informasi dan akun siswa yang terdaftar pada platform Anak Indonesia Hebat.
            </p>
        </div>

        @if(Route::has('administrator.siswa.create'))
            <a href="{{ route('administrator.siswa.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                Tambah Siswa
            </a>
        @endif
    </div>


    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Siswa</p>
                    <h3 class="mt-2 text-3xl font-extrabold text-slate-800">
                        {{ number_format($totalSiswa ?? 0) }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Seluruh akun siswa</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i data-lucide="users" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Jumlah Kelas</p>
                    <h3 class="mt-2 text-3xl font-extrabold text-slate-800">
                        {{ number_format($totalKelas ?? 0) }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Kelas yang memiliki siswa</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <i data-lucide="school" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Hasil Pencarian</p>
                    <h3 class="mt-2 text-3xl font-extrabold text-emerald-600">
                        {{ $siswa->total() }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Data sesuai filter</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i data-lucide="list-filter" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

    </div>


    {{-- TABEL DATA SISWA --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        {{-- TOOLBAR --}}
        <div class="border-b border-slate-100 p-5 md:p-6">

            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Daftar Seluruh Siswa
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi akun siswa yang terdaftar di platform.
                    </p>
                </div>

                <form action="{{ route('administrator.siswa.index') }}"
                      method="GET"
                      class="flex w-full flex-col gap-3 sm:flex-row lg:max-w-2xl">

                    <div class="relative flex-1">
                        <i data-lucide="search"
                           class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama, NISN, atau email..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                    </div>

                    <select
                        name="kelas"
                        class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 outline-none focus:border-emerald-500">

                        <option value="">Semua Kelas</option>

                        @foreach($daftarKelas as $kelas)
                            <option value="{{ $kelas }}"
                                @selected(request('kelas') == $kelas)>
                                {{ $kelas }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        <i data-lucide="search" class="h-4 w-4"></i>
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'kelas']))
                        <a href="{{ route('administrator.siswa.index') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                            Reset
                        </a>
                    @endif

                </form>
            </div>
        </div>


        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-4 text-center">No.</th>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">NISN</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4">Jurusan</th>
                        <th class="px-6 py-4">Offering</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Status Akun</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($siswa as $index => $item)

                        <tr class="transition hover:bg-slate-50/70">

                            {{-- NOMOR --}}
                            <td class="px-5 py-4 text-center">
                                <span class="text-sm font-semibold text-slate-500">
                                    {{ $siswa->firstItem() + $index }}
                                </span>
                            </td>

                            {{-- IDENTITAS SISWA --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-emerald-50 text-sm font-bold text-emerald-700">

                                        @if($item->image)
                                            <img
                                                src="{{ asset('storage/' . $item->image) }}"
                                                alt="{{ $item->name }}"
                                                class="h-full w-full object-cover"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                            <span class="hidden h-full w-full items-center justify-center">
                                                {{ strtoupper(substr($item->name, 0, 1)) }}
                                            </span>
                                        @else
                                            {{ strtoupper(substr($item->name, 0, 1)) }}
                                        @endif

                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-800">
                                            {{ $item->name }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            ID: {{ $item->id }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- NISN --}}
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-slate-600">
                                    {{ $item->nisn ?: '-' }}
                                </span>
                            </td>

                            {{-- KELAS --}}
                            <td class="px-6 py-4">
                                @php
                                    $kelas = strtoupper(trim($item->kelas ?? ''));
                                @endphp

                                @if(in_array($kelas, ['X', 'XI', 'XII']))
                                    <span class="inline-flex items-center rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                        Kelas {{ $kelas }}
                                    </span>
                                @else
                                    <span class="text-sm text-slate-400">
                                        {{ $item->kelas ?: '-' }}
                                    </span>
                                @endif
                            </td>

                            {{-- JURUSAN --}}
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-slate-600">
                                    {{ $item->jurusan ?: '-' }}
                                </span>
                            </td>

                            {{-- OFFERING --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-lg bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700">
                                    {{ $item->offering ?: '-' }}
                                </span>
                            </td>

                            {{-- EMAIL --}}
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-500">
                                    {{ $item->email }}
                                </span>
                            </td>

                            {{-- STATUS VERIFIKASI --}}
                            <td class="px-6 py-4">
                                @if($item->status_verifikasi === 'APPROVED')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                                        Terverifikasi
                                    </span>

                                @elseif($item->status_verifikasi === 'REJECTED')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700">
                                        <i data-lucide="x-circle" class="h-3.5 w-3.5"></i>
                                        Ditolak
                                    </span>

                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                        <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('administrator.siswa.show', $item->id) }}"
                                    title="Detail siswa"
                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">
                                        <i data-lucide="eye" class="h-4 w-4"></i>
                                    </a>

                                    {{-- EDIT --}}
                                        <a href="{{ route('administrator.siswa.edit', $item->id) }}"
                                        title="Edit siswa"
                                        class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-600">
                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </a>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('administrator.siswa.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $item->name }}? Data yang dihapus tidak dapat dikembalikan.')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100">
                                            <i class="fa-solid fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <i data-lucide="users" class="h-8 w-8"></i>
                                </div>

                                <h3 class="mt-4 font-bold text-slate-700">
                                    Data siswa tidak ditemukan
                                </h3>

                                <p class="mt-1 text-sm text-slate-400">
                                    Belum ada siswa yang sesuai dengan pencarian.
                                </p>

                                @if(request()->hasAny(['search', 'kelas']))
                                    <a href="{{ route('administrator.siswa.index') }}"
                                    class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 hover:text-emerald-700">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                                        Tampilkan semua siswa
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>


        {{-- FOOTER TABLE --}}
        <div class="flex flex-col justify-between gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center">

            <p class="text-xs text-slate-500">
                Menampilkan
                <span class="font-bold text-slate-700">{{ $siswa->firstItem() ?? 0 }}</span>
                -
                <span class="font-bold text-slate-700">{{ $siswa->lastItem() ?? 0 }}</span>
                dari
                <span class="font-bold text-slate-700">{{ $siswa->total() }}</span>
                siswa
            </p>

            <div>
                {{ $siswa->links() }}
            </div>

        </div>

    </div>

</div>


{{-- FORM HAPUS --}}
<form id="deleteStudentForm" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

@endsection


@push('scripts')
<script>
    function confirmDelete(url, name) {

        if (typeof Swal === 'undefined') {
            if (confirm(`Apakah Anda yakin ingin menghapus akun ${name}?`)) {
                const form = document.getElementById('deleteStudentForm');
                form.action = url;
                form.submit();
            }
            return;
        }

        Swal.fire({
            title: 'Hapus Data Siswa?',
            text: `Akun ${name} akan dihapus. Tindakan ini perlu dipastikan terlebih dahulu.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('deleteStudentForm');
                form.action = url;
                form.submit();
            }
        });
    }
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#059669',
            confirmButtonText: 'Mengerti',
            customClass: {
                popup: 'rounded-2xl'
            }
        });
    </script>
    @endif
</script>
@endpush
