
@php
    $colorClasses = [
        'orange' => [
            'bg' => 'bg-orange-50',
            'text' => 'text-orange-600',
            'border' => 'border-orange-100',
            'icon' => 'bg-orange-100',
            'badge' => 'bg-orange-100 text-orange-700',
        ],
        'violet' => [
            'bg' => 'bg-violet-50',
            'text' => 'text-violet-600',
            'border' => 'border-violet-100',
            'icon' => 'bg-violet-100',
            'badge' => 'bg-violet-100 text-violet-700',
        ],
        'blue' => [
            'bg' => 'bg-blue-50',
            'text' => 'text-blue-600',
            'border' => 'border-blue-100',
            'icon' => 'bg-blue-100',
            'badge' => 'bg-blue-100 text-blue-700',
        ],
        'green' => [
            'bg' => 'bg-green-50',
            'text' => 'text-green-600',
            'border' => 'border-green-100',
            'icon' => 'bg-green-100',
            'badge' => 'bg-green-100 text-green-700',
        ],
        'indigo' => [
            'bg' => 'bg-indigo-50',
            'text' => 'text-indigo-600',
            'border' => 'border-indigo-100',
            'icon' => 'bg-indigo-100',
            'badge' => 'bg-indigo-100 text-indigo-700',
        ],
        'pink' => [
            'bg' => 'bg-pink-50',
            'text' => 'text-pink-600',
            'border' => 'border-pink-100',
            'icon' => 'bg-pink-100',
            'badge' => 'bg-pink-100 text-pink-700',
        ],
        'sky' => [
            'bg' => 'bg-sky-50',
            'text' => 'text-sky-600',
            'border' => 'border-sky-100',
            'icon' => 'bg-sky-100',
            'badge' => 'bg-sky-100 text-sky-700',
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                7 Kebiasaan Anak Indonesia Hebat
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Biasakan hal baik setiap hari untuk menjadi anak Indonesia yang hebat.
            </p>
        </div>

        <a href="{{ route('siswa.aktivitas.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3
                  text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
            <i data-lucide="clipboard-pen-line" class="h-4 w-4"></i>
            Catat Aktivitas Hari Ini
        </a>
    </div>

    {{-- Habit Cards --}}
    @if(isset($habits) && count($habits) > 0)

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            @foreach($habits as $index => $habit)

                @php
                    $color = $colorClasses[$habit['color'] ?? 'green']
                        ?? $colorClasses['green'];

                    $isDone = in_array(
                        $habit['sort_order'],
                        $kebiasaanSelesai ?? []
                    );
                @endphp

                <a href="{{ route('siswa.aktivitas.index') }}"
                   class="group overflow-hidden rounded-2xl border {{ $color['border'] }}
                          bg-white shadow-sm transition duration-300 hover:-translate-y-1
                          hover:shadow-lg">

                    {{-- Image --}}
                    <div class="relative h-40 overflow-hidden {{ $color['bg'] }}">

                        @if(!empty($habit['image']))
                            <img src="{{ $habit['image'] }}"
                                 alt="{{ $habit['name'] }}"
                                 class="h-full w-full object-cover transition duration-500
                                        group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center">
                                <i data-lucide="{{ $habit['icon'] ?? 'heart' }}"
                                   class="h-16 w-16 {{ $color['text'] }}"></i>
                            </div>
                        @endif

                        {{-- Habit Number --}}
                        <div class="absolute left-4 top-4 flex h-9 w-9 items-center justify-center
                                    rounded-full bg-white text-sm font-bold shadow-sm {{ $color['text'] }}">
                            {{ $habit['sort_order'] }}
                        </div>

                        {{-- Status --}}
                        <div class="absolute right-4 top-4">
                            @if($isDone)
                                <span class="inline-flex items-center gap-1 rounded-full
                                             bg-emerald-100 px-3 py-1.5 text-xs font-semibold
                                             text-emerald-700">
                                    <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                                    Selesai
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full
                                             bg-white/90 px-3 py-1.5 text-xs font-semibold
                                             text-gray-600">
                                    <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                                    Belum selesai
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="p-5">

                        <div class="mb-3 flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center
                                        rounded-xl {{ $color['icon'] }}">
                                <i data-lucide="{{ $habit['icon'] ?? 'heart' }}"
                                   class="h-5 w-5 {{ $color['text'] }}"></i>
                            </div>

                            <div class="min-w-0">
                                <h3 class="font-bold text-gray-800 transition
                                           group-hover:text-emerald-700">
                                    {{ $habit['name'] }}
                                </h3>

                                <p class="mt-0.5 text-xs text-gray-400">
                                    {{ $habit['time'] ?? 'Setiap hari' }}
                                </p>
                            </div>
                        </div>

                        <p class="min-h-[40px] text-sm leading-relaxed text-gray-500">
                            {{ $habit['description'] ?? 'Lakukan kebiasaan baik ini setiap hari.' }}
                        </p>

                        {{-- Action --}}
                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">

                            @if($isDone)
                                <span class="text-xs font-medium text-emerald-600">
                                    Hebat! Kamu sudah melakukannya.
                                </span>
                            @else
                                <span class="text-xs font-medium text-gray-400">
                                    Yuk, lakukan hari ini!
                                </span>
                            @endif

                            <span class="inline-flex items-center gap-1 text-sm font-semibold
                                         text-emerald-600 transition group-hover:gap-2">
                                Catat
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </span>

                        </div>
                    </div>
                </a>

            @endforeach

        </div>

    @else

        <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50">
                <i data-lucide="book-open" class="h-8 w-8 text-emerald-600"></i>
            </div>

            <h3 class="mt-4 text-lg font-bold text-gray-800">
                Belum Ada Data Kebiasaan
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                Data tujuh kebiasaan belum tersedia. Silakan hubungi administrator.
            </p>

        </div>

    @endif

</div>
