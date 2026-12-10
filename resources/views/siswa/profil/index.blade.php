
@extends('siswa.layouts.app')

@section('title', 'Profil Saya')
@section('header-title', 'Profil Saya')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm text-gray-500">
                Dashboard / Profil Saya
            </p>
            <h1 class="mt-2 text-2xl font-bold text-gray-800">
                Profil Saya
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi identitas dan data akun kamu di SIHEBAT.
            </p>
        </div>

        <a href="{{ route('siswa.profil.edit') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
            <i data-lucide="user-pen" class="h-4 w-4"></i>
            Edit Profil
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            <i data-lucide="check-circle" class="h-5 w-5"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Profil Utama --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-500 p-6 text-white shadow-sm sm:p-8">
        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-16 right-28 h-40 w-40 rounded-full bg-white/10"></div>

        <div class="relative flex flex-col items-center gap-5 sm:flex-row sm:items-center">
            <div class="h-28 w-28 shrink-0 overflow-hidden rounded-full border-4 border-white/70 bg-white/20 shadow-lg">
                <img
                    src="{{ $siswa->image ? asset('storage/' . $siswa->image) : 'https://ui-avatars.com/api/?name=' . urlencode($siswa->name) . '&background=ffffff&color=059669' }}"
                    alt="Foto {{ $siswa->name }}"
                    class="h-full w-full object-cover"
                >
            </div>

            <div class="text-center sm:text-left">
                <h2 class="text-2xl font-bold">
                    {{ $siswa->name }}
                </h2>

                <p class="mt-1 text-sm text-emerald-50">
                    {{ $siswa->email }}
                </p>

                <div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start">
                    <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                        Siswa
                    </span>

                    @if($siswa->kelas)
                        <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                            Kelas {{ $siswa->kelas }}
                        </span>
                    @endif

                    @if($siswa->nisn)
                        <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                            NISN {{ $siswa->nisn }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Pribadi --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <i data-lucide="user-round" class="h-5 w-5"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Informasi Pribadi</h3>
                <p class="text-xs text-gray-500">
                    Identitas diri siswa
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">

            <div>
                <p class="text-xs font-medium text-gray-400">Nama Lengkap</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->name ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">NISN</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->nisn ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Jenis Kelamin</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->jenis_kelamin ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Nomor Telepon</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->no_telepon ?: '-' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Informasi Akademik --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <i data-lucide="graduation-cap" class="h-5 w-5"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Informasi Akademik</h3>
                <p class="text-xs text-gray-500">
                    Informasi kelas dan jurusan
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">

            <div>
                <p class="text-xs font-medium text-gray-400">Kelas</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->kelas ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Jurusan</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->jurusan ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Offering</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->offering ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Guru Pembimbing</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->guruPembimbing?->name ?? 'Belum ditentukan' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Informasi Akun --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Informasi Akun</h3>
                <p class="text-xs text-gray-500">
                    Informasi status akun SIHEBAT
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">

            <div>
                <p class="text-xs font-medium text-gray-400">Email</p>
                <p class="mt-1 font-semibold text-gray-800 break-all">
                    {{ $siswa->email }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Status Verifikasi</p>
                <div class="mt-2">
                    @php
                        $status = $siswa->status_verifikasi;

                        $statusClass = match($status) {
                            'APPROVED' => 'bg-emerald-100 text-emerald-700',
                            'REJECTED' => 'bg-red-100 text-red-700',
                            default => 'bg-amber-100 text-amber-700',
                        };

                        $statusLabel = match($status) {
                            'APPROVED' => 'Terverifikasi',
                            'REJECTED' => 'Ditolak',
                            default => 'Menunggu Verifikasi',
                        };
                    @endphp

                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Tanggal Bergabung</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->created_at?->translatedFormat('d F Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Terakhir Diperbarui</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $siswa->updated_at?->translatedFormat('d F Y') ?? '-' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Footer Informasi --}}
    <div class="flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-5">
        <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600"></i>
        <div>
            <h4 class="text-sm font-semibold text-blue-800">
                Jaga Keakuratan Data Profil
            </h4>
            <p class="mt-1 text-sm leading-relaxed text-blue-700">
                Pastikan informasi profil kamu selalu benar dan terbaru.
                Jika terdapat perubahan data, silakan gunakan tombol Edit Profil.
            </p>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    if (window.lucide) {
        lucide.createIcons();
    }
</script>
@endsection
