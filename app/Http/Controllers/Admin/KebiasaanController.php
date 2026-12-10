<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Habit;
use Illuminate\Http\Request;

class KebiasaanController extends Controller
{
     public function index()
    {
        $kebiasaan = Habit::orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $totalKebiasaan = $kebiasaan->count();

        $kebiasaanAktif = $kebiasaan
            ->where('is_active', true)
            ->count();

        $kebiasaanNonaktif = $kebiasaan
            ->where('is_active', false)
            ->count();

        return view('administrator.kebiasaan.index', compact(
            'kebiasaan',
            'totalKebiasaan',
            'kebiasaanAktif',
            'kebiasaanNonaktif'
        ));
    }

    /**
     * Memperbarui data kebiasaan.
     */
    public function update(Request $request, Habit $kebiasaan)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:1',
                'max:7',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ], [
            'name.required' => 'Nama kebiasaan wajib diisi.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'end_time.required' => 'Waktu selesai wajib diisi.',
            'end_time.after' => 'Waktu selesai harus setelah waktu mulai.',
            'sort_order.min' => 'Urutan minimal adalah 1.',
            'sort_order.max' => 'Urutan maksimal adalah 7.',
        ]);

        $kebiasaan->update($validated);

        return redirect()
            ->route('administrator.kebiasaan.index')
            ->with('success', 'Data kebiasaan berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan kebiasaan.
     */
    public function toggleStatus(Habit $kebiasaan)
    {
        $kebiasaan->update([
            'is_active' => !$kebiasaan->is_active,
        ]);

        $pesan = $kebiasaan->is_active
            ? 'Kebiasaan berhasil diaktifkan.'
            : 'Kebiasaan berhasil dinonaktifkan.';

        return redirect()
            ->route('administrator.kebiasaan.index')
            ->with('success', $pesan);
    }
}
