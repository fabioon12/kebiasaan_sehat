
@php
    $totalKebiasaan = 7;
    $selesaiHariIni = $selesaiHariIni ?? 0;
    $persentase = round(($selesaiHariIni / $totalKebiasaan) * 100);
@endphp

<section class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">

    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm md:col-span-2">
        <div class="flex items-center justify-between gap-3">

            <div>
                <p class="text-xs font-bold text-slate-400">PROGRES HARI INI</p>
                <h3 class="mt-1 text-xl font-black text-slate-800">
                    {{ $selesaiHariIni }} dari 7 kebiasaan
                </h3>
                <p class="mt-1 text-xs text-slate-400">
                    {{ $persentase == 100 ? 'Hebat! Semua kebiasaan selesai!' : 'Ayo selesaikan kebiasaan baikmu hari ini!' }}
                </p>
            </div>

            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-indigo-50">
                <span class="text-xl font-black text-indigo-600">{{ $persentase }}%</span>
            </div>

        </div>

        <div class="mt-5 h-3 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-gradient-to-r from-indigo-400 to-violet-500 transition-all"
                 style="width: {{ $persentase }}%">
            </div>
        </div>
    </div>

    <div class="flex items-center gap-4 rounded-2xl bg-amber-50 p-5">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-500">
            <i data-lucide="flame" class="h-7 w-7"></i>
        </div>
        <div>
            <p class="text-xs font-bold text-amber-700">STREAK HARIAN</p>
            <h3 class="text-2xl font-black text-amber-800">
                {{ $streak ?? 0 }} Hari
            </h3>
            <p class="text-[11px] font-semibold text-amber-600">
                Pertahankan semangatmu!
            </p>
        </div>
    </div>  

</section>
