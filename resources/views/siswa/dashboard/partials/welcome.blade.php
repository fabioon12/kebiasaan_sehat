
@php
    $nama = auth()->user()->name ?? 'Sahabat Hebat';
    $namaDepan = explode(' ', trim($nama))[0];
@endphp


<section class="relative overflow-hidden rounded-[28px] bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-500 p-6 text-white shadow-xl shadow-indigo-600/10 sm:p-8">

    <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full border-[35px] border-white/10"></div>
    <div class="absolute -bottom-20 right-40 h-48 w-48 rounded-full bg-white/5"></div>

    <div class="relative z-10 flex flex-col items-center justify-between gap-6 md:flex-row">

        <div class="max-w-xl">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-3 py-1.5 text-xs font-bold">
                <i data-lucide="sun" class="h-4 w-4"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>

            <h2 class="text-2xl font-black leading-tight sm:text-3xl lg:text-4xl">
                Halo, {{ $namaDepan }}! 👋
            </h2>

            <p class="mt-3 max-w-lg text-sm font-semibold leading-relaxed text-indigo-50 sm:text-base">
                Sudah siap melakukan 7 kebiasaan baik hari ini?
                Mulai dari hal kecil, jadikan kebiasaan hebat!
            </p>

            <a href="#kebiasaan"
               class="mt-6 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-black text-indigo-700 shadow-lg transition hover:-translate-y-1 hover:bg-indigo-50">
                Mulai Kebiasaan Hari Ini
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

        <div class="relative hidden shrink-0 md:flex items-center justify-center">

            {{-- Lingkaran dekoratif --}}
            <div class="absolute h-44 w-44 rounded-full border border-white/20"></div>
            <div class="absolute h-36 w-36 rounded-full bg-white/10"></div>

            {{-- Ikon utama --}}
            <div class="relative flex h-32 w-32 items-center justify-center rounded-[32px] border border-white/20 bg-white/15 shadow-2xl backdrop-blur-sm lg:h-40 lg:w-40">
                <i data-lucide="graduation-cap"
                class="h-20 w-20 text-white drop-shadow-lg lg:h-24 lg:w-24">
                </i>
            </div>

            {{-- Ornamen bintang --}}
            <div class="absolute -right-3 top-2 flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-400 text-white shadow-lg rotate-12">
                <i data-lucide="star" class="h-6 w-6 fill-white"></i>
            </div>

            <div class="absolute -bottom-2 -left-4 flex h-10 w-10 items-center justify-center rounded-xl bg-white text-indigo-600 shadow-lg -rotate-12">
                <i data-lucide="book-open" class="h-5 w-5"></i>
            </div>

        </div>

    </div>
</section>

