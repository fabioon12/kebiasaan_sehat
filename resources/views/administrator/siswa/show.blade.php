
@extends('administrator.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-8 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-5xl">

        {{-- HEADER --}}
        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('administrator.siswa.index') }}"
                   class="mb-3 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-emerald-600">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali ke Data Siswa
                </a>

                <h1 class="text-2xl font-extrabold tracking-tight text-slate-800">
                    Detail Siswa
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi lengkap akun dan status verifikasi siswa.
                </p>
            </div>

            <div>
                @if($siswa->status_verifikasi === 'APPROVED')
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-4 py-2 text-sm font-bold text-emerald-700">
                        <i class="fa-solid fa-circle-check"></i>
                        Terverifikasi
                    </span>
                @elseif($siswa->status_verifikasi === 'REJECTED')
                    <span class="inline-flex items-center gap-2 rounded-full bg-red-100 px-4 py-2 text-sm font-bold text-red-700">
                        <i class="fa-solid fa-circle-xmark"></i>
                        Ditolak
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-700">
                        <i class="fa-solid fa-clock"></i>
                        Menunggu Verifikasi
                    </span>
                @endif
            </div>
        </div>

        {{-- PROFILE CARD --}}
        <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="h-32 bg-gradient-to-r from-emerald-600 to-teal-500"></div>

            <div class="px-6 pb-6">
                <div class="-mt-14 flex flex-col gap-4 sm:flex-row sm:items-end">

                    <div class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-2xl border-4 border-white bg-emerald-50 shadow-md">
                        @if($siswa->image)
                            <img src="{{ asset('storage/' . $siswa->image) }}"
                                 alt="{{ $siswa->name }}"
                                 class="h-full w-full object-cover">
                        @else
                            <span class="text-4xl font-extrabold text-emerald-600">
                                {{ strtoupper(substr($siswa->name, 0, 1)) }}
                            </span>
                        @endif
                    </div>

                    <div class="flex-1 pb-1">
                        <h2 class="text-xl font-extrabold text-slate-800">
                            {{ $siswa->name }}
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $siswa->email }}
                        </p>
                    </div>

                    <div class="pb-1">
                        <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold uppercase tracking-wider text-slate-600">
                            {{ $siswa->role }}
                        </span>
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMASI SISWA --}}
        <div class="grid gap-6 lg:grid-cols-2">

            {{-- DATA PRIBADI --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800">Informasi Pribadi</h3>
                        <p class="text-xs text-slate-400">Identitas akun siswa</p>
                    </div>
                </div>

                <div class="space-y-5">

                    {{-- Nama Lengkap --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Nama Lengkap
                        </p>
                        <p class="mt-1 font-semibold text-slate-700">
                            {{ $siswa->name ?: '-' }}
                        </p>
                    </div>

                    {{-- Email --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Alamat Email
                        </p>
                        <p class="mt-1 break-all font-semibold text-slate-700">
                            {{ $siswa->email ?: '-' }}
                        </p>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Jenis Kelamin
                        </p>

                        <div class="mt-1 flex items-center gap-2">
                            <i class="fa-solid fa-{{ $siswa->jenis_kelamin === 'Laki-laki' ? 'mars' : ($siswa->jenis_kelamin === 'Perempuan' ? 'venus' : 'user') }} text-emerald-600"></i>

                            <p class="font-semibold text-slate-700">
                                {{ $siswa->jenis_kelamin ?: '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Nomor Telepon --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Nomor Telepon
                        </p>

                        <div class="mt-1 flex items-center gap-2">
                            <i class="fa-solid fa-phone text-emerald-600"></i>

                            <p class="font-semibold text-slate-700">
                                {{ $siswa->no_telepon ?: '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- NISN --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Nomor Induk Siswa Nasional
                        </p>

                        <p class="mt-1 font-semibold text-slate-700">
                            {{ $siswa->nisn ?: '-' }}
                        </p>
                    </div>

                    {{-- Tanggal Pendaftaran --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Tanggal Pendaftaran
                        </p>

                        <p class="mt-1 font-semibold text-slate-700">
                            {{ $siswa->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>


            {{-- DATA AKADEMIK --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">Informasi Akademik</h3>
                        <p class="text-xs text-slate-400">Data pendidikan siswa</p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jenjang Kelas</p>
                        <p class="mt-1 font-semibold text-slate-700">{{ $siswa->kelas ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jurusan</p>
                        <p class="mt-1 font-semibold text-slate-700">{{ $siswa->jurusan ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rombongan Belajar</p>
                        <p class="mt-1 font-semibold text-slate-700">{{ $siswa->offering ?: '-' }}</p>
                    </div>

                </div>
            </div>

        </div>

        {{-- STATUS VERIFIKASI --}}
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Verifikasi Akun</h3>
                    <p class="text-xs text-slate-400">Pengaturan akses masuk siswa</p>
                </div>
            </div>

            @if($siswa->status_verifikasi === 'PENDING')

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm font-semibold text-amber-800">
                        Akun ini belum diverifikasi.
                    </p>
                    <p class="mt-1 text-sm text-amber-700">
                        Siswa belum dapat login sebelum administrator menyetujui pendaftarannya.
                    </p>
                </div>

            @elseif($siswa->status_verifikasi === 'APPROVED')

                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                    <p class="text-sm font-semibold text-emerald-800">
                        Akun telah disetujui.
                    </p>
                    <p class="mt-1 text-sm text-emerald-700">
                        Siswa sudah dapat mengakses platform menggunakan akun tersebut.
                    </p>
                </div>

            @else

                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="text-sm font-semibold text-red-800">
                        Pendaftaran akun ditolak.
                    </p>
                    <p class="mt-1 text-sm text-red-700">
                        Siswa tidak dapat login menggunakan akun ini.
                    </p>
                </div>

            @endif

            {{-- ACTION BUTTON --}}
            @if($siswa->status_verifikasi === 'PENDING')

                <div class="mt-5 flex flex-col gap-3 sm:flex-row">

                    <form id="approveForm"
                        action="{{ route('administrator.siswa.approve', $siswa->id) }}"
                        method="POST"
                        class="flex-1">

                        @csrf
                        @method('PATCH')

                        <button type="button"
                                onclick="confirmApprove()"
                                class="w-full rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">

                            <i class="fa-solid fa-check mr-2"></i>
                            Verifikasi Akun
                        </button>
                    </form>

                    <form id="rejectForm"
                        action="{{ route('administrator.siswa.reject', $siswa->id) }}"
                        method="POST"
                        class="flex-1">

                        @csrf
                        @method('PATCH')

                        <button type="button"
                                onclick="confirmReject()"
                                class="w-full rounded-xl border border-red-200 bg-white px-5 py-3 text-sm font-bold text-red-600 transition hover:bg-red-50">

                            <i class="fa-solid fa-xmark mr-2"></i>
                            Tolak Pendaftaran
                        </button>
                    </form>

                </div>

            @endif

        </div>

    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmApprove() {
        Swal.fire({
            title: 'Verifikasi Akun Siswa?',
            text: 'Apakah Anda yakin ingin menyetujui akun siswa ini? Siswa akan mendapatkan akses untuk login ke platform.',
            icon: 'question',

            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748b',

            confirmButtonText: 'Ya, Verifikasi',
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
                document.getElementById('approveForm').submit();
            }
        });
    }
</script>
<script>
    function confirmReject() {
        Swal.fire({
            title: 'Tolak Pendaftaran?',
            text: 'Apakah Anda yakin ingin menolak pendaftaran siswa ini? Siswa tidak akan dapat login ke platform.',
            icon: 'warning',

            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',

            confirmButtonText: 'Ya, Tolak Akun',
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
                document.getElementById('rejectForm').submit();
            }
        });
    }
</script>
@endpush('scripts')
@endsection
