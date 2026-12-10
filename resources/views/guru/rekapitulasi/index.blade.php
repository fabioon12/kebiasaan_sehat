
@extends('guru.layouts.app')

@section('title', 'Rekapitulasi Aktivitas Siswa')
@section('page-heading', 'Rekapitulasi Aktivitas Siswa')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-xl font-bold text-gray-800">
            Rekapitulasi Aktivitas Siswa
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Pantau dan evaluasi perkembangan 7 kebiasaan siswa bimbingan.
        </p>
    </div>

    {{-- Filter Periode --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                <i class="fa-solid fa-filter text-emerald-600"></i>
            </div>

            <div>
                <h3 class="font-bold text-gray-800">Filter Rekapitulasi</h3>
                <p class="text-xs text-gray-500">
                    Tentukan periode dan kelas yang ingin ditampilkan.
                </p>
            </div>
        </div>

        <form action="{{ route('guru.rekapitulasi.index') }}" method="GET">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                <div>
                    <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Mulai
                    </label>
                    <input
                        type="date"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="{{ $tanggalMulai }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                    >
                </div>

                <div>
                    <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Akhir
                    </label>
                    <input
                        type="date"
                        id="tanggal_akhir"
                        name="tanggal_akhir"
                        value="{{ $tanggalAkhir }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                    >
                </div>

                <div>
                    <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">
                        Kelas
                    </label>
                    <select
                        name="kelas"
                        id="kelas"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                    >
                        <option value="">Semua Kelas</option>
                        <option value="X" {{ $kelas === 'X' ? 'selected' : '' }}>Kelas X</option>
                        <option value="XI" {{ $kelas === 'XI' ? 'selected' : '' }}>Kelas XI</option>
                        <option value="XII" {{ $kelas === 'XII' ? 'selected' : '' }}>Kelas XII</option>
                    </select>
                </div>

                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                        Cari Siswa
                    </label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ $search }}"
                        placeholder="Nama atau NISN..."
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                    >
                </div>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 justify-end mt-5">

                <a
                    href="{{ route('guru.rekapitulasi.index') }}"
                    class="inline-flex justify-center items-center gap-2 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50"
                >
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </a>

                <button
                    type="submit"
                    class="inline-flex justify-center items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition"
                >
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Tampilkan Rekap
                </button>

            </div>

        </form>

    </div>

    {{-- Informasi Periode --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <p class="text-sm text-gray-500">Periode rekapitulasi</p>
            <p class="font-semibold text-gray-800">
                {{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }}
                -
                {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}
            </p>
        </div>

        <span class="inline-flex items-center gap-2 text-sm text-emerald-700 bg-emerald-50 px-3 py-2 rounded-lg">
            <i class="fa-solid fa-users"></i>
            {{ $totalSiswa }} siswa dalam hasil filter
        </span>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Siswa</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalSiswa }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Siswa bimbingan</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Laporan</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalLaporan }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Laporan terkirim</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center">
                    <i class="fa-solid fa-file-lines text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Menunggu Penilaian</p>
                    <h3 class="text-3xl font-bold text-orange-600 mt-2">
                        {{ $totalMenunggu }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Belum diperiksa</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center">
                    <i class="fa-solid fa-clock text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Sudah Dinilai</p>
                    <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                        {{ $totalDinilai }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Laporan diperiksa</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Progres Keseluruhan --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div>
                <h3 class="font-bold text-gray-800 text-lg">
                    Progres Pelaksanaan Kebiasaan
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Persentase kebiasaan yang selesai dari seluruh entri laporan terkirim.
                </p>
            </div>

            <span class="text-3xl font-bold text-emerald-600">
                {{ $persentaseKeseluruhan }}%
            </span>
        </div>

        <div class="w-full h-4 bg-gray-100 rounded-full overflow-hidden">
            <div
                class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full transition-all"
                style="width: {{ $persentaseKeseluruhan }}%">
            </div>
        </div>

        <div class="flex flex-wrap gap-x-6 gap-y-2 mt-4 text-sm">
            <div class="flex items-center gap-2 text-emerald-700">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                {{ $totalKebiasaanSelesai }} kebiasaan selesai
            </div>

            <div class="flex items-center gap-2 text-gray-500">
                <span class="w-2.5 h-2.5 rounded-full bg-gray-300"></span>
                {{ max(0, $totalEntri - $totalKebiasaanSelesai) }} belum selesai
            </div>
        </div>

    </div>

    {{-- Tabel Rekap Siswa --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100">
            <h3 class="font-bold text-gray-800 text-lg">
                Rekapitulasi Perkembangan Siswa
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Ringkasan laporan dan pelaksanaan kebiasaan masing-masing siswa.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No.</th>
                        <th class="px-6 py-4 font-semibold">Identitas Siswa</th>
                        <th class="px-6 py-4 font-semibold text-center">Total Laporan</th>
                        <th class="px-6 py-4 font-semibold text-center">Menunggu</th>
                        <th class="px-6 py-4 font-semibold text-center">Dinilai</th>
                        <th class="px-6 py-4 font-semibold">Progres Kebiasaan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($rekapSiswa as $index => $siswa)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 text-gray-500">
                                {{ $rekapSiswa->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-xl bg-emerald-100 overflow-hidden flex items-center justify-center flex-shrink-0">

                                        @if ($siswa->image)
                                            <img
                                                src="{{ asset('storage/' . $siswa->image) }}"
                                                alt="{{ $siswa->name }}"
                                                class="w-full h-full object-cover"
                                            >
                                        @else
                                            <span class="font-bold text-emerald-700">
                                                {{ strtoupper(substr($siswa->name, 0, 1)) }}
                                            </span>
                                        @endif

                                    </div>

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $siswa->name }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            NISN: {{ $siswa->nisn ?? '-' }}
                                            <span class="mx-1">•</span>
                                            Kelas {{ $siswa->kelas ?? '-' }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="font-semibold text-gray-800">
                                    {{ $siswa->total_laporan }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-orange-50 text-orange-700 text-xs font-semibold">
                                    {{ $siswa->laporan_menunggu }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                    {{ $siswa->laporan_dinilai }}
                                </span>
                            </td>

                            <td class="px-6 py-4 min-w-48">

                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs text-gray-500">
                                        {{ $siswa->kebiasaan_selesai }}/{{ $siswa->total_entri }} aktivitas
                                    </span>

                                    <span class="text-xs font-bold text-gray-700">
                                        {{ $siswa->persentase }}%
                                    </span>
                                </div>

                                <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div
                                        class="h-full rounded-full {{ $siswa->persentase >= 75 ? 'bg-emerald-500' : ($siswa->persentase >= 40 ? 'bg-yellow-500' : 'bg-red-400') }}"
                                        style="width: {{ $siswa->persentase }}%">
                                    </div>
                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">

                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                                        <i class="fa-solid fa-folder-open text-gray-400 text-xl"></i>
                                    </div>

                                    <p class="font-semibold text-gray-700">
                                        Data siswa tidak ditemukan
                                    </p>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Belum ada siswa yang sesuai dengan filter pencarian.
                                    </p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($rekapSiswa->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $rekapSiswa->links() }}
            </div>
        @endif

    </div>

    {{-- Keterangan --}}
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-blue-600 mt-0.5"></i>

        <div>
            <p class="text-sm font-semibold text-blue-800">
                Keterangan Rekapitulasi
            </p>
            <p class="text-xs text-blue-700 mt-1 leading-relaxed">
                Data rekapitulasi hanya mencakup laporan berstatus
                <strong>SUBMITTED</strong> dan <strong>REVIEWED</strong>
                pada periode yang dipilih. Laporan berstatus DRAFT tidak dihitung.
                Persentase progres dihitung berdasarkan jumlah entri kebiasaan yang
                selesai dibandingkan seluruh entri kebiasaan pada laporan yang terkirim.
            </p>
        </div>
    </div>

</div>

@endsection
