@extends('administrator.layouts.app')

@section('content')

<div class="min-h-screen bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                    <i class="fa-solid fa-house text-emerald-600"></i>
                    <span>Administrator</span>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                    <span class="font-semibold text-emerald-700">Data Guru</span>
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">
                    Data Guru
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Kelola informasi dan status verifikasi akun guru.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-xl border border-emerald-100 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm">
                    <i class="fa-solid fa-chalkboard-user"></i>
                    Manajemen Guru
                </span>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                <i class="fa-solid fa-circle-check text-lg"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <i class="fa-solid fa-circle-exclamation text-lg"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Guru</p>
                        <h3 class="mt-2 text-3xl font-extrabold text-slate-800">
                            {{ $totalGuru }}
                        </h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-chalkboard-user text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Seluruh akun guru terdaftar</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Terverifikasi</p>
                        <h3 class="mt-2 text-3xl font-extrabold text-emerald-600">
                            {{ $totalDisetujui }}
                        </h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-user-check text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Guru dengan akun aktif disetujui</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Menunggu Verifikasi</p>
                        <h3 class="mt-2 text-3xl font-extrabold text-amber-500">
                            {{ $totalPending }}
                        </h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-user-clock text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Akun yang perlu diperiksa</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Ditolak</p>
                        <h3 class="mt-2 text-3xl font-extrabold text-red-600">
                            {{ $totalDitolak }}
                        </h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <i class="fa-solid fa-user-xmark text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Pendaftaran yang ditolak</p>
            </div>

        </div>

        {{-- TABEL DATA GURU --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- TOOLBAR --}}
            <div class="border-b border-slate-100 p-5">

                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Daftar Guru
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Informasi seluruh guru yang terdaftar pada platform.
                        </p>
                    </div>

                    <form action="{{ route('administrator.guru.index') }}"
                          method="GET"
                          class="flex flex-col gap-2 sm:flex-row">

                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>

                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari nama, NIDN, email..."
                                   class="w-full rounded-xl border border-slate-200 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 sm:w-64">
                        </div>

                        <select name="status"
                                class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                            <option value="">Semua Status</option>
                            <option value="PENDING" @selected(request('status') === 'PENDING')>
                                Menunggu
                            </option>
                            <option value="APPROVED" @selected(request('status') === 'APPROVED')>
                                Disetujui
                            </option>
                            <option value="REJECTED" @selected(request('status') === 'REJECTED')>
                                Ditolak
                            </option>
                        </select>

                        <button type="submit"
                                class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700">
                            Cari
                        </button>

                        @if(request()->hasAny(['search', 'status']))
                            <a href="{{ route('administrator.guru.index') }}"
                               class="rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                Reset
                            </a>
                        @endif

                    </form>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">

                <table class="w-full min-w-[1050px] text-left">

                    <thead class="bg-slate-50">
                        <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Guru</th>
                            <th class="px-6 py-4">NIDN</th>
                            <th class="px-6 py-4">Mata Pelajaran</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($guru as $index => $item)

                            <tr class="transition hover:bg-slate-50/80">

                                {{-- NOMOR --}}
                                <td class="px-6 py-4 text-sm font-semibold text-slate-500">
                                    {{ $guru->firstItem() + $index }}
                                </td>

                                {{-- PROFIL --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        @if($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}"
                                                 alt="{{ $item->name }}"
                                                 class="h-11 w-11 rounded-full border border-slate-200 object-cover">
                                        @else
                                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-50 font-bold text-emerald-700">
                                                {{ strtoupper(substr($item->name, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div>
                                            <p class="text-sm font-bold text-slate-800">
                                                {{ $item->name }}
                                            </p>
                                            <p class="mt-0.5 text-xs text-slate-400">
                                                Terdaftar {{ $item->created_at?->format('d M Y') ?? '-' }}
                                            </p>
                                        </div>

                                    </div>
                                </td>

                                {{-- NIDN --}}
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $item->nidn ?: '-' }}
                                </td>

                                {{-- MAPEL --}}
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                        {{ $item->mapel ?: 'Belum diisi' }}
                                    </span>
                                </td>

                                {{-- EMAIL --}}
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $item->email }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4">

                                    @if($item->status_verifikasi === 'APPROVED')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Disetujui
                                        </span>

                                    @elseif($item->status_verifikasi === 'REJECTED')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            Ditolak
                                        </span>

                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                            <i class="fa-solid fa-clock"></i>
                                            Menunggu
                                        </span>
                                    @endif

                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">


                                            <a href="{{ route('administrator.guru.show', $item->id) }}"
                                               title="Detail Guru"
                                               class="flex h-9 w-9 items-center justify-center rounded-lg border border-blue-100 bg-blue-50 text-blue-600 transition hover:bg-blue-100">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>



                                            <a href="{{ route('administrator.guru.edit', $item->id) }}"
                                               title="Edit Guru"
                                               class="flex h-9 w-9 items-center justify-center rounded-lg border border-amber-100 bg-amber-50 text-amber-600 transition hover:bg-amber-100">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <form action="{{ route('administrator.guru.destroy', $item->id) }}"
                                                  method="POST"
                                                  class="delete-guru-form">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        onclick="confirmDeleteGuru(this)"
                                                        title="Hapus Guru"
                                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 bg-red-50 text-red-600 transition hover:bg-red-100">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>


                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <i class="fa-solid fa-chalkboard-user text-2xl"></i>
                                    </div>

                                    <h3 class="mt-4 font-bold text-slate-700">
                                        Data Guru Belum Ditemukan
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Belum ada data guru yang sesuai dengan pencarian.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            @if($guru->hasPages() || $guru->total() > 0)
                <div class="flex flex-col justify-between gap-4 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center">

                    <p class="text-sm text-slate-500">
                        Menampilkan
                        <span class="font-bold text-slate-700">{{ $guru->firstItem() ?? 0 }}</span>
                        sampai
                        <span class="font-bold text-slate-700">{{ $guru->lastItem() ?? 0 }}</span>
                        dari
                        <span class="font-bold text-slate-700">{{ $guru->total() }}</span>
                        guru
                    </p>

                    <div>
                        {{ $guru->links() }}
                    </div>

                </div>
            @endif

        </div>

    </div>
</div>

{{-- SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmDeleteGuru(button) {
        const form = button.closest('form');

        Swal.fire({
            title: 'Hapus Data Guru?',
            text: 'Data guru yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl px-5 py-3 font-bold',
                cancelButton: 'rounded-xl px-5 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>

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

@endsection