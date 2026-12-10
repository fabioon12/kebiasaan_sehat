
@extends('guru.layouts.app')

@section('title', 'Penilaian Siswa')

@section('page-heading', 'Penilaian Siswa')

@section('content')

<div class="space-y-6">

    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Penilaian Siswa
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Berikan evaluasi dan umpan balik terhadap laporan aktivitas siswa bimbingan Anda.
            </p>
        </div>

        <div class="flex items-center gap-2 text-sm text-gray-500">
            <i class="fa-regular fa-calendar text-emerald-600"></i>
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>

    {{-- Statistik Penilaian --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

        {{-- Total Laporan --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">
                        Total Laporan
                    </p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalMenunggu + $totalDinilai }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Laporan sesuai filter
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-file-lines text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Menunggu Penilaian --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">
                        Menunggu Penilaian
                    </p>
                    <h3 class="text-3xl font-bold text-orange-600 mt-2">
                        {{ $totalMenunggu }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Belum diperiksa guru
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center">
                    <i class="fa-solid fa-clock text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Sudah Dinilai --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">
                        Sudah Dinilai
                    </p>
                    <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                        {{ $totalDinilai }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Telah mendapatkan evaluasi
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Filter Penilaian --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">

        <div class="flex items-center gap-2 mb-4">
            <i class="fa-solid fa-filter text-emerald-600"></i>
            <h3 class="font-semibold text-gray-800">
                Filter Laporan
            </h3>
        </div>

        <form action="{{ route('guru.penilaian.index') }}" method="GET">

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                {{-- Pencarian --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Cari Siswa
                    </label>

                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Nama atau NISN siswa..."
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                        >
                    </div>
                </div>

                {{-- Tanggal --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Laporan
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ request('tanggal') }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                    >
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status Penilaian
                    </label>

                    <select
                        name="status"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                    >
                        <option value="">Semua Status</option>

                        <option value="SUBMITTED" {{ request('status') == 'SUBMITTED' ? 'selected' : '' }}>
                            Menunggu Penilaian
                        </option>

                        <option value="REVIEWED" {{ request('status') == 'REVIEWED' ? 'selected' : '' }}>
                            Sudah Dinilai
                        </option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="flex items-end gap-2">

                    <button
                        type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-medium transition"
                    >
                        <i class="fa-solid fa-filter"></i>
                        Filter
                    </button>

                    <a
                        href="{{ route('guru.penilaian.index') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-sm font-medium transition"
                        title="Reset filter"
                    >
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>

                </div>

            </div>
        </form>
    </div>

    {{-- Tabel Penilaian --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="font-semibold text-gray-800">
                    Daftar Laporan Siswa
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Laporan yang membutuhkan atau telah mendapatkan penilaian.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                Menampilkan {{ $laporan->firstItem() ?? 0 }}–{{ $laporan->lastItem() ?? 0 }}
                dari {{ $laporan->total() }} laporan
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Identitas Siswa</th>
                        <th class="px-5 py-4 font-semibold">Tanggal Laporan</th>
                        <th class="px-5 py-4 font-semibold">Progres Kebiasaan</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Hasil Evaluasi</th>
                        <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($laporan as $index => $item)

                        @php
                            $totalKebiasaan = $item->entries->count();

                            $kebiasaanSelesai = $item->entries
                                ->where('is_completed', true)
                                ->count();

                            $persentase = $totalKebiasaan > 0
                                ? round(($kebiasaanSelesai / $totalKebiasaan) * 100)
                                : 0;
                        @endphp

                        <tr class="hover:bg-gray-50 transition">

                            {{-- Nomor --}}
                            <td class="px-5 py-4 text-gray-500">
                                {{ $laporan->firstItem() + $index }}
                            </td>

                            {{-- Identitas Siswa --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3 min-w-[190px]">

                                    <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center overflow-hidden flex-shrink-0">

                                        @if ($item->student && $item->student->image)
                                            <img
                                                src="{{ asset('storage/' . $item->student->image) }}"
                                                alt="{{ $item->student->name }}"
                                                class="w-full h-full object-cover"
                                            >
                                        @else
                                            <span class="font-semibold text-emerald-700">
                                                {{ strtoupper(substr($item->student->name ?? 'S', 0, 1)) }}
                                            </span>
                                        @endif

                                    </div>

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $item->student->name ?? 'Siswa tidak ditemukan' }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1">
                                            NISN: {{ $item->student->nisn ?? '-' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Kelas {{ $item->student->kelas ?? '-' }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- Tanggal Laporan --}}
                            <td class="px-5 py-4 text-gray-700 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-calendar text-emerald-600"></i>

                                    {{ $item->report_date
                                        ? \Carbon\Carbon::parse($item->report_date)->translatedFormat('d F Y')
                                        : '-' }}
                                </div>
                            </td>

                            {{-- Progres Kebiasaan --}}
                            <td class="px-5 py-4 min-w-[180px]">

                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-gray-700 font-medium">
                                        {{ $kebiasaanSelesai }}/{{ $totalKebiasaan }}
                                    </span>

                                    <span class="text-emerald-600 font-semibold">
                                        {{ $persentase }}%
                                    </span>
                                </div>

                                <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div
                                        class="h-full bg-emerald-500 rounded-full"
                                        style="width: {{ $persentase }}%"
                                    ></div>
                                </div>

                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4 whitespace-nowrap">

                                @if ($item->status === 'SUBMITTED')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-orange-50 text-orange-700 text-xs font-semibold">
                                        <i class="fa-solid fa-clock"></i>
                                        Menunggu
                                    </span>
                                @elseif ($item->status === 'REVIEWED')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Sudah Dinilai
                                    </span>
                                @endif

                            </td>

                            {{-- Hasil Evaluasi --}}
                            <td class="px-5 py-4 whitespace-nowrap">

                                @if ($item->review)

                                    @if ($item->review->evaluation === 'BAIK')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold">
                                            <i class="fa-solid fa-star"></i>
                                            Baik
                                        </span>

                                    @elseif ($item->review->evaluation === 'CUKUP')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-50 text-yellow-700 rounded-full text-xs font-semibold">
                                            <i class="fa-solid fa-thumbs-up"></i>
                                            Cukup
                                        </span>

                                    @elseif ($item->review->evaluation === 'PERLU_PENDAMPINGAN')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-700 rounded-full text-xs font-semibold">
                                            <i class="fa-solid fa-hand-holding-heart"></i>
                                            Perlu Pendampingan
                                        </span>

                                    @else
                                        <span class="text-gray-500 text-xs">
                                            {{ $item->review->evaluation }}
                                        </span>
                                    @endif

                                @else

                                    <span class="text-gray-400 text-xs italic">
                                        Belum dinilai
                                    </span>

                                @endif

                            </td>

                            {{-- Aksi --}}
                            <td class="px-5 py-4 text-center whitespace-nowrap">

                                <a
                                    href="{{ route('guru.penilaian.create', ['id' => $item->id]) }}"
                                    class="inline-flex items-center gap-2 px-3 py-2
                                    {{ $item->status === 'SUBMITTED'
                                        ? 'bg-emerald-600 hover:bg-emerald-700 text-white'
                                        : 'bg-blue-50 hover:bg-blue-100 text-blue-700' }}
                                    rounded-lg text-xs font-semibold transition"
                                >

                                    @if ($item->status === 'SUBMITTED')
                                        <i class="fa-solid fa-clipboard-check"></i>
                                        Beri Penilaian
                                    @else
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Ubah Penilaian
                                    @endif

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-clipboard-list text-gray-400 text-2xl"></i>
                                    </div>

                                    <h4 class="font-semibold text-gray-700">
                                        Belum Ada Laporan untuk Dinilai
                                    </h4>

                                    <p class="text-sm text-gray-500 mt-2 max-w-md">
                                        Belum ditemukan laporan siswa yang perlu dinilai atau sesuai dengan filter yang dipilih.
                                    </p>

                                    <a
                                        href="{{ route('guru.penilaian.index') }}"
                                        class="mt-4 text-sm font-semibold text-emerald-600 hover:text-emerald-700"
                                    >
                                        Reset Filter
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($laporan->hasPages())
            <div class="p-5 border-t border-gray-100">
                {{ $laporan->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
