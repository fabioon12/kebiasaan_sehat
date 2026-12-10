
<section class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-6">

    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-base font-black text-slate-800">
                Aktivitas Mingguan
            </h3>
            <p class="mt-1 text-xs text-slate-400">
                Ringkasan kebiasaan baik selama 7 hari
            </p>
        </div>

        <div class="rounded-xl bg-emerald-50 p-2.5 text-emerald-600">
            <i data-lucide="chart-no-axes-column-increasing" class="h-5 w-5"></i>
        </div>
    </div>

    @php
        $weeklyData = $aktivitasMingguan ?? collect([
            ['hari' => 'Sen', 'jumlah' => 4],
            ['hari' => 'Sel', 'jumlah' => 5],
            ['hari' => 'Rab', 'jumlah' => 3],
            ['hari' => 'Kam', 'jumlah' => 6],
            ['hari' => 'Jum', 'jumlah' => 5],
            ['hari' => 'Sab', 'jumlah' => 7],
            ['hari' => 'Min', 'jumlah' => 2],
        ]);
    @endphp

    <div class="mt-8 flex h-48 items-end justify-around gap-3">
        @foreach($weeklyData as $day)
            @php
                $jumlah = $day['jumlah'] ?? 0;
                $height = ($jumlah / 7) * 100;
            @endphp

            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                <span class="text-[10px] font-black text-slate-500">
                    {{ $jumlah }}/7
                </span>

                <div class="flex h-36 w-full items-end justify-center">
                    <div class="w-full max-w-9 rounded-t-xl bg-emerald-400 transition hover:bg-emerald-600"
                         style="height: {{ $height }}%">
                    </div>
                </div>

                <span class="text-[10px] font-bold text-slate-400">
                    {{ $day['hari'] }}
                </span>
            </div>
        @endforeach
    </div>

</section>
