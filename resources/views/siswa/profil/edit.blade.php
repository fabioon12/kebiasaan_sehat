
@extends('siswa.layouts.app')

@section('title', 'Edit Profil')
@section('header-title', 'Edit Profil')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <p class="text-sm text-gray-500">
            Dashboard / Profil / Edit Profil
        </p>
        <h1 class="mt-2 text-2xl font-bold text-gray-800">
            Edit Profil Saya
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Perbarui informasi akun dan data diri kamu.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            <i data-lucide="check-circle" class="h-5 w-5"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <div class="mb-2 flex items-center gap-2 font-semibold">
                <i data-lucide="alert-circle" class="h-5 w-5"></i>
                Terdapat kesalahan pada pengisian formulir.
            </div>
            <ul class="ml-5 list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('siswa.profil.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- Foto Profil --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h2 class="font-bold text-gray-800">Foto Profil</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Gunakan foto yang jelas agar mudah dikenali.
                </p>
            </div>

            <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                <div class="h-24 w-24 shrink-0 overflow-hidden rounded-full border-4 border-emerald-50 bg-emerald-100">
                    <img
                        id="previewFoto"
                        src="{{ $siswa->image ? asset('storage/' . $siswa->image) : 'https://ui-avatars.com/api/?name=' . urlencode($siswa->name) . '&background=10b981&color=ffffff' }}"
                        alt="Foto profil"
                        class="h-full w-full object-cover"
                    >
                </div>

                <div class="w-full">
                    <label for="image"
                           class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-emerald-200 px-4 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">
                        <i data-lucide="upload" class="h-4 w-4"></i>
                        Pilih Foto
                    </label>

                    <input type="file"
                           name="image"
                           id="image"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="hidden">

                    <p class="mt-2 text-xs text-gray-500">
                        JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>

                    @error('image')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Informasi Pribadi --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="font-bold text-gray-800">Informasi Pribadi</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Pastikan data diri yang kamu masukkan sudah benar.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $siswa->name) }}"
                           required
                           class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $siswa->email) }}"
                           required
                           class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Nomor Telepon
                    </label>
                    <input type="text"
                           name="no_telepon"
                           value="{{ old('no_telepon', $siswa->no_telepon) }}"
                           placeholder="Contoh: 081234567890"
                           class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    @error('no_telepon')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Jenis Kelamin
                    </label>
                    <select name="jenis_kelamin"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki')>
                            Laki-laki
                        </option>
                        <option value="Perempuan" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan')>
                            Perempuan
                        </option>
                    </select>
                    @error('jenis_kelamin')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        NISN
                    </label>
                    <input type="text"
                           name="nisn"
                           value="{{ old('nisn', $siswa->nisn) }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    @error('nisn')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Informasi Akademik --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="font-bold text-gray-800">Informasi Akademik</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Periksa kembali informasi kelas dan jurusan kamu.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Kelas
                    </label>
                    <select name="kelas"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                        <option value="">Pilih Kelas</option>
                        @foreach(['X', 'XI', 'XII'] as $kelas)
                            <option value="{{ $kelas }}"
                                @selected(old('kelas', $siswa->kelas) == $kelas)>
                                {{ $kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Jurusan
                    </label>
                    <input type="text"
                           name="jurusan"
                           value="{{ old('jurusan', $siswa->jurusan) }}"
                           placeholder="Contoh: RPL"
                           class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    @error('jurusan')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Offering
                    </label>
                    <input type="text"
                           name="offering"
                           value="{{ old('offering', $siswa->offering) }}"
                           placeholder="Contoh: A"
                           class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    @error('offering')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Ganti Password --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="font-bold text-gray-800">Ganti Password</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kosongkan bagian ini jika kamu tidak ingin mengganti password.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Password Saat Ini
                    </label>
                    <input type="password"
                           name="current_password"
                           autocomplete="current-password"
                           placeholder="Masukkan password saat ini"
                           class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    @error('current_password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Password Baru
                    </label>
                    <input type="password"
                           name="password"
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           autocomplete="new-password"
                           placeholder="Ulangi password baru"
                           class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                </div>

            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('siswa.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                <i data-lucide="save" class="h-4 w-4"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
    const inputFoto = document.getElementById('image');
    const previewFoto = document.getElementById('previewFoto');

    inputFoto?.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            previewFoto.src = URL.createObjectURL(file);
        }
    });

    if (window.lucide) {
        lucide.createIcons();
    }
</script>
@endsection
