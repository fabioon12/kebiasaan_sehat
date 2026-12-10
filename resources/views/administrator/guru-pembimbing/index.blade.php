
@extends('administrator.layouts.app')

@section('title', 'Guru Pembimbing')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">
                Guru Pembimbing
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola penugasan guru pembimbing untuk seluruh siswa.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3">
            <i class="fa-solid fa-user-shield text-emerald-600"></i>
            <span class="text-sm font-semibold text-emerald-700">
                Manajemen Penugasan
            </span>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <p class="text-sm font-semibold">
                {{ session('success') }}
            </p>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-700">
            <div class="flex items-center gap-2 font-bold">
                <i class="fa-solid fa-circle-exclamation"></i>
                Terjadi kesalahan
            </div>
            <ul class="mt-2 list-inside list-disc text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- TOTAL GURU --}}
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Guru Pembimbing
                    </p>
                    <h3 class="mt-2 text-3xl font-extrabold text-slate-800">
                        {{ $guru->count() }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <i class="fa-solid fa-chalkboard-user text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Guru dengan akun yang telah disetujui
            </p>
        </div>

        {{-- TOTAL SISWA --}}
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Siswa
                    </p>
                    <h3 class="mt-2 text-3xl font-extrabold text-slate-800">
                        {{ $totalSiswa }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                    <i class="fa-solid fa-graduation-cap text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Seluruh akun siswa terdaftar
            </p>
        </div>

        {{-- BELUM DIBIMBING --}}
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Belum Memiliki Pembimbing
                    </p>
                    <h3 class="mt-2 text-3xl font-extrabold text-amber-600">
                        {{ $totalBelumDibimbing }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                    <i class="fa-solid fa-user-clock text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Siswa yang belum mendapatkan penugasan
            </p>
        </div>

    </div>

    {{-- DAFTAR GURU --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <h2 class="font-bold text-slate-800">
                        Daftar Guru Pembimbing
                    </h2>
                    <p class="text-xs text-slate-500">
                        Guru yang tersedia untuk membimbing siswa.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 xl:grid-cols-3">

            @forelse($guru as $item)

                <div class="flex items-center gap-3 rounded-xl border border-slate-100 p-4 transition hover:border-emerald-200 hover:bg-emerald-50/30">

                    @if($item->image)
                        <img
                            src="{{ asset('storage/' . $item->image) }}"
                            alt="{{ $item->name }}"
                            class="h-12 w-12 rounded-full object-cover"
                        >
                    @else
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-emerald-100 font-bold text-emerald-700">
                            {{ strtoupper(substr($item->name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">
                        <h3 class="truncate text-sm font-bold text-slate-800">
                            {{ $item->name }}
                        </h3>

                        <p class="truncate text-xs text-slate-500">
                            {{ $item->email }}
                        </p>

                        <p class="mt-1 text-xs font-semibold text-emerald-600">
                            {{ $item->siswa_bimbingan_count }} siswa bimbingan
                        </p>
                    </div>

                </div>

            @empty

                <div class="col-span-full py-8 text-center">
                    <i class="fa-solid fa-user-slash text-3xl text-slate-300"></i>

                    <p class="mt-3 text-sm font-semibold text-slate-600">
                        Belum ada guru yang tersedia.
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Pastikan akun guru sudah disetujui administrator.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    {{-- PENUGASAN SISWA --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        {{-- HEADER DAN FILTER --}}
        <div class="border-b border-slate-100 p-5 sm:p-6">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>
                    <h2 class="font-bold text-slate-800">
                        Penugasan Siswa
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Pilih guru pembimbing untuk setiap siswa.
                    </p>
                </div>

                {{-- FORM PENCARIAN --}}
                <form
                    action="{{ route('administrator.guru-pembimbing.index') }}"
                    method="GET"
                    class="flex flex-col gap-2 sm:flex-row"
                >

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, email, atau NISN..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 sm:w-64"
                    >

                    <select
                        name="status"
                        class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-emerald-500"
                    >
                        <option value="">
                            Semua Siswa
                        </option>

                        <option
                            value="assigned"
                            @selected(request('status') === 'assigned')
                        >
                            Sudah Dibimbing
                        </option>

                        <option
                            value="unassigned"
                            @selected(request('status') === 'unassigned')
                        >
                            Belum Dibimbing
                        </option>
                    </select>

                    <button
                        type="submit"
                        class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700"
                    >
                        <i class="fa-solid fa-search mr-1"></i>
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                        <a
                            href="{{ route('administrator.guru-pembimbing.index') }}"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50"
                        >
                            Reset
                        </a>
                    @endif

                </form>

            </div>
        </div>

        {{-- TABEL SISWA --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[1050px] text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-4 text-center">No.</th>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Informasi Akademik</th>
                        <th class="px-6 py-4">Guru Pembimbing</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($siswa as $item)

                        <tr class="transition hover:bg-slate-50/70">

                            {{-- NOMOR --}}
                            <td class="px-6 py-4 text-center text-sm font-semibold text-slate-500">
                                {{ $loop->iteration + ($siswa->currentPage() - 1) * $siswa->perPage() }}
                            </td>

                            {{-- DATA SISWA --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    @if($item->image)
                                        <img
                                            src="{{ asset('storage/' . $item->image) }}"
                                            alt="{{ $item->name }}"
                                            class="h-11 w-11 rounded-full object-cover"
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

                                        <p class="text-xs text-slate-500">
                                            {{ $item->email }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            NISN: {{ $item->nisn ?: '-' }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- INFORMASI AKADEMIK --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $item->kelas ?: '-' }}
                                    {{ $item->jurusan ?: '' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $item->offering ?: '-' }}
                                </p>
                            </td>

                            {{-- FORM PEMILIHAN GURU --}}
                            <td class="px-6 py-4">

                                <form
                                    id="form-pembimbing-{{ $item->id }}"
                                    action="{{ route('administrator.guru-pembimbing.update', $item->id) }}"
                                    method="POST"
                                    class="flex flex-col gap-2"
                                    onsubmit="return konfirmasiPenugasan(event, {{ $item->id }})"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <select
                                        name="guru_pembimbing_id"
                                        class="w-64 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-medium text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                                    >

                                        <option value="">
                                            -- Belum ada pembimbing --
                                        </option>

                                        @foreach($guru as $g)

                                            <option
                                                value="{{ $g->id }}"
                                                @selected($item->guru_pembimbing_id == $g->id)
                                            >
                                                {{ $g->name }}
                                                ({{ $g->siswa_bimbingan_count }} siswa)
                                            </option>

                                        @endforeach

                                    </select>

                                    <p class="text-[10px] text-slate-400">
                                        Pilih guru yang akan membimbing siswa ini.
                                    </p>

                                    <button
                                        type="submit"
                                        class="hidden"
                                    >
                                        Simpan
                                    </button>

                                </form>

                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4">

                                @if($item->guru_pembimbing_id)

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Sudah Dibimbing
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                        <i class="fa-solid fa-clock"></i>
                                        Belum Dibimbing
                                    </span>

                                @endif

                            </td>

                            {{-- TOMBOL SIMPAN --}}
                            <td class="px-6 py-4 text-center">

                                <button
                                    type="button"
                                    onclick="document.getElementById('form-pembimbing-{{ $item->id }}').requestSubmit()"
                                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-emerald-700"
                                >
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Simpan
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                                    <i class="fa-solid fa-users-slash text-2xl text-slate-400"></i>
                                </div>

                                <h3 class="mt-4 font-bold text-slate-700">
                                    Data siswa tidak ditemukan
                                </h3>

                                <p class="mt-1 text-sm text-slate-400">
                                    Belum ada data yang sesuai dengan pencarian.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($siswa->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $siswa->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('scripts')
<script>

    /**
     * Konfirmasi sebelum menyimpan penugasan guru.
     */
    function konfirmasiPenugasan(event, id) {

        event.preventDefault();

        const form = document.getElementById('form-pembimbing-' + id);

        const select = form.querySelector(
            'select[name="guru_pembimbing_id"]'
        );

        const selectedOption = select.options[select.selectedIndex];

        const namaGuru = select.value
            ? selectedOption.text.trim()
            : 'Tidak memiliki guru pembimbing';

        Swal.fire({
            title: 'Simpan Penugasan?',
            html: `
                <p class="text-sm text-slate-600">
                    Guru pembimbing siswa akan diatur menjadi:
                </p>
                <p class="mt-3 font-bold text-emerald-600">
                    ${escapeHtml(namaGuru)}
                </p>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl px-5 py-2.5',
                cancelButton: 'rounded-xl px-5 py-2.5'
            }
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

        return false;
    }

    /**
     * Mengamankan teks sebelum dimasukkan ke HTML SweetAlert.
     */
    function escapeHtml(text) {
        return String(text).replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

</script>
@endpush
