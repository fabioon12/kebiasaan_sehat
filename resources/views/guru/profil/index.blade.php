
@extends('guru.layouts.app')

@section('title', 'Profil Saya')
@section('page-heading', 'Profil Saya')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-xl font-bold text-gray-800">
            Profil Saya
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Kelola informasi pribadi dan keamanan akun guru.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-red-700">
            <div class="flex items-center gap-2 mb-2">
                <i class="fa-solid fa-circle-exclamation"></i>
                <p class="font-semibold text-sm">Terjadi kesalahan.</p>
            </div>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Profil Utama --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="bg-gradient-to-r from-emerald-600 to-teal-500 px-6 py-8">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                {{-- Foto Profil --}}
                <div class="relative w-24 h-24 flex-shrink-0">

                    <div class="w-24 h-24 rounded-2xl bg-white/20 border-4 border-white/30 overflow-hidden flex items-center justify-center">

                        @if ($guru->image)
                            <img
                                src="{{ asset('storage/' . $guru->image) }}"
                                alt="{{ $guru->name }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <span class="text-4xl font-bold text-white">
                                {{ strtoupper(substr($guru->name, 0, 1)) }}
                            </span>
                        @endif

                    </div>

                    <div class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-user-check text-emerald-600 text-sm"></i>
                    </div>

                </div>

                <div class="flex-1 text-center sm:text-left">
                    <h3 class="text-2xl font-bold text-white">
                        {{ $guru->name }}
                    </h3>

                    <p class="text-emerald-50 text-sm mt-1">
                        {{ $guru->email }}
                    </p>

                    <div class="flex flex-wrap justify-center sm:justify-start gap-2 mt-3">

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 text-white text-xs font-semibold">
                            <i class="fa-solid fa-chalkboard-user"></i>
                            Guru
                        </span>

                        @if ($guru->mapel)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 text-white text-xs font-semibold">
                                <i class="fa-solid fa-book"></i>
                                {{ $guru->mapel }}
                            </span>
                        @endif

                    </div>
                </div>

            </div>
        </div>

        {{-- Informasi Kepegawaian --}}
        <div class="p-6">

            <h4 class="font-bold text-gray-800 mb-5">
                Informasi Kepegawaian
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-id-card text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">NIDN</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $guru->nidn ?: '-' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-address-card text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">NUPTK</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $guru->nuptk ?: '-' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-book-open text-orange-600"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Mata Pelajaran</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $guru->mapel ?: '-' }}
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- Grid Pengaturan Profil --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Form Informasi Pribadi --}}
        <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                        <i class="fa-solid fa-user-pen text-emerald-600"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-800">
                            Informasi Pribadi
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Perbarui informasi akun dan data diri Anda.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('guru.profil.update') }}" method="POST" class="p-6 space-y-5">

                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $guru->name) }}"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                        placeholder="Masukkan nama lengkap"
                    >

                    @error('name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Alamat Email <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email', $guru->email) }}"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                        placeholder="Masukkan alamat email"
                    >

                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_telepon" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        name="no_telepon"
                        id="no_telepon"
                        value="{{ old('no_telepon', $guru->no_telepon) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                        placeholder="Contoh: 081234567890"
                    >

                    @error('no_telepon')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-sm font-semibold text-gray-700 mb-2">
                        Jenis Kelamin
                    </label>

                    <select
                        name="jenis_kelamin"
                        id="jenis_kelamin"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                    >
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $guru->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $guru->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>

                    @error('jenis_kelamin')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Informasi Kepegawaian --}}
                <div class="border-t border-gray-100 pt-5">
                    <h4 class="font-semibold text-gray-800 mb-4">
                        Informasi Kepegawaian
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label for="nidn" class="block text-sm font-semibold text-gray-700 mb-2">
                                NIDN
                            </label>

                            <input
                                type="text"
                                name="nidn"
                                id="nidn"
                                value="{{ old('nidn', $guru->nidn) }}"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                                placeholder="Masukkan NIDN"
                            >

                            @error('nidn')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nuptk" class="block text-sm font-semibold text-gray-700 mb-2">
                                NUPTK
                            </label>

                            <input
                                type="text"
                                name="nuptk"
                                id="nuptk"
                                value="{{ old('nuptk', $guru->nuptk) }}"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                                placeholder="Masukkan NUPTK"
                            >

                            @error('nuptk')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="mt-5">
                        <label for="mapel" class="block text-sm font-semibold text-gray-700 mb-2">
                            Mata Pelajaran
                        </label>

                        <input
                            type="text"
                            name="mapel"
                            id="mapel"
                            value="{{ old('mapel', $guru->mapel) }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                            placeholder="Contoh: Matematika"
                        >

                        @error('mapel')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end pt-3">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition shadow-sm"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

        {{-- Panel Samping --}}
        <div class="space-y-6">

            {{-- Ganti Foto --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">
                        Foto Profil
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Perbarui foto akun Anda.
                    </p>
                </div>

                <form
                    action="{{ route('guru.profil.foto.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="p-5"
                >

                    @csrf
                    @method('PUT')

                    <div class="flex justify-center mb-4">

                        <div class="w-28 h-28 rounded-2xl bg-emerald-50 overflow-hidden flex items-center justify-center">

                            @if ($guru->image)
                                <img
                                    id="previewFoto"
                                    src="{{ asset('storage/' . $guru->image) }}"
                                    alt="Foto profil"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <div id="placeholderFoto" class="w-full h-full flex items-center justify-center">
                                    <span class="text-4xl font-bold text-emerald-600">
                                        {{ strtoupper(substr($guru->name, 0, 1)) }}
                                    </span>
                                </div>

                                <img
                                    id="previewFoto"
                                    src=""
                                    alt="Preview foto"
                                    class="hidden w-full h-full object-cover"
                                >
                            @endif

                        </div>

                    </div>

                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                        Pilih Foto Baru
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        accept="image/jpeg,image/png,image/webp"
                        required
                        class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-semibold hover:file:bg-emerald-100"
                    >

                    <p class="text-xs text-gray-400 mt-2">
                        JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>

                    @error('image')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <button
                        type="submit"
                        class="w-full mt-5 inline-flex items-center justify-center gap-2 px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition"
                    >
                        <i class="fa-solid fa-camera"></i>
                        Perbarui Foto
                    </button>

                </form>

            </div>

            {{-- Ganti Password --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">
                        Keamanan Akun
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Ubah password untuk menjaga keamanan akun.
                    </p>
                </div>

                <form
                    action="{{ route('guru.profil.password.update') }}"
                    method="POST"
                    class="p-5 space-y-4"
                >

                    @csrf
                    @method('PUT')

                    <div>
                        <label for="password_lama" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password Lama
                        </label>

                        <input
                            type="password"
                            name="password_lama"
                            id="password_lama"
                            required
                            autocomplete="current-password"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                            placeholder="Masukkan password lama"
                        >

                        @error('password_lama')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_baru" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_baru"
                            id="password_baru"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                            placeholder="Minimal 8 karakter"
                        >

                        @error('password_baru')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_baru_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_baru_confirmation"
                            id="password_baru_confirmation"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                            placeholder="Ulangi password baru"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-gray-800 hover:bg-gray-900 text-white rounded-xl text-sm font-semibold transition"
                    >
                        <i class="fa-solid fa-lock"></i>
                        Ubah Password
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputFoto = document.getElementById('image');
        const previewFoto = document.getElementById('previewFoto');
        const placeholderFoto = document.getElementById('placeholderFoto');

        if (inputFoto && previewFoto) {
            inputFoto.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (file) {
                    previewFoto.src = URL.createObjectURL(file);
                    previewFoto.classList.remove('hidden');

                    if (placeholderFoto) {
                        placeholderFoto.classList.add('hidden');
                    }
                }
            });
        }
    });
</script>
@endpush
