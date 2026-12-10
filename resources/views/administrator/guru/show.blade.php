
@extends('administrator.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">

    {{-- HEADER --}}
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('administrator.guru.index') }}"
                   class="transition hover:text-emerald-600">
                    Data Guru
                </a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="font-semibold text-slate-700">Detail Guru</span>
            </div>

            <h1 class="text-2xl font-extrabold text-slate-800 sm:text-3xl">
                Detail Data Guru
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informasi lengkap profil dan akun guru.
            </p>
        </div>

        <a href="{{ route('administrator.guru.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-100">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- PROFILE CARD --}}
    <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        <div class="h-32 bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600"></div>

        <div class="px-6 pb-6">
            <div class="-mt-14 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-3xl border-4 border-white bg-emerald-50 shadow-lg">
                        @if($guru->image)
                            <img src="{{ asset('storage/' . $guru->image) }}"
                                 alt="{{ $guru->name }}"
                                 class="h-full w-full object-cover">
                        @else
                            <i class="fa-solid fa-user-tie text-4xl text-emerald-600"></i>
                        @endif
                    </div>

                    <div class="pb-1">
                        <h2 class="text-2xl font-extrabold text-slate-800">
                            {{ $guru->name }}
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $guru->email }}
                        </p>
                        <div class="mt-3">
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                <i class="fa-solid fa-chalkboard-user mr-1"></i>
                                GURU
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('administrator.guru.edit', $guru->id) }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit Data Guru
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- INFORMASI PRIBADI --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-800">
                        Informasi Pribadi
                    </h3>
                    <p class="text-xs text-slate-500">
                        Data identitas guru
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Nama Lengkap
                    </p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $guru->name ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Email
                    </p>
                    <p class="mt-2 break-all font-bold text-slate-800">
                        {{ $guru->email ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        NIP
                    </p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $guru->nidn ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        NUPTK
                    </p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $guru->nuptk ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Jenis Kelamin
                    </p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $guru->jenis_kelamin ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Nomor Telepon
                    </p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $guru->no_telepon ?? '-' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- STATUS AKUN --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-800">
                        Status Akun
                    </h3>
                    <p class="text-xs text-slate-500">
                        Informasi akun guru
                    </p>
                </div>
            </div>

            <div class="space-y-5 p-6">

                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Status Verifikasi
                    </p>

                    @if($guru->status_verifikasi === 'APPROVED')
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                            <i class="fa-solid fa-circle-check"></i>
                            Terverifikasi
                        </span>
                    @elseif($guru->status_verifikasi === 'REJECTED')
                        <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2 text-xs font-bold text-red-700">
                            <i class="fa-solid fa-circle-xmark"></i>
                            Ditolak
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-xs font-bold text-amber-700">
                            <i class="fa-solid fa-clock"></i>
                            Menunggu Verifikasi
                        </span>
                    @endif
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Tanggal Bergabung
                    </p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $guru->created_at ? $guru->created_at->format('d F Y') : '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Terakhir Diperbarui
                    </p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $guru->updated_at ? $guru->updated_at->format('d F Y') : '-' }}
                    </p>
                </div>

            </div>
        </div>

    </div>

    {{-- DANGER ZONE --}}
    <div class="mt-6 rounded-2xl border border-red-100 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h3 class="font-extrabold text-slate-800">
                    Hapus Akun Guru
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Hapus akun guru dari platform. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>

            <form action="{{ route('administrator.guru.destroy', $guru->id) }}"
                  method="POST"
                  id="deleteGuruForm">
                @csrf
                @method('DELETE')

                <button type="button"
                        onclick="confirmDeleteGuru()"
                        class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-5 py-3 text-sm font-bold text-red-600 transition hover:bg-red-50">
                    <i class="fa-solid fa-trash"></i>
                    Hapus Akun Guru
                </button>
            </form>
        </div>
    </div>

</div>

{{-- SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmDeleteGuru() {
        Swal.fire({
            title: 'Hapus Akun Guru?',
            text: 'Apakah Anda yakin ingin menghapus akun {{ $guru->name }}? Data yang dihapus tidak dapat dikembalikan.',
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
                document.getElementById('deleteGuruForm').submit();
            }
        });
    }
</script>
@endsection
