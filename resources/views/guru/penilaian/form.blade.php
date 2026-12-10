
@extends('guru.layouts.app')

@section('title', 'Form Penilaian Siswa')

@section('page-heading', 'Form Penilaian Siswa')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Form Penilaian Siswa
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Berikan evaluasi dan umpan balik terhadap aktivitas harian siswa.
            </p>
        </div>

        <a href="{{ route('guru.penilaian.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl text-sm font-medium transition">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- Identitas Siswa --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="bg-gradient-to-r from-emerald-600 to-teal-500 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                    <i class="fa-solid fa-user-graduate text-white text-lg"></i>
                </div>

                <div>
                    <h3 class="text-white font-bold text-lg">
                        Informasi Siswa
                    </h3>
                    <p class="text-emerald-50 text-sm">
                        Identitas pemilik laporan aktivitas
                    </p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="flex flex-col md:flex-row gap-6">

                {{-- Foto --}}
                <div class="flex justify-center md:justify-start">
                    <div class="w-24 h-24 rounded-2xl bg-emerald-100 overflow-hidden flex items-center justify-center">
                        @if ($laporan->student && $laporan->student->image)
                            <img
                                src="{{ asset('storage/' . $laporan->student->image) }}"
                                alt="{{ $laporan->student->name }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <span class="text-3xl font-bold text-emerald-700">
                                {{ strtoupper(substr($laporan->student->name ?? 'S', 0, 1)) }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Data Siswa --}}
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Nama Lengkap</p>
                        <p class="font-semibold text-gray-800">
                            {{ $laporan->student->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-1">NISN</p>
                        <p class="font-semibold text-gray-800">
                            {{ $laporan->student->nisn ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Kelas</p>
                        <p class="font-semibold text-gray-800">
                            {{ $laporan->student->kelas ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Jurusan</p>
                        <p class="font-semibold text-gray-800">
                            {{ $laporan->student->jurusan ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Tanggal Laporan</p>
                        <p class="font-semibold text-gray-800">
                            {{ $laporan->report_date
                                ? \Carbon\Carbon::parse($laporan->report_date)->translatedFormat('d F Y')
                                : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Status Laporan</p>

                        @if ($laporan->status === 'SUBMITTED')
                            <span class="inline-flex px-3 py-1 bg-orange-50 text-orange-700 rounded-full text-xs font-semibold">
                                Menunggu Penilaian
                            </span>
                        @else
                            <span class="inline-flex px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold">
                                Sudah Dinilai
                            </span>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Aktivitas --}}
    @php
        $totalKebiasaan = $laporan->entries->count();

        $kebiasaanSelesai = $laporan->entries
            ->where('is_completed', true)
            ->count();

        $persentase = $totalKebiasaan > 0
            ? round(($kebiasaanSelesai / $totalKebiasaan) * 100)
            : 0;
    @endphp

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
            <div>
                <h3 class="font-bold text-gray-800 text-lg">
                    Ringkasan Aktivitas
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Progres pelaksanaan 7 kebiasaan harian.
                </p>
            </div>

            <div class="text-right">
                <p class="text-3xl font-bold text-emerald-600">
                    {{ $persentase }}%
                </p>
                <p class="text-xs text-gray-500">
                    Tingkat penyelesaian
                </p>
            </div>
        </div>

        <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
            <div
                class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full"
                style="width: {{ $persentase }}%">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-5">

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">Total Kebiasaan</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">
                    {{ $totalKebiasaan }}
                </p>
            </div>

            <div class="bg-emerald-50 rounded-xl p-4">
                <p class="text-sm text-emerald-700">Sudah Dilakukan</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">
                    {{ $kebiasaanSelesai }}
                </p>
            </div>

            <div class="bg-red-50 rounded-xl p-4">
                <p class="text-sm text-red-600">Belum Dilakukan</p>
                <p class="text-2xl font-bold text-red-600 mt-1">
                    {{ max(0, $totalKebiasaan - $kebiasaanSelesai) }}
                </p>
            </div>

        </div>

    </div>

    {{-- Rincian Kebiasaan --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100">
            <h3 class="font-bold text-gray-800 text-lg">
                Rincian 7 Kebiasaan
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Periksa aktivitas yang telah dilaporkan siswa sebelum memberikan penilaian.
            </p>
        </div>

        <div class="p-6 space-y-4">

            @forelse ($laporan->entries->sortBy(fn($entry) => $entry->habit->sort_order ?? 999) as $entry)

                <div class="border border-gray-100 rounded-xl p-4">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                                <i class="{{ $entry->habit->icon ?? 'fa-solid fa-star' }} text-emerald-600"></i>
                            </div>

                            <div>
                                <h4 class="font-semibold text-gray-800">
                                    {{ $entry->habit->name ?? 'Kebiasaan tidak ditemukan' }}
                                </h4>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $entry->habit->description ?? '' }}
                                </p>
                            </div>
                        </div>

                        @if ($entry->is_completed)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold">
                                <i class="fa-solid fa-circle-check"></i>
                                Sudah Dilakukan
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-600 rounded-full text-xs font-semibold">
                                <i class="fa-solid fa-circle-xmark"></i>
                                Belum Dilakukan
                            </span>
                        @endif

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">

                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500 mb-1">Waktu Aktivitas</p>
                            <p class="text-sm font-medium text-gray-800">
                                {{ $entry->activity_time
                                    ? \Carbon\Carbon::parse($entry->activity_time)->format('H:i')
                                    : '-' }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500 mb-1">Catatan Siswa</p>
                            <p class="text-sm text-gray-700 whitespace-pre-line">
                                {{ $entry->notes ?: 'Tidak ada catatan.' }}
                            </p>
                        </div>

                    </div>

                    {{-- Bukti Kegiatan --}}
                    <div class="mt-4">

                        <p class="text-xs text-gray-500 mb-2">
                            Bukti Kegiatan
                        </p>

                        @if ($entry->evidence)

                            @php
                                $extension = strtolower(pathinfo($entry->evidence, PATHINFO_EXTENSION));
                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp']);
                            @endphp

                            @if ($isImage)

                                <a
                                    href="{{ asset('storage/' . $entry->evidence) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block"
                                >
                                    <img
                                        src="{{ asset('storage/' . $entry->evidence) }}"
                                        alt="Bukti kegiatan"
                                        class="w-full max-w-xs h-40 object-cover rounded-xl border border-gray-200"
                                    >
                                </a>

                            @else

                                <a
                                    href="{{ asset('storage/' . $entry->evidence) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-sm font-medium"
                                >
                                    <i class="fa-solid fa-file-arrow-down"></i>
                                    Lihat Bukti Kegiatan
                                </a>

                            @endif

                        @else

                            <p class="text-sm text-gray-400 italic">
                                Tidak ada bukti kegiatan.
                            </p>

                        @endif

                    </div>

                </div>

            @empty

                <div class="py-10 text-center">
                    <i class="fa-solid fa-clipboard-list text-gray-300 text-3xl mb-3"></i>
                    <p class="text-sm text-gray-500">
                        Belum ada rincian kebiasaan yang diisi siswa.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    {{-- Catatan Umum --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fa-solid fa-comment-dots text-blue-600"></i>
            </div>

            <div>
                <h3 class="font-bold text-gray-800">
                    Catatan Umum Siswa
                </h3>
                <p class="text-xs text-gray-500">
                    Catatan tambahan pada laporan harian.
                </p>
            </div>
        </div>

        <div class="bg-gray-50 rounded-xl p-4">
            <p class="text-sm text-gray-700 whitespace-pre-line">
                {{ $laporan->general_notes ?: 'Siswa tidak memberikan catatan umum.' }}
            </p>
        </div>

    </div>

    {{-- Form Penilaian --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i class="fa-solid fa-clipboard-check text-emerald-600 text-lg"></i>
                </div>

                <div>
                    <h3 class="font-bold text-gray-800 text-lg">
                        Form Evaluasi Guru
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Pilih hasil evaluasi dan berikan umpan balik kepada siswa.
                    </p>
                </div>
            </div>
        </div>

        <form
            action="{{ route('guru.penilaian.store', ['id' => $laporan->id]) }}"
            method="POST"
            class="p-6 space-y-6"
        >

            @csrf

            {{-- Pilihan Evaluasi --}}
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-3">
                    Hasil Evaluasi
                    <span class="text-red-500">*</span>
                </label>

                <p class="text-sm text-gray-500 mb-4">
                    Pilih evaluasi yang paling sesuai dengan perkembangan kebiasaan siswa.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    {{-- Baik --}}
                    <label class="relative cursor-pointer">
                        <input
                            type="radio"
                            name="evaluation"
                            value="BAIK"
                            class="peer sr-only"
                            {{ old('evaluation', $laporan->review->evaluation ?? '') === 'BAIK' ? 'checked' : '' }}
                            required
                        >

                        <div class="h-full border-2 border-gray-200 rounded-2xl p-5 transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-emerald-300">

                            <div class="flex items-center justify-between mb-3">
                                <div class="w-11 h-11 rounded-xl bg-emerald-100 flex items-center justify-center">
                                    <i class="fa-solid fa-star text-emerald-600 text-lg"></i>
                                </div>

                                <i class="fa-solid fa-circle-check text-emerald-600 opacity-0 peer-checked:opacity-100"></i>
                            </div>

                            <h4 class="font-bold text-emerald-700">
                                Baik
                            </h4>

                            <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                                Siswa telah menunjukkan pelaksanaan kebiasaan yang baik dan konsisten.
                            </p>

                        </div>
                    </label>

                    {{-- Cukup --}}
                    <label class="relative cursor-pointer">
                        <input
                            type="radio"
                            name="evaluation"
                            value="CUKUP"
                            class="peer sr-only"
                            {{ old('evaluation', $laporan->review->evaluation ?? '') === 'CUKUP' ? 'checked' : '' }}
                        >

                        <div class="h-full border-2 border-gray-200 rounded-2xl p-5 transition peer-checked:border-yellow-500 peer-checked:bg-yellow-50 hover:border-yellow-300">

                            <div class="w-11 h-11 rounded-xl bg-yellow-100 flex items-center justify-center mb-3">
                                <i class="fa-solid fa-thumbs-up text-yellow-600 text-lg"></i>
                            </div>

                            <h4 class="font-bold text-yellow-700">
                                Cukup
                            </h4>

                            <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                                Siswa telah menjalankan sebagian kebiasaan, tetapi masih perlu peningkatan.
                            </p>

                        </div>
                    </label>

                    {{-- Perlu Pendampingan --}}
                    <label class="relative cursor-pointer">
                        <input
                            type="radio"
                            name="evaluation"
                            value="PERLU_PENDAMPINGAN"
                            class="peer sr-only"
                            {{ old('evaluation', $laporan->review->evaluation ?? '') === 'PERLU_PENDAMPINGAN' ? 'checked' : '' }}
                        >

                        <div class="h-full border-2 border-gray-200 rounded-2xl p-5 transition peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300">

                            <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center mb-3">
                                <i class="fa-solid fa-hand-holding-heart text-red-600 text-lg"></i>
                            </div>

                            <h4 class="font-bold text-red-700">
                                Perlu Pendampingan
                            </h4>

                            <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                                Siswa membutuhkan perhatian dan pendampingan lebih lanjut.
                            </p>

                        </div>
                    </label>

                </div>

                @error('evaluation')
                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Umpan Balik --}}
            <div>
                <label for="feedback" class="block text-sm font-semibold text-gray-800 mb-2">
                    Umpan Balik Guru
                    <span class="text-red-500">*</span>
                </label>

                <p class="text-sm text-gray-500 mb-3">
                    Berikan apresiasi, saran, atau arahan agar siswa dapat mengembangkan kebiasaan positif.
                </p>

                <textarea
                    name="feedback"
                    id="feedback"
                    rows="5"
                    maxlength="2000"
                    required
                    placeholder="Tuliskan evaluasi dan saran untuk siswa..."
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none resize-y"
                >{{ old('feedback', $laporan->review->feedback ?? '') }}</textarea>

                @error('feedback')
                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>
                @enderror

                <p class="text-xs text-gray-400 mt-2">
                    Maksimal 2.000 karakter.
                </p>
            </div>

            {{-- Informasi --}}
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3">
                <i class="fa-solid fa-circle-info text-blue-600 mt-0.5"></i>

                <div>
                    <p class="text-sm font-semibold text-blue-800">
                        Informasi Penilaian
                    </p>

                    <p class="text-xs text-blue-700 mt-1 leading-relaxed">
                        Setelah penilaian disimpan, status laporan akan berubah menjadi
                        <strong>Sudah Diperiksa</strong>. Penilaian yang sudah tersimpan masih dapat diperbarui.
                    </p>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">

                <a
                    href="{{ route('guru.penilaian.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 border border-gray-200 hover:bg-gray-50 text-gray-600 rounded-xl text-sm font-semibold transition"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold shadow-sm transition"
                >
                    <i class="fa-solid fa-floppy-disk"></i>

                    {{ $laporan->review ? 'Perbarui Penilaian' : 'Simpan Penilaian' }}
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
