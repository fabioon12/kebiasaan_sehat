
@extends('administrator.layouts.app')

@section('title', '7 Kebiasaan Sehat')
@section('header-title', '7 Kebiasaan Sehat')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                7 Kebiasaan Anak Indonesia Hebat
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola tujuh kebiasaan sehat beserta jadwal pencatatannya.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3">
            <i data-lucide="calendar-days" class="h-5 w-5 text-emerald-600"></i>
            <span class="text-sm font-medium text-emerald-700">
                {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            <i data-lucide="check-circle-2" class="h-5 w-5 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <div class="mb-2 flex items-center gap-2 font-semibold">
                <i data-lucide="alert-circle" class="h-5 w-5"></i>
                Terdapat kesalahan pada input.
            </div>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Kebiasaan</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $totalKebiasaan }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Seluruh kebiasaan</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                    <i data-lucide="list-checks" class="h-6 w-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Kebiasaan Aktif</p>
                    <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                        {{ $kebiasaanAktif }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Ditampilkan kepada siswa</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
                    <i data-lucide="check-circle-2" class="h-6 w-6 text-emerald-600"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Kebiasaan Nonaktif</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-500">
                        {{ $kebiasaanNonaktif }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Tidak ditampilkan kepada siswa</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100">
                    <i data-lucide="pause-circle" class="h-6 w-6 text-gray-500"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI --}}
    <div class="flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-5">
        <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600"></i>
        <div>
            <h3 class="font-semibold text-blue-800">Informasi Pengelolaan Kebiasaan</h3>
            <p class="mt-1 text-sm leading-relaxed text-blue-700">
                Jadwal pencatatan menggunakan waktu server aplikasi.
                Waktu mulai termasuk dalam jadwal, sedangkan waktu selesai
                tidak termasuk. Kebiasaan yang dinonaktifkan tidak dapat
                dicatat oleh siswa.
            </p>
        </div>
    </div>

    {{-- DAFTAR KEBIASAAN --}}
    <div>
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    Daftar Kebiasaan
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Atur informasi dan jadwal masing-masing kebiasaan.
                </p>
            </div>

            <span class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">
                {{ $totalKebiasaan }} Kebiasaan
            </span>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

            @forelse($kebiasaan as $item)
                @php
                    $warna = [
                        1 => ['bg-amber-50', 'text-amber-600'],
                        2 => ['bg-purple-50', 'text-purple-600'],
                        3 => ['bg-blue-50', 'text-blue-600'],
                        4 => ['bg-green-50', 'text-green-600'],
                        5 => ['bg-indigo-50', 'text-indigo-600'],
                        6 => ['bg-pink-50', 'text-pink-600'],
                        7 => ['bg-orange-50', 'text-orange-600'],
                    ];

                    $tema = $warna[$item->sort_order] ?? ['bg-gray-100', 'text-gray-600'];
                @endphp

                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    {{-- BAGIAN ATAS KARTU --}}
                    <div class="flex items-start justify-between gap-3 border-b border-gray-100 p-5">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $tema[0] }} {{ $tema[1] }}">
                                <i data-lucide="{{ $item->icon ?: 'activity' }}" class="h-6 w-6"></i>
                            </div>

                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Kebiasaan {{ $item->sort_order }}
                                </p>
                                <h4 class="mt-1 font-bold text-gray-800">
                                    {{ $item->name }}
                                </h4>
                            </div>
                        </div>

                        @if($item->is_active)
                            <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                Aktif
                            </span>
                        @else
                            <span class="shrink-0 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-500">
                                Nonaktif
                            </span>
                        @endif
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="p-5">
                        <p class="min-h-[42px] text-sm leading-relaxed text-gray-500">
                            {{ $item->description ?: 'Belum ada deskripsi kebiasaan.' }}
                        </p>

                        {{-- JADWAL --}}
                        <div class="mt-4 rounded-xl bg-gray-50 p-4">
                            <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                                <i data-lucide="clock" class="h-4 w-4"></i>
                                Jadwal Pencatatan
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-gray-400">Mulai</p>
                                    <p class="mt-1 text-lg font-bold text-gray-800">
                                        {{ $item->start_time ? \Carbon\Carbon::parse($item->start_time)->format('H:i') : '--:--' }}
                                    </p>
                                </div>

                                <div class="flex flex-1 items-center justify-center px-4">
                                    <div class="h-px w-full bg-gray-200"></div>
                                    <i data-lucide="arrow-right" class="mx-2 h-4 w-4 shrink-0 text-emerald-500"></i>
                                    <div class="h-px w-full bg-gray-200"></div>
                                </div>

                                <div class="text-right">
                                    <p class="text-xs text-gray-400">Selesai</p>
                                    <p class="mt-1 text-lg font-bold text-gray-800">
                                        {{ $item->end_time ? \Carbon\Carbon::parse($item->end_time)->format('H:i') : '--:--' }}
                                    </p>
                                </div>
                            </div>

                            <p class="mt-2 text-xs text-gray-400">
                                WIB · Waktu selesai tidak termasuk.
                            </p>
                        </div>

                        {{-- INFORMASI SLUG --}}
                        <div class="mt-4 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs text-gray-400">Slug</p>
                                <code class="text-xs font-medium text-gray-600">
                                    {{ $item->slug }}
                                </code>
                            </div>

                            <p class="shrink-0 text-xs text-gray-400">
                                Urutan {{ $item->sort_order }}
                            </p>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="mt-5 flex gap-2 border-t border-gray-100 pt-4">

                            <button
                                type="button"
                                onclick="bukaModalEdit({{ $item->id }})"
                                class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700"
                            >
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                                Edit Kebiasaan
                            </button>

                            <form
                                action="{{ route('administrator.kebiasaan.toggle-status', $item->id) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah kamu yakin ingin mengubah status kebiasaan ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition
                                    {{ $item->is_active
                                        ? 'border-red-200 text-red-600 hover:bg-red-50'
                                        : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }}"
                                >
                                    <i data-lucide="{{ $item->is_active ? 'power' : 'power-off' }}" class="h-4 w-4"></i>
                                    {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            @empty
                <div class="rounded-2xl border border-dashed border-gray-200 bg-white px-5 py-16 text-center lg:col-span-2">
                    <i data-lucide="clipboard-list" class="mx-auto h-12 w-12 text-gray-300"></i>
                    <h4 class="mt-4 font-semibold text-gray-700">
                        Belum Ada Data Kebiasaan
                    </h4>
                    <p class="mt-1 text-sm text-gray-400">
                        Data kebiasaan belum tersedia di database.
                    </p>
                </div>
            @endforelse

        </div>
    </div>

</div>

{{-- MODAL EDIT KEBIASAAN --}}
<div
    id="modalEditKebiasaan"
    class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-gray-900/50 p-4"
>
    <div class="my-auto w-full max-w-xl rounded-2xl bg-white shadow-2xl">

        {{-- HEADER MODAL --}}
        <div class="flex items-center justify-between border-b border-gray-100 p-5">
            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    Edit Kebiasaan
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Perbarui informasi dan jadwal pencatatan.
                </p>
            </div>

            <button
                type="button"
                onclick="tutupModalEdit()"
                class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700"
            >
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        {{-- FORM EDIT --}}
        <form id="formEditKebiasaan" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="max-h-[65vh] space-y-4 overflow-y-auto p-5">

                <div>
                    <label for="edit_name" class="mb-2 block text-sm font-semibold text-gray-700">
                        Nama Kebiasaan
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="edit_name"
                        required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                </div>

                <div>
                    <label for="edit_description" class="mb-2 block text-sm font-semibold text-gray-700">
                        Deskripsi
                    </label>
                    <textarea
                        name="description"
                        id="edit_description"
                        rows="3"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    ></textarea>
                </div>

                <div>
                    <label for="edit_icon" class="mb-2 block text-sm font-semibold text-gray-700">
                        Ikon Lucide
                    </label>
                    <input
                        type="text"
                        name="icon"
                        id="edit_icon"
                        placeholder="Contoh: sunrise, heart, book-open"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                    <p class="mt-1 text-xs text-gray-400">
                        Isi dengan nama ikon Lucide, tanpa awalan lucide-.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit_start_time" class="mb-2 block text-sm font-semibold text-gray-700">
                            Waktu Mulai
                        </label>
                        <input
                            type="time"
                            name="start_time"
                            id="edit_start_time"
                            required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                        >
                    </div>

                    <div>
                        <label for="edit_end_time" class="mb-2 block text-sm font-semibold text-gray-700">
                            Waktu Selesai
                        </label>
                        <input
                            type="time"
                            name="end_time"
                            id="edit_end_time"
                            required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                        >
                    </div>
                </div>

                <div>
                    <label for="edit_sort_order" class="mb-2 block text-sm font-semibold text-gray-700">
                        Urutan Tampilan
                    </label>
                    <select
                        name="sort_order"
                        id="edit_sort_order"
                        required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                        @for($i = 1; $i <= 7; $i++)
                            <option value="{{ $i }}">Urutan {{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label for="edit_is_active" class="mb-2 block text-sm font-semibold text-gray-700">
                        Status Kebiasaan
                    </label>
                    <select
                        name="is_active"
                        id="edit_is_active"
                        required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

            </div>

            {{-- FOOTER MODAL --}}
            <div class="flex justify-end gap-2 border-t border-gray-100 p-5">
                <button
                    type="button"
                    onclick="tutupModalEdit()"
                    class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700"
                >
                    <i data-lucide="save" class="h-4 w-4"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

{{-- DATA DAN JAVASCRIPT MODAL --}}
@section('scripts')
@php
    $dataKebiasaan = $kebiasaan->keyBy('id')->map(function ($item) {
        return [
            'name' => $item->name,
            'description' => $item->description,
            'icon' => $item->icon,
            'start_time' => $item->start_time
                ? \Carbon\Carbon::parse($item->start_time)->format('H:i')
                : '',
            'end_time' => $item->end_time
                ? \Carbon\Carbon::parse($item->end_time)->format('H:i')
                : '',
            'sort_order' => $item->sort_order,
            'is_active' => (bool) $item->is_active,
        ];
    });
@endphp

<script>
    const dataKebiasaan = @json($dataKebiasaan);
    const urlUpdateKebiasaan = @json(url('/administrator/kebiasaan'));

    // MEMBUKA MODAL EDIT
    window.bukaModalEdit = function(id) {
        const item = dataKebiasaan[id];

        if (!item) {
            console.error('Data kebiasaan tidak ditemukan:', id);
            return;
        }

        const modal = document.getElementById('modalEditKebiasaan');
        const form = document.getElementById('formEditKebiasaan');

        if (!modal || !form) {
            console.error('Elemen modal atau form edit tidak ditemukan.');
            return;
        }

        document.getElementById('edit_name').value = item.name ?? '';
        document.getElementById('edit_description').value = item.description ?? '';
        document.getElementById('edit_icon').value = item.icon ?? '';
        document.getElementById('edit_start_time').value = item.start_time ?? '';
        document.getElementById('edit_end_time').value = item.end_time ?? '';
        document.getElementById('edit_sort_order').value = item.sort_order ?? 1;
        document.getElementById('edit_is_active').value = item.is_active ? '1' : '0';

        // Menentukan URL tujuan update
        form.action = urlUpdateKebiasaan + '/' + id;

        // Menampilkan modal
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.classList.add('overflow-hidden');
    };

    // MENUTUP MODAL EDIT
    window.tutupModalEdit = function() {
        const modal = document.getElementById('modalEditKebiasaan');

        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');
    };

    // EVENT SETELAH DOM SIAP
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('modalEditKebiasaan');

        if (modal) {
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    window.tutupModalEdit();
                }
            });
        }

        // Menutup modal dengan tombol Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                window.tutupModalEdit();
            }
        });
    });
</script>
@endsection
