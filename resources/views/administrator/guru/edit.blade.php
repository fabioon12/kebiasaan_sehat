
@extends('administrator.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">

    {{-- HEADER --}}
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('administrator.guru.index') }}"
                   class="hover:text-emerald-600">Data Guru</a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <a href="{{ route('administrator.guru.show', $guru->id) }}"
                   class="hover:text-emerald-600">Detail Guru</a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="font-semibold text-slate-700">Edit</span>
            </div>

            <h1 class="text-2xl font-extrabold text-slate-800 sm:text-3xl">
                Edit Data Guru
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui informasi profil dan akun guru.
            </p>
        </div>

        <a href="{{ route('administrator.guru.show', $guru->id) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-100">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- FORM --}}
    <form action="{{ route('administrator.guru.update', $guru->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- KOLOM KIRI --}}
            <div class="space-y-6 lg:col-span-2">

                {{-- IDENTITAS GURU --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-800">
                                Informasi Pribadi
                            </h3>
                            <p class="text-xs text-slate-500">
                                Informasi identitas guru
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">

                        {{-- NAMA --}}
                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $guru->name) }}"
                                   placeholder="Masukkan nama lengkap"
                                   required
                                   class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">

                            @error('name')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $guru->email) }}"
                                   placeholder="nama@email.com"
                                   required
                                   class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">

                            @error('email')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- NIP --}}
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                NIDN
                            </label>
                            <input type="text"
                                   name="nidn"
                                   value="{{ old('nidn', $guru->nidn) }}"
                                   placeholder="Masukkan NIDN"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">

                            @error('nidn')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- NUPTK --}}
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                NUPTK
                            </label>
                            <input type="text"
                                   name="nuptk"
                                   value="{{ old('nuptk', $guru->nuptk) }}"
                                   placeholder="Masukkan NUPTK"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">

                            @error('nuptk')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- JENIS KELAMIN --}}
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Jenis Kelamin
                            </label>
                            <select name="jenis_kelamin"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>

                            @error('jenis_kelamin')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- NOMOR TELEPON --}}
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Nomor Telepon
                            </label>
                            <input type="text"
                                   name="no_telepon"
                                   value="{{ old('no_telepon', $guru->no_telepon) }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">

                            @error('no_telepon')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- FOTO PROFIL --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <i class="fa-solid fa-image"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-800">
                                Foto Profil
                            </h3>
                            <p class="text-xs text-slate-500">
                                Perbarui foto profil guru
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-6 p-6 sm:flex-row sm:items-center">

                        <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                            <img id="previewImage"
                                 src="{{ $guru->image ? asset('storage/' . $guru->image) : '' }}"
                                 class="{{ $guru->image ? '' : 'hidden' }} h-full w-full object-cover">

                            <div id="placeholderImage"
                                 class="{{ $guru->image ? 'hidden' : '' }} text-center">
                                <i class="fa-solid fa-user-tie text-3xl text-slate-400"></i>
                            </div>
                        </div>

                        <div class="flex-1">
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Unggah Foto Baru
                            </label>

                            <input type="file"
                                   name="image"
                                   id="imageInput"
                                   accept="image/png,image/jpeg,image/webp"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-xs file:font-bold file:text-emerald-700">

                            <p class="mt-2 text-xs text-slate-400">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </p>

                            @error('image')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

            </div>

            {{-- KOLOM KANAN --}}
            <div class="space-y-6">

                {{-- STATUS AKUN --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-800">
                                Status Akun
                            </h3>
                            <p class="text-xs text-slate-500">
                                Pengaturan verifikasi guru
                            </p>
                        </div>
                    </div>

                    <div class="p-6">
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Status Verifikasi
                        </label>

                        <select name="status_verifikasi"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">

                            <option value="PENDING"
                                {{ old('status_verifikasi', $guru->status_verifikasi) == 'PENDING' ? 'selected' : '' }}>
                                Menunggu Verifikasi
                            </option>

                            <option value="APPROVED"
                                {{ old('status_verifikasi', $guru->status_verifikasi) == 'APPROVED' ? 'selected' : '' }}>
                                Terverifikasi
                            </option>

                            <option value="REJECTED"
                                {{ old('status_verifikasi', $guru->status_verifikasi) == 'REJECTED' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                        </select>

                        @error('status_verifikasi')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror

                        <div class="mt-4 rounded-xl bg-amber-50 p-4 text-xs leading-relaxed text-amber-700">
                            <i class="fa-solid fa-circle-info mr-1"></i>
                            Perubahan status verifikasi akan memengaruhi status akun guru sesuai aturan login yang diterapkan pada aplikasi.
                        </div>
                    </div>
                </div>

                {{-- INFORMASI AKUN --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="mb-4 font-extrabold text-slate-800">
                        Informasi Akun
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <p class="text-xs font-semibold text-slate-400">Role Pengguna</p>
                            <p class="mt-1 text-sm font-bold text-slate-800">TEACHER</p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-slate-400">Tanggal Registrasi</p>
                            <p class="mt-1 text-sm font-bold text-slate-800">
                                {{ $guru->created_at?->format('d F Y') ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ACTION BUTTON --}}
        <div class="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('administrator.guru.show', $guru->id) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-100">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

{{-- PREVIEW FOTO --}}
<script>
    document.getElementById('imageInput').addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (!file) return;

        const preview = document.getElementById('previewImage');
        const placeholder = document.getElementById('placeholderImage');

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
    });
</script>
@endsection
