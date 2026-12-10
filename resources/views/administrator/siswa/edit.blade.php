
@extends('administrator.layouts.app')

@section('content')

<div class="min-h-screen bg-slate-50 px-4 py-8 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-5xl">

        {{-- HEADER --}}
        <div class="mb-7">
            <a href="{{ route('administrator.siswa.show', $siswa->id) }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-emerald-600">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Detail Siswa
            </a>

            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800">
                Edit Data Siswa
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Perbarui informasi identitas dan data akademik siswa.
            </p>
        </div>

        {{-- FORM --}}
        <form action="{{ route('administrator.siswa.update', $siswa->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- FOTO PROFIL --}}
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="mb-5">
                    <h2 class="font-bold text-slate-800">Foto Profil</h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Unggah foto profil siswa dengan format JPG, PNG, atau WEBP.
                    </p>
                </div>

                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                    <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-emerald-50">
                        <img id="preview-image"
                             src="{{ $siswa->image ? asset('storage/'.$siswa->image) : '' }}"
                             alt="Foto siswa"
                             class="h-full w-full object-cover {{ $siswa->image ? '' : 'hidden' }}">

                        <span id="image-placeholder"
                              class="text-3xl font-bold text-emerald-600 {{ $siswa->image ? 'hidden' : '' }}">
                            {{ strtoupper(substr($siswa->name, 0, 1)) }}
                        </span>
                    </div>

                    <div class="flex-1">
                        <label for="image"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Pilih Foto Baru
                        </label>

                        <input type="file"
                               name="image"
                               id="image"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-600 file:mr-4 file:border-0 file:bg-emerald-600 file:px-4 file:py-3 file:font-semibold file:text-white hover:file:bg-emerald-700">

                        <p class="mt-2 text-xs text-slate-400">
                            Maksimal ukuran file 2 MB. Kosongkan jika tidak ingin mengganti foto.
                        </p>

                        @error('image')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- IDENTITAS --}}
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Identitas Siswa</h2>
                        <p class="text-xs text-slate-400">Informasi dasar akun siswa</p>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">

                    {{-- NAMA --}}
                    <div class="md:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $siswa->name) }}"
                               placeholder="Masukkan nama lengkap"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                        @error('name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Email <span class="text-red-500">*</span>
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $siswa->email) }}"
                               placeholder="contoh@email.com"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NISN --}}
                    <div>
                        <label for="nisn" class="mb-2 block text-sm font-semibold text-slate-700">
                            NISN <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               id="nisn"
                               name="nisn"
                               value="{{ old('nisn', $siswa->nisn) }}"
                               placeholder="Masukkan NISN"
                               maxlength="20"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                        @error('nisn')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- DATA AKADEMIK --}}
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Data Akademik</h2>
                        <p class="text-xs text-slate-400">Informasi kelas dan jurusan siswa</p>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">

                    {{-- JURUSAN --}}
                    <div class="md:col-span-2">
                        <label for="jurusan" class="mb-2 block text-sm font-semibold text-slate-700">
                            Jurusan <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               id="jurusan"
                               name="jurusan"
                               value="{{ old('jurusan', $siswa->jurusan) }}"
                               placeholder="Contoh: Rekayasa Perangkat Lunak"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                        @error('jurusan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- KELAS --}}
                    <div>
                        <label for="kelas" class="mb-2 block text-sm font-semibold text-slate-700">
                            Kelas <span class="text-red-500">*</span>
                        </label>

                        <select id="kelas"
                                name="kelas"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                            <option value="">Pilih Kelas</option>

                            @foreach(['X', 'XI', 'XII'] as $kelas)
                                <option value="{{ $kelas }}"
                                    {{ old('kelas', $siswa->kelas) === $kelas ? 'selected' : '' }}>
                                    {{ $kelas }}
                                </option>
                            @endforeach

                        </select>

                        @error('kelas')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- OFFERING --}}
                    <div>
                        <label for="offering" class="mb-2 block text-sm font-semibold text-slate-700">
                            Rombongan Belajar <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               id="offering"
                               name="offering"
                               value="{{ old('offering', $siswa->offering) }}"
                               placeholder="Contoh: X RPL 1"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                        @error('offering')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- STATUS VERIFIKASI --}}
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Status Verifikasi</h2>
                        <p class="text-xs text-slate-400">
                            Atur status persetujuan akun siswa
                        </p>
                    </div>
                </div>

                <label for="status_verifikasi" class="mb-2 block text-sm font-semibold text-slate-700">
                    Status Akun <span class="text-red-500">*</span>
                </label>

                <select id="status_verifikasi"
                        name="status_verifikasi"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                    <option value="PENDING"
                        {{ old('status_verifikasi', $siswa->status_verifikasi) === 'PENDING' ? 'selected' : '' }}>
                        Menunggu Verifikasi
                    </option>

                    <option value="APPROVED"
                        {{ old('status_verifikasi', $siswa->status_verifikasi) === 'APPROVED' ? 'selected' : '' }}>
                        Disetujui
                    </option>

                    <option value="REJECTED"
                        {{ old('status_verifikasi', $siswa->status_verifikasi) === 'REJECTED' ? 'selected' : '' }}>
                        Ditolak
                    </option>

                </select>

                @error('status_verifikasi')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-slate-400">
                    Siswa hanya dapat login jika status akun disetujui.
                </p>

            </div>

            {{-- ACTION --}}
            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                <a href="{{ route('administrator.siswa.show', $siswa->id) }}"
                   class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-slate-100">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                    <i class="fa-solid fa-floppy-disk mr-2"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>

{{-- PREVIEW FOTO --}}
<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (!file) return;

        const preview = document.getElementById('preview-image');
        const placeholder = document.getElementById('image-placeholder');

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
    });
</script>

@endsection
