
@extends('administrator.layouts.app')

@section('title', 'Detail Laporan Aktivitas')
@section('header-title', 'Detail Laporan Aktivitas')

@section('content')
<div class="space-y-6">

    {{-- BREADCRUMB DAN TOMBOL KEMBALI --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400">
                <a href="{{ route('administrator.dashboard') }}"
                   class="transition hover:text-emerald-600">
                    Dashboard
                </a>
                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                <a href="{{ route('administrator.laporan-aktivitas.index') }}"
                   class="transition hover:text-emerald-600">
                    Laporan Aktivitas
                </a>
                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                <span class="font-medium text-emerald-600">Detail</span>
            </div>

            <h2 class="mt-2 text-2xl font-bold text-gray-800">
                Detail Laporan Aktivitas
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap pencatatan 7 kebiasaan siswa.
            </p>
        </div>

        <a href="{{ route('administrator.laporan-aktivitas.index', request()->query()) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 shadow-sm transition hover:bg-gray-50">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Kembali ke Laporan
        </a>
    </div>

    {{-- STATUS LAPORAN --}}
    @php
        $statusLaporan = [
            'DRAFT' => [
                'label' => 'Draft',
                'class' => 'bg-gray-100 text-gray-600',
                'icon' => 'file-edit',
            ],
            'SUBMITTED' => [
                'label' => 'Menunggu Penilaian',
                'class' => 'bg-amber-50 text-amber-700',
                'icon' => 'clock-3',
            ],
            'REVIEWED' => [
                'label' => 'Sudah Dinilai',
                'class' => 'bg-emerald-50 text-emerald-700',
                'icon' => 'check-circle-2',
            ],
        ];

        $status = $statusLaporan[$laporan->status] ?? [
            'label' => $laporan->status,
            'class' => 'bg-gray-100 text-gray-600',
            'icon' => 'info',
        ];

        $totalAktivitas = $laporan->entries->count();
        $aktivitasSelesai = $laporan->entries
            ->where('is_completed', true)
            ->count();

        $persentase = round(($aktivitasSelesai / 7) * 100);

        $evaluasi = $laporan->review->evaluation ?? null;

        $warnaEvaluasi = [
            'BAIK' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'CUKUP' => 'bg-blue-50 text-blue-700 border-blue-200',
            'PERLU_PENDAMPINGAN' => 'bg-red-50 text-red-700 border-red-200',
        ];

        $labelEvaluasi = [
            'BAIK' => 'Baik',
            'CUKUP' => 'Cukup',
            'PERLU_PENDAMPINGAN' => 'Perlu Pendampingan',
        ];
    @endphp

    {{-- IDENTITAS SISWA --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-white p-6">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-center gap-4">
                    @if($laporan->student?->image)
                        <img
                            src="{{ asset('storage/' . $laporan->student->image) }}"
                            alt="{{ $laporan->student->name }}"
                            class="h-16 w-16 rounded-2xl border-2 border-white object-cover shadow-sm"
                        >
                    @else
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-100 text-2xl font-bold text-emerald-700">
                            {{ strtoupper(substr($laporan->student?->name ?? 'S', 0, 1)) }}
                        </div>
                    @endif

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">
                            Identitas Siswa
                        </p>
                        <h3 class="mt-1 text-xl font-bold text-gray-800">
                            {{ $laporan->student?->name ?? 'Siswa tidak ditemukan' }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            NISN: {{ $laporan->student?->nisn ?? '-' }}
                        </p>
                    </div>
                </div>

                <div>
                    <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold {{ $status['class'] }}">
                        <i data-lucide="{{ $status['icon'] }}" class="h-4 w-4"></i>
                        {{ $status['label'] }}
                    </span>
                </div>

            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 lg:grid-cols-4">

            <div>
                <p class="text-xs font-medium text-gray-400">Kelas</p>
                <p class="mt-2 font-semibold text-gray-800">
                    {{ $laporan->student?->kelas ?? '-' }}
                    @if($laporan->student?->jurusan)
                        - {{ $laporan->student->jurusan }}
                    @endif
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Tanggal Laporan</p>
                <p class="mt-2 font-semibold text-gray-800">
                    {{ $laporan->report_date?->translatedFormat('d F Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Waktu Pengiriman</p>
                <p class="mt-2 font-semibold text-gray-800">
                    {{ $laporan->submitted_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400">Guru Pembimbing</p>
                <p class="mt-2 font-semibold text-gray-800">
                    {{ $laporan->student?->guruPembimbing?->name ?? '-' }}
                </p>
            </div>

        </div>
    </div>

    {{-- RINGKASAN AKTIVITAS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Kebiasaan Tercatat</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $totalAktivitas }}/7
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                    <i data-lucide="list-checks" class="h-6 w-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Aktivitas Selesai</p>
                    <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                        {{ $aktivitasSelesai }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
                    <i data-lucide="check-circle-2" class="h-6 w-6 text-emerald-600"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Progres Kebiasaan</p>
                    <h3 class="mt-2 text-3xl font-bold text-indigo-600">
                        {{ $persentase }}%
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50">
                    <i data-lucide="chart-no-axes-column-increasing" class="h-6 w-6 text-indigo-600"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- PROGRES KESELURUHAN --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-gray-800">
                    Progres 7 Kebiasaan
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Persentase kebiasaan yang berhasil diselesaikan siswa.
                </p>
            </div>

            <span class="text-lg font-bold text-emerald-600">
                {{ $persentase }}%
            </span>
        </div>

        <div class="mt-5 h-3 overflow-hidden rounded-full bg-gray-100">
            <div
                class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                style="width: {{ min($persentase, 100) }}%"
            ></div>
        </div>

        <div class="mt-3 flex justify-between text-xs text-gray-400">
            <span>0%</span>
            <span>Target 100%</span>
        </div>
    </div>

    {{-- RINCIAN 7 KEBIASAAN --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h3 class="font-bold text-gray-800">
                Rincian Aktivitas 7 Kebiasaan
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                Detail pencatatan masing-masing kebiasaan siswa.
            </p>
        </div>

        <div class="divide-y divide-gray-100">

            @php
                $daftarKebiasaan = \App\Models\Habit::orderBy('sort_order')->get();
                $entriBerdasarkanKebiasaan = $laporan->entries->keyBy('habit_id');
            @endphp

            @foreach($daftarKebiasaan as $habit)
                @php
                    $entry = $entriBerdasarkanKebiasaan->get($habit->id);

                    $selesai = $entry && $entry->is_completed;

                    $warnaKebiasaan = [
                        1 => ['bg-amber-50', 'text-amber-600'],
                        2 => ['bg-purple-50', 'text-purple-600'],
                        3 => ['bg-blue-50', 'text-blue-600'],
                        4 => ['bg-green-50', 'text-green-600'],
                        5 => ['bg-indigo-50', 'text-indigo-600'],
                        6 => ['bg-pink-50', 'text-pink-600'],
                        7 => ['bg-orange-50', 'text-orange-600'],
                    ];

                    $tema = $warnaKebiasaan[$habit->sort_order] ?? ['bg-gray-100', 'text-gray-600'];
                @endphp

                <div class="p-5 transition hover:bg-gray-50/50">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">

                        {{-- IKON DAN INFORMASI --}}
                        <div class="flex min-w-0 flex-1 items-start gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $tema[0] }} {{ $tema[1] }}">
                                <i data-lucide="{{ $habit->icon ?: 'activity' }}" class="h-6 w-6"></i>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                        Kebiasaan {{ $habit->sort_order }}
                                    </span>

                                    @if($selesai)
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-500">
                                            Belum Dicatat
                                        </span>
                                    @endif
                                </div>

                                <h4 class="mt-1 font-bold text-gray-800">
                                    {{ $habit->name }}
                                </h4>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $habit->description ?? 'Tidak ada deskripsi.' }}
                                </p>

                                @if($entry)
                                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

                                        <div class="rounded-xl bg-gray-50 p-3">
                                            <p class="text-xs text-gray-400">
                                                Waktu Pencatatan
                                            </p>
                                            <p class="mt-1 text-sm font-semibold text-gray-700">
                                                {{ $entry->recorded_at?->format('H:i') ?? ($entry->activity_time ? \Carbon\Carbon::parse($entry->activity_time)->format('H:i') : '-') }}
                                                WIB
                                            </p>
                                        </div>

                                        <div class="rounded-xl bg-gray-50 p-3">
                                            <p class="text-xs text-gray-400">
                                                Status Aktivitas
                                            </p>
                                            <p class="mt-1 text-sm font-semibold {{ $selesai ? 'text-emerald-600' : 'text-gray-500' }}">
                                                {{ $selesai ? 'Sudah diselesaikan' : 'Belum diselesaikan' }}
                                            </p>
                                        </div>

                                    </div>

                                    {{-- CATATAN SISWA --}}
                                    @if($entry->notes)
                                        <div class="mt-3 rounded-xl border border-gray-100 p-4">
                                            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-gray-400">
                                                Catatan Siswa
                                            </p>
                                            <p class="text-sm leading-relaxed text-gray-600">
                                                {{ $entry->notes }}
                                            </p>
                                        </div>
                                    @endif

                                    {{-- BUKTI FOTO --}}
                                    @if($entry->evidence)
                                        <div class="mt-3">
                                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                                                Bukti Aktivitas
                                            </p>
                                            <a
                                                href="{{ asset('storage/' . $entry->evidence) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-block"
                                            >
                                                <img
                                                    src="{{ asset('storage/' . $entry->evidence) }}"
                                                    alt="Bukti {{ $habit->name }}"
                                                    class="h-40 w-48 rounded-xl border border-gray-200 object-cover transition hover:opacity-90"
                                                >
                                                <span class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-emerald-600">
                                                    <i data-lucide="external-link" class="h-3 w-3"></i>
                                                    Lihat foto ukuran penuh
                                                </span>
                                            </a>
                                        </div>
                                    @endif
                                @else
                                    <p class="mt-3 text-xs text-gray-400">
                                        Siswa belum melakukan pencatatan untuk kebiasaan ini.
                                    </p>
                                @endif

                            </div>
                        </div>

                    </div>

                </div>
            @endforeach

        </div>
    </div>

    {{-- CATATAN UMUM SISWA --}}
    @if($laporan->general_notes)
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-2">
                <i data-lucide="notebook-pen" class="h-5 w-5 text-emerald-600"></i>
                <h3 class="font-bold text-gray-800">
                    Catatan Umum Siswa
                </h3>
            </div>

            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-gray-600">
                {{ $laporan->general_notes }}
            </p>
        </div>
    @endif

    {{-- PENILAIAN DAN UMPAN BALIK GURU --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <div class="flex items-center gap-2">
                <i data-lucide="message-square-text" class="h-5 w-5 text-emerald-600"></i>
                <h3 class="font-bold text-gray-800">
                    Penilaian dan Umpan Balik Guru
                </h3>
            </div>
            <p class="mt-1 text-sm text-gray-500">
                Hasil evaluasi guru pembimbing terhadap aktivitas siswa.
            </p>
        </div>

        <div class="p-5">

            @if($laporan->review)

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-3">
                        @if($laporan->review->teacher?->image)
                            <img
                                src="{{ asset('storage/' . $laporan->review->teacher->image) }}"
                                alt="{{ $laporan->review->teacher->name }}"
                                class="h-12 w-12 rounded-xl object-cover"
                            >
                        @else
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-lg font-bold text-blue-600">
                                {{ strtoupper(substr($laporan->review->teacher?->name ?? 'G', 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <p class="text-xs text-gray-400">
                                Guru Penilai
                            </p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $laporan->review->teacher?->name ?? 'Guru tidak ditemukan' }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 text-xs text-gray-400">
                            Hasil Evaluasi
                        </p>

                        <span class="inline-flex rounded-full border px-4 py-2 text-sm font-semibold {{ $warnaEvaluasi[$evaluasi] ?? 'border-gray-200 bg-gray-50 text-gray-600' }}">
                            {{ $labelEvaluasi[$evaluasi] ?? ($evaluasi ? str_replace('_', ' ', $evaluasi) : 'Belum ada evaluasi') }}
                        </span>
                    </div>

                </div>

                <div class="mt-5 rounded-xl bg-gray-50 p-4">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                        Umpan Balik Guru
                    </p>

                    <p class="whitespace-pre-line text-sm leading-relaxed text-gray-600">
                        {{ $laporan->review->feedback ?: 'Guru belum memberikan catatan umpan balik.' }}
                    </p>
                </div>

                <div class="mt-4 flex items-center gap-2 text-xs text-gray-400">
                    <i data-lucide="calendar-check" class="h-4 w-4"></i>
                    Dinilai pada:
                    {{ $laporan->review->reviewed_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                </div>

            @else

                <div class="flex flex-col items-center rounded-xl border border-dashed border-amber-200 bg-amber-50 px-5 py-10 text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white">
                        <i data-lucide="clock-3" class="h-7 w-7 text-amber-500"></i>
                    </div>

                    <h4 class="mt-4 font-semibold text-amber-800">
                        Belum Ada Penilaian Guru
                    </h4>

                    <p class="mt-1 max-w-md text-sm text-amber-700">
                        Laporan aktivitas ini belum mendapatkan evaluasi
                        dan umpan balik dari guru pembimbing.
                    </p>
                </div>

            @endif

        </div>
    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="flex justify-end">
        <a href="{{ route('administrator.laporan-aktivitas.index', request()->query()) }}"
           class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Kembali ke Daftar Laporan
        </a>
    </div>

</div>
@endsection
