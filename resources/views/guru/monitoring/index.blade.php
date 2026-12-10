
@extends('guru.layouts.app')

@section('title', 'Monitoring 7 Kebiasaan')

@section('page-heading', 'Monitoring 7 Kebiasaan')

@section('content')

<div class="space-y-6">

    {{-- Judul Halaman --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Monitoring 7 Kebiasaan
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Pantau pelaksanaan tujuh kebiasaan siswa bimbingan Anda.
        </p>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <form action="{{ route('guru.monitoring.index') }}"
              method="GET"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Tanggal Laporan
                </label>
                <input
                    type="date"
                    name="tanggal"
                    value="{{ $tanggal }}"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Kelas
                </label>
                <select
                    name="kelas"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                >
                    <option value="">Semua Kelas</option>
                    <option value="X" {{ $kelas === 'X' ? 'selected' : '' }}>Kelas X</option>
                    <option value="XI" {{ $kelas === 'XI' ? 'selected' : '' }}>Kelas XI</option>
                    <option value="XII" {{ $kelas === 'XII' ? 'selected' : '' }}>Kelas XII</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="flex-1 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition"
                >
                    <i class="fas fa-filter mr-1"></i>
                    Terapkan
                </button>

                <a
                    href="{{ route('guru.monitoring.index') }}"
                    class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold rounded-xl transition"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Ringkasan Monitoring --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Total Siswa Bimbingan
                    </p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalSiswa }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="fas fa-users text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Sudah Mengisi
                    </p>
                    <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                        {{ $siswaMengisi }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i class="fas fa-check-circle text-xl text-emerald-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Belum Mengisi
                    </p>
                    <h3 class="text-3xl font-bold text-amber-600 mt-2">
                        {{ $siswaBelumMengisi }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">
                    <i class="fas fa-clock text-xl text-amber-600"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Rekap 7 Kebiasaan --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">
                Rekapitulasi Pelaksanaan 7 Kebiasaan
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Persentase dihitung berdasarkan jumlah seluruh siswa bimbingan.
            </p>
        </div>

        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">

            @forelse($rekapKebiasaan as $habit)

                <div class="border border-gray-100 rounded-xl p-4">

                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                                @if($habit->icon)
                                    <i class="{{ $habit->icon }} text-lg"></i>
                                @else
                                    <i class="fas fa-heart text-lg"></i>
                                @endif
                            </div>

                            <div>
                                <h4 class="font-semibold text-gray-800">
                                    {{ $habit->name }}
                                </h4>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $habit->total_selesai }} dari {{ $totalSiswa }} siswa
                                </p>
                            </div>
                        </div>

                        <span class="text-lg font-bold text-emerald-600">
                            {{ $habit->persentase }}%
                        </span>
                    </div>

                    <div class="w-full bg-gray-100 rounded-full h-2.5 mt-4 overflow-hidden">
                        <div
                            class="bg-emerald-500 h-2.5 rounded-full"
                            style="width: {{ $habit->persentase }}%"
                        ></div>
                    </div>

                    <div class="flex items-center justify-between mt-3 text-xs">
                        <span class="text-emerald-600 font-medium">
                            <i class="fas fa-check-circle mr-1"></i>
                            Selesai: {{ $habit->total_selesai }}
                        </span>

                        <span class="text-amber-600 font-medium">
                            <i class="fas fa-clock mr-1"></i>
                            Belum: {{ $habit->total_belum }}
                        </span>
                    </div>

                </div>

            @empty

                <div class="md:col-span-2 text-center py-12">
                    <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-3"></i>
                    <p class="font-semibold text-gray-700">
                        Data kebiasaan belum tersedia
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        Belum ada kebiasaan aktif yang dapat dimonitor.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    {{-- Tabel Aktivitas Siswa --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">
                Rincian Aktivitas Siswa
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Aktivitas yang telah dilaporkan pada tanggal
                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama Siswa</th>
                        <th class="px-5 py-4 font-semibold">Kelas</th>
                        <th class="px-5 py-4 font-semibold">Kebiasaan</th>
                        <th class="px-5 py-4 font-semibold">Waktu</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Detail</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($aktivitasTerbaru as $index => $aktivitas)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $aktivitas->nama_siswa }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $aktivitas->kelas ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $aktivitas->nama_kebiasaan }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $aktivitas->activity_time
                                    ? \Carbon\Carbon::parse($aktivitas->activity_time)->format('H:i')
                                    : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($aktivitas->is_completed)
                                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                        Selesai
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                        Belum Selesai
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <a
                                    href="{{ route('guru.aktivitas.show', $aktivitas->report_id) }}"
                                    class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-700 font-semibold"
                                >
                                    <i class="fas fa-eye"></i>
                                    Lihat
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                <p class="font-semibold text-gray-700">
                                    Belum Ada Aktivitas
                                </p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Belum ada laporan yang dikirim siswa pada tanggal ini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-100">
            <p class="text-xs text-gray-400">
                Menampilkan {{ $aktivitasTerbaru->count() }} rincian aktivitas.
            </p>
        </div>

    </div>

</div>

@endsection
