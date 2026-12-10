
@extends('guru.layouts.app')

@section('title', 'Detail Aktivitas Siswa')

@section('page-heading', 'Detail Aktivitas Siswa')

@section('content')

<div class="space-y-6">

    {{-- Header dan Tombol Kembali --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Detail Aktivitas Siswa
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi lengkap laporan harian 7 kebiasaan siswa.
            </p>
        </div>

        <a href="{{ route('guru.aktivitas.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl text-sm font-medium transition">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Aktivitas Siswa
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

                {{-- Foto Siswa --}}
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
                        <p class="text-xs text-gray-400 mb-1">Email</p>
                        <p class="font-semibold text-gray-800 break-all">
                            {{ $laporan->student->email ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Nomor Telepon</p>
                        <p class="font-semibold text-gray-800">
                            {{ $laporan->student->no_telepon ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Laporan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        {{-- Tanggal --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-calendar-days text-blue-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Tanggal Laporan</p>
                    <p class="font-semibold text-gray-800 mt-1">
                        {{ $laporan->report_date
                            ? \Carbon\Carbon::parse($laporan->report_date)->translatedFormat('d F Y')
                            : '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Status --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center">
                    <i class="fa-solid fa-clipboard-check text-orange-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Status Laporan</p>
                    <div class="mt-1">
                        @if ($laporan->status === 'DRAFT')
                            <span class="text-yellow-700 font-semibold text-sm">Draft</span>
                        @elseif ($laporan->status === 'SUBMITTED')
                            <span class="text-orange-600 font-semibold text-sm">Menunggu Pemeriksaan</span>
                        @elseif ($laporan->status === 'REVIEWED')
                            <span class="text-green-600 font-semibold text-sm">Sudah Diperiksa</span>
                        @else
                            <span class="text-gray-600 font-semibold text-sm">{{ $laporan->status }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Waktu Pengiriman --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center">
                    <i class="fa-solid fa-paper-plane text-purple-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Waktu Pengiriman</p>
                    <p class="font-semibold text-gray-800 mt-1">
                        {{ $laporan->submitted_at
                            ? $laporan->submitted_at->translatedFormat('d F Y, H:i')
                            : 'Belum dikirim' }}
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- Ringkasan Progres --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
            <div>
                <h3 class="font-bold text-gray-800 text-lg">
                    Ringkasan 7 Kebiasaan
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Progres penyelesaian kebiasaan harian siswa.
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
                class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full transition-all"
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

    {{-- Detail 7 Kebiasaan --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100">
            <h3 class="font-bold text-gray-800 text-lg">
                Rincian Aktivitas 7 Kebiasaan
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Detail kegiatan yang dilaporkan oleh siswa.
            </p>
        </div>

        <div class="p-6 space-y-4">

            @forelse ($laporan->entries->sortBy(fn($entry) => $entry->habit->sort_order ?? 999) as $entry)

                <div class="border border-gray-100 rounded-2xl p-5 hover:border-emerald-200 transition">

                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">

                        <div class="flex items-start gap-3">
                            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                                <i class="{{ $entry->habit->icon ?? 'fa-solid fa-star' }} text-emerald-600 text-lg"></i>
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

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">

                        {{-- Waktu Aktivitas --}}
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 mb-2">
                                <i class="fa-regular fa-clock mr-1"></i>
                                Waktu Aktivitas
                            </p>
                            <p class="text-sm font-medium text-gray-800">
                                {{ $entry->activity_time
                                    ? \Carbon\Carbon::parse($entry->activity_time)->format('H:i')
                                    : '-' }}
                            </p>
                        </div>

                        {{-- Catatan --}}
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 mb-2">
                                <i class="fa-regular fa-note-sticky mr-1"></i>
                                Catatan Siswa
                            </p>
                            <p class="text-sm text-gray-700 whitespace-pre-line">
                                {{ $entry->notes ?: 'Tidak ada catatan.' }}
                            </p>
                        </div>

                    </div>

                    {{-- Bukti Kegiatan --}}
                    <div class="mt-4">
                        <p class="text-xs text-gray-500 mb-3">
                            <i class="fa-solid fa-paperclip mr-1"></i>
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
                                        class="w-full max-w-xs h-48 object-cover rounded-xl border border-gray-200 hover:opacity-90 transition"
                                    >
                                </a>
                            @else
                                <a
                                    href="{{ asset('storage/' . $entry->evidence) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-4 py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl text-sm font-medium transition"
                                >
                                    <i class="fa-solid fa-file-arrow-down"></i>
                                    Lihat / Unduh Bukti
                                </a>
                            @endif
                        @else
                            <p class="text-sm text-gray-400 italic">
                                Tidak ada bukti kegiatan yang dilampirkan.
                            </p>
                        @endif
                    </div>

                </div>

            @empty

                <div class="py-12 text-center">
                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-clipboard-list text-gray-400 text-2xl"></i>
                    </div>

                    <h4 class="font-semibold text-gray-700">
                        Belum Ada Rincian Kebiasaan
                    </h4>

                    <p class="text-sm text-gray-500 mt-2">
                        Siswa belum mengisi rincian kebiasaan untuk laporan ini.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    {{-- Catatan Umum Siswa --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fa-solid fa-comment-dots text-blue-600"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">
                    Catatan Umum Siswa
                </h3>
                <p class="text-xs text-gray-500">
                    Catatan tambahan untuk laporan harian.
                </p>
            </div>
        </div>

        <div class="bg-gray-50 rounded-xl p-4">
            <p class="text-sm text-gray-700 whitespace-pre-line">
                {{ $laporan->general_notes ?: 'Siswa tidak memberikan catatan umum.' }}
            </p>
        </div>
    </div>

    {{-- Evaluasi Guru --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center">
                    <i class="fa-solid fa-chalkboard-user text-purple-600 text-lg"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">
                        Evaluasi Guru Pembimbing
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Hasil penilaian dan umpan balik terhadap laporan siswa.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-6">

            @if ($laporan->review)

                <div class="space-y-5">

                    <div>
                        <p class="text-xs text-gray-500 mb-2">
                            Hasil Evaluasi
                        </p>

                        @if ($laporan->review->evaluation === 'BAIK')
                            <span class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-semibold">
                                <i class="fa-solid fa-star"></i>
                                Baik
                            </span>
                        @elseif ($laporan->review->evaluation === 'CUKUP')
                            <span class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-50 text-yellow-700 rounded-xl text-sm font-semibold">
                                <i class="fa-solid fa-thumbs-up"></i>
                                Cukup
                            </span>
                        @elseif ($laporan->review->evaluation === 'PERLU_PENDAMPINGAN')
                            <span class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-red-700 rounded-xl text-sm font-semibold">
                                <i class="fa-solid fa-hand-holding-heart"></i>
                                Perlu Pendampingan
                            </span>
                        @else
                            <span class="text-sm text-gray-600">
                                {{ $laporan->review->evaluation ?? '-' }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-2">
                            Umpan Balik Guru
                        </p>

                        <div class="bg-purple-50 rounded-xl p-4">
                            <p class="text-sm text-gray-700 whitespace-pre-line">
                                {{ $laporan->review->feedback ?: 'Tidak ada umpan balik.' }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-1">
                            Tanggal Evaluasi
                        </p>
                        <p class="text-sm font-medium text-gray-800">
                            {{ $laporan->review->reviewed_at
                                ? $laporan->review->reviewed_at->translatedFormat('d F Y, H:i')
                                : '-' }}
                        </p>
                    </div>

                </div>

            @else

                <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5 flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-yellow-600 mt-0.5"></i>
                    <div>
                        <p class="font-semibold text-yellow-800 text-sm">
                            Belum Ada Evaluasi
                        </p>
                        <p class="text-sm text-yellow-700 mt-1">
                            Laporan ini belum mendapatkan penilaian dari guru pembimbing.
                        </p>
                    </div>
                </div>

            @endif

        </div>
    </div>

</div>

@endsection
