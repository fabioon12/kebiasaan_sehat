
@extends('siswa.layouts.app')

@section('title', 'Aktivitas Harian')
@section('header-title', 'Aktivitas Harian Saya')

@section('content')

@php
    $now = $waktuSekarang ?? now();
    $totalKebiasaan = $kebiasaan->count();

    $jumlahSelesai = $entri->filter(function ($entry) {
        return $entry->recorded_at !== null;
    })->count();

    $persentase = $totalKebiasaan > 0
        ? round(($jumlahSelesai / $totalKebiasaan) * 100)
        : 0;

    $colors = [
        'bangun-pagi' => [
            'bg' => 'bg-orange-50',
            'text' => 'text-orange-600',
            'border' => 'border-orange-100',
            'icon' => 'bg-orange-100',
        ],
        'beribadah' => [
            'bg' => 'bg-violet-50',
            'text' => 'text-violet-600',
            'border' => 'border-violet-100',
            'icon' => 'bg-violet-100',
        ],
        'berolahraga' => [
            'bg' => 'bg-blue-50',
            'text' => 'text-blue-600',
            'border' => 'border-blue-100',
            'icon' => 'bg-blue-100',
        ],
        'makan-sehat-dan-bergizi' => [
            'bg' => 'bg-green-50',
            'text' => 'text-green-600',
            'border' => 'border-green-100',
            'icon' => 'bg-green-100',
        ],
        'gemar-belajar' => [
            'bg' => 'bg-indigo-50',
            'text' => 'text-indigo-600',
            'border' => 'border-indigo-100',
            'icon' => 'bg-indigo-100',
        ],
        'bermasyarakat' => [
            'bg' => 'bg-pink-50',
            'text' => 'text-pink-600',
            'border' => 'border-pink-100',
            'icon' => 'bg-pink-100',
        ],
        'tidur-cepat' => [
            'bg' => 'bg-sky-50',
            'text' => 'text-sky-600',
            'border' => 'border-sky-100',
            'icon' => 'bg-sky-100',
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400">
                <a href="{{ route('siswa.dashboard') }}"
                   class="transition hover:text-emerald-600">
                    Dashboard
                </a>

                <i data-lucide="chevron-right" class="h-4 w-4"></i>

                <span class="font-medium text-emerald-600">
                    Aktivitas Harian
                </span>
            </div>

            <h2 class="mt-2 text-2xl font-bold text-gray-800">
                Aktivitas Harian Saya
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Catat tujuh kebiasaan baikmu secara langsung saat melakukannya.
            </p>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-gray-100 bg-white px-4 py-3 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50">
                <i data-lucide="calendar-days" class="h-5 w-5 text-emerald-600"></i>
            </div>

            <div>
                <p class="text-xs text-gray-400">Hari dan tanggal</p>
                <p class="text-sm font-bold text-gray-700">
                    {{ $now->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </div>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">
            <i data-lucide="check-circle" class="mt-0.5 h-5 w-5 shrink-0"></i>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <div class="flex items-center gap-2 font-semibold">
                <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                Pencatatan belum berhasil.
            </div>

            <ul class="mt-2 list-inside list-disc text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- JAM SERVER --}}
    <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 p-5 text-white shadow-sm sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="flex items-center gap-2 text-sm text-emerald-100">
                    <i data-lucide="clock" class="h-4 w-4"></i>
                    Waktu pencatatan sistem
                </div>

                <div class="mt-2 text-3xl font-bold tracking-wide">
                    {{ $now->format('H:i') }}
                    <span class="text-sm font-medium text-emerald-100">WIB</span>
                </div>

                <p class="mt-1 text-xs text-emerald-100">
                    Waktu resmi menggunakan waktu server aplikasi.
                </p>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-white/10 p-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                    <i data-lucide="award" class="h-6 w-6"></i>
                </div>

                <div>
                    <p class="text-xs text-emerald-100">Kebiasaan tercatat</p>
                    <p class="text-2xl font-bold">
                        {{ $jumlahSelesai }}/{{ $totalKebiasaan }}
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- PROGRESS --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6">

        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-gray-800">
                    Progres Kebiasaan Hari Ini
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $jumlahSelesai }} dari {{ $totalKebiasaan }} kebiasaan berhasil dicatat.
                </p>
            </div>

            <span class="text-xl font-bold text-emerald-600">
                {{ $persentase }}%
            </span>
        </div>

        <div class="mt-4 h-3 overflow-hidden rounded-full bg-gray-100">
            <div class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                 style="width: {{ $persentase }}%">
            </div>
        </div>

        <div class="mt-3 flex items-center justify-between text-xs text-gray-400">
            <span>Mulai dari kebiasaan kecil</span>
            <span>Terus semangat!</span>
        </div>

    </div>

    {{-- INFORMASI --}}
    <div class="flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4">
        <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600"></i>

        <div>
            <h4 class="text-sm font-bold text-blue-800">
                Perhatikan waktu pencatatan
            </h4>

            <p class="mt-1 text-xs leading-relaxed text-blue-700">
                Setiap kebiasaan memiliki jadwal pencatatan tersendiri.
                Catat aktivitas saat kamu benar-benar melakukannya.
                Setelah batas waktu berakhir, aktivitas tidak dapat dicatat lagi.
            </p>
        </div>
    </div>

    {{-- DAFTAR KEBIASAAN --}}
    <div class="space-y-4">

        <div>
            <h3 class="text-lg font-bold text-gray-800">
                Tujuh Kebiasaan Anak Indonesia Hebat
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Pilih kebiasaan yang sedang kamu lakukan untuk mencatat aktivitas.
            </p>
        </div>

        @forelse($kebiasaan as $habit)

            @php
                $entry = $entri->get($habit->id);

                $color = $colors[$habit->slug] ?? [
                    'bg' => 'bg-emerald-50',
                    'text' => 'text-emerald-600',
                    'border' => 'border-emerald-100',
                    'icon' => 'bg-emerald-100',
                ];

                $startTime = $habit->start_time
                    ? \Carbon\Carbon::parse($habit->start_time)->format('H:i:s')
                    : null;

                $endTime = $habit->end_time
                    ? \Carbon\Carbon::parse($habit->end_time)->format('H:i:s')
                    : null;

                $currentTime = $now->format('H:i:s');

                $isRecorded = $entry && $entry->recorded_at !== null;

                $isAvailable = $startTime
                    && $endTime
                    && $currentTime >= $startTime
                    && $currentTime < $endTime;

                $isUpcoming = $startTime && $currentTime < $startTime;

                $isExpired = $endTime && $currentTime >= $endTime;

                if ($isRecorded) {
                    $status = 'recorded';
                } elseif ($isAvailable) {
                    $status = 'available';
                } elseif ($isUpcoming) {
                    $status = 'upcoming';
                } elseif ($isExpired) {
                    $status = 'expired';
                } else {
                    $status = 'unscheduled';
                }

                $startLabel = $startTime
                    ? substr($startTime, 0, 5)
                    : '--:--';

                $endLabel = $endTime
                    ? substr($endTime, 0, 5)
                    : '--:--';
            @endphp

            <div class="overflow-hidden rounded-2xl border {{ $color['border'] }} bg-white shadow-sm">

                {{-- CARD HEADER --}}
                <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:p-5">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $color['icon'] }}">
                        <i data-lucide="{{ $habit->icon ?? 'heart' }}"
                           class="h-6 w-6 {{ $color['text'] }}"></i>
                    </div>

                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-bold {{ $color['text'] }}">
                                KEBIASAAN {{ str_pad($habit->sort_order, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            @if($status === 'recorded')
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                    <i data-lucide="check-circle" class="mr-1 inline h-3 w-3"></i>
                                    Sudah dicatat
                                </span>
                            @elseif($status === 'available')
                                <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                    <i data-lucide="circle-dot" class="mr-1 inline h-3 w-3"></i>
                                    Bisa dicatat
                                </span>
                            @elseif($status === 'upcoming')
                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                    <i data-lucide="clock" class="mr-1 inline h-3 w-3"></i>
                                    Belum waktunya
                                </span>
                            @elseif($status === 'expired')
                                <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                    <i data-lucide="lock" class="mr-1 inline h-3 w-3"></i>
                                    Terlewat
                                </span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                                    Jadwal belum tersedia
                                </span>
                            @endif
                        </div>

                        <h4 class="mt-1 font-bold text-gray-800">
                            {{ $habit->name }}
                        </h4>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $habit->description }}
                        </p>

                    </div>

                </div>

                {{-- DETAIL JADWAL --}}
                <div class="border-t border-gray-100 bg-gray-50/70 px-4 py-3 sm:px-5">

                    <div class="flex flex-wrap items-center justify-between gap-3">

                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <i data-lucide="calendar-clock" class="h-4 w-4 text-gray-400"></i>
                            <span>Jadwal pencatatan:</span>

                            <span class="font-semibold text-gray-700">
                                {{ $startLabel }} - {{ $endLabel }} WIB
                            </span>
                        </div>

                        @if($isRecorded)
                            <span class="text-xs font-semibold text-emerald-600">
                                Dicatat pukul
                                {{ $entry->recorded_at->timezone(config('app.timezone'))->format('H:i') }}
                                WIB
                            </span>
                        @endif

                    </div>

                </div>

                {{-- CARD FOOTER --}}
                <div class="p-4 sm:px-5">

                    @if($status === 'recorded')

                        <div class="flex items-start gap-3 rounded-xl bg-emerald-50 p-4">

                            <i data-lucide="check-circle-2"
                               class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600"></i>

                            <div class="min-w-0 flex-1">

                                <p class="text-sm font-bold text-emerald-800">
                                    Aktivitas berhasil dicatat!
                                </p>

                                <p class="mt-1 text-xs leading-relaxed text-emerald-700">
                                    Kamu sudah menyelesaikan pencatatan kebiasaan ini hari ini.
                                </p>

                                @if($entry->notes)
                                    <div class="mt-3 rounded-lg bg-white/70 p-3">
                                        <p class="text-xs font-semibold text-gray-600">
                                            Catatan kegiatan
                                        </p>

                                        <p class="mt-1 text-sm text-gray-600">
                                            {{ $entry->notes }}
                                        </p>
                                    </div>
                                @endif

                                @if($entry->evidence)
                                    <a href="{{ asset('storage/' . $entry->evidence) }}"
                                       target="_blank"
                                       class="mt-3 inline-flex items-center gap-2 text-xs font-semibold text-emerald-700 hover:underline">

                                        <i data-lucide="image" class="h-4 w-4"></i>
                                        Lihat foto bukti
                                    </a>
                                @endif

                            </div>

                        </div>

                    @elseif($status === 'available')

                        <div class="space-y-3">

                            <div class="flex items-start gap-2 text-sm text-blue-700">
                                <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0"></i>

                                <p class="text-xs leading-relaxed">
                                    Waktu pencatatan sedang berlangsung.
                                    Tekan tombol berikut setelah kamu benar-benar melakukan kebiasaan ini.
                                </p>
                            </div>

                            <button type="button"
                                    onclick="openHabitModal({{ $habit->id }}, @js($habit->name))"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 sm:w-auto">

                                <i data-lucide="plus-circle" class="h-4 w-4"></i>
                                Catat Sekarang
                            </button>

                        </div>

                    @elseif($status === 'upcoming')

                        <div class="flex items-center gap-3 rounded-xl bg-amber-50 p-4">

                            <i data-lucide="clock" class="h-5 w-5 shrink-0 text-amber-600"></i>

                            <div>
                                <p class="text-sm font-semibold text-amber-800">
                                    Belum memasuki waktu pencatatan
                                </p>

                                <p class="mt-1 text-xs text-amber-700">
                                    Pencatatan tersedia mulai pukul {{ $startLabel }} WIB.
                                </p>
                            </div>

                        </div>

                    @elseif($status === 'expired')

                        <div class="flex items-center gap-3 rounded-xl bg-red-50 p-4">

                            <i data-lucide="lock" class="h-5 w-5 shrink-0 text-red-500"></i>

                            <div>
                                <p class="text-sm font-semibold text-red-800">
                                    Waktu pencatatan telah berakhir
                                </p>

                                <p class="mt-1 text-xs text-red-700">
                                    Kamu tidak dapat mencatat kebiasaan ini setelah pukul {{ $endLabel }} WIB.
                                </p>
                            </div>

                        </div>

                    @else

                        <div class="rounded-xl bg-gray-50 p-4 text-sm text-gray-500">
                            Jadwal pencatatan belum diatur oleh administrator.
                        </div>

                    @endif

                </div>

            </div>

        @empty

            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center">

                <i data-lucide="clipboard-list"
                   class="mx-auto h-12 w-12 text-gray-300"></i>

                <h4 class="mt-3 font-bold text-gray-700">
                    Belum Ada Data Kebiasaan
                </h4>

                <p class="mt-1 text-sm text-gray-500">
                    Silakan hubungi administrator untuk mengaktifkan data kebiasaan.
                </p>

            </div>

        @endforelse

    </div>

</div>

{{-- MODAL PENCATATAN --}}
<div id="habitModal"
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 p-4">

    <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-xl">

        <div class="flex items-center justify-between border-b border-gray-100 p-5">

            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    Catat Aktivitas
                </h3>

                <p id="modalHabitName" class="mt-1 text-sm text-emerald-600"></p>
            </div>

            <button type="button"
                    onclick="closeHabitModal()"
                    class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">

                <i data-lucide="x" class="h-5 w-5"></i>
            </button>

        </div>

        <form id="habitForm"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="space-y-4 p-5">

                <div class="rounded-xl bg-emerald-50 p-4">
                    <div class="flex items-center gap-2 text-emerald-700">
                        <i data-lucide="shield-check" class="h-5 w-5"></i>

                        <span class="text-sm font-semibold">
                            Waktu dicatat otomatis oleh sistem
                        </span>
                    </div>

                    <p class="mt-1 text-xs text-emerald-600">
                        Kamu tidak perlu memasukkan jam kegiatan secara manual.
                    </p>
                </div>

                <div>
                    <label for="habitNotes"
                           class="mb-2 block text-sm font-semibold text-gray-700">

                        Ceritakan kegiatanmu
                        <span class="font-normal text-gray-400">(Opsional)</span>
                    </label>

                    <textarea id="habitNotes"
                              name="notes"
                              rows="4"
                              maxlength="1000"
                              placeholder="Ceritakan kegiatan yang sudah kamu lakukan..."
                              class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-100"></textarea>
                </div>

                <div>
                    <label for="habitEvidence"
                           class="mb-2 block text-sm font-semibold text-gray-700">

                        Foto bukti kegiatan
                        <span class="font-normal text-gray-400">(Opsional)</span>
                    </label>

                    <input type="file"
                           id="habitEvidence"
                           name="evidence"
                           accept="image/jpeg,image/png,image/webp"
                           class="block w-full rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-500 file:mr-4 file:border-0 file:bg-emerald-50 file:px-4 file:py-3 file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">

                    <p class="mt-1 text-xs text-gray-400">
                        JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </p>
                </div>

            </div>

            <div class="flex flex-col-reverse gap-2 border-t border-gray-100 bg-gray-50 p-5 sm:flex-row sm:justify-end">

                <button type="button"
                        onclick="closeHabitModal()"
                        class="rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">

                    Batal
                </button>

                <button type="submit"
                        id="submitHabitButton"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">

                    <i data-lucide="check-circle" class="h-4 w-4"></i>
                    Konfirmasi Pencatatan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@section('scripts')
<script>
    const habitModal = document.getElementById('habitModal');
    const habitForm = document.getElementById('habitForm');

    function openHabitModal(habitId, habitName) {
        document.getElementById('modalHabitName').textContent = habitName;

        habitForm.action = `/siswa/aktivitas/${habitId}/catat`;

        document.getElementById('habitNotes').value = '';
        document.getElementById('habitEvidence').value = '';

        habitModal.classList.remove('hidden');
        habitModal.classList.add('flex');

        document.body.classList.add('overflow-hidden');
    }

    function closeHabitModal() {
        habitModal.classList.add('hidden');
        habitModal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');
    }

    habitModal.addEventListener('click', function(event) {
        if (event.target === habitModal) {
            closeHabitModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeHabitModal();
        }
    });

    habitForm.addEventListener('submit', function() {
        const button = document.getElementById('submitHabitButton');

        button.disabled = true;
        button.innerHTML = 'Menyimpan...';
    });
</script>
@endsection
