
<section class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">

    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-base font-black text-slate-800">
                Lencana Saya
            </h3>
            <p class="mt-1 text-xs text-slate-400">
                Kumpulkan pencapaian hebatmu!
            </p>
        </div>

        <i data-lucide="award" class="h-6 w-6 text-amber-500"></i>
    </div>

    @php
        $badges = [
            ['icon' => 'sunrise', 'name' => 'Early Bird', 'color' => 'bg-orange-50 text-orange-500'],
            ['icon' => 'heart', 'name' => 'Anak Rajin', 'color' => 'bg-pink-50 text-pink-500'],
            ['icon' => 'activity', 'name' => 'Aktif Bergerak', 'color' => 'bg-blue-50 text-blue-500'],
            ['icon' => 'book-open', 'name' => 'Pintar Belajar', 'color' => 'bg-violet-50 text-violet-500'],
        ];
    @endphp

    <div class="mt-6 grid grid-cols-2 gap-3">

        @foreach($badges as $badge)
            <div class="rounded-xl border border-slate-100 p-3 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full {{ $badge['color'] }}">
                    <i data-lucide="{{ $badge['icon'] }}" class="h-6 w-6"></i>
                </div>

                <p class="mt-2 text-[11px] font-black text-slate-700">
                    {{ $badge['name'] }}
                </p>
            </div>
        @endforeach

    </div>

    <a href="#"
       class="mt-5 flex items-center justify-center gap-2 rounded-xl bg-slate-50 py-3 text-xs font-black text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
        Lihat Semua Lencana
        <i data-lucide="arrow-right" class="h-4 w-4"></i>
    </a>

</section>
