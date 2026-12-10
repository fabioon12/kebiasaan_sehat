<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyReport;
use App\Models\DailyHabitEntry;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Http\Request;


class AktivitasSiswaController extends Controller
{
     public function index(Request $request)
    {
        // Validasi filter
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'kelas' => ['nullable', 'in:X,XI,XII'],
            'status' => ['nullable', 'in:DRAFT,SUBMITTED,REVIEWED'],
            'kebiasaan' => ['nullable', 'exists:habits,id'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        // Query seluruh laporan aktivitas siswa
        $query = DailyReport::with([
            'student',
            'entries.habit',
            'review.teacher',
        ])
            ->withCount('entries')
            ->whereHas('student', function ($studentQuery) {
                $studentQuery->where('role', 'STUDENT');
            })
            ->whereHas('entries');

        // Filter tanggal
        if (!empty($validated['tanggal'])) {
            $query->whereDate('report_date', $validated['tanggal']);
        }

        // Filter kelas
        if (!empty($validated['kelas'])) {
            $query->whereHas('student', function ($studentQuery) use ($validated) {
                $studentQuery->where('kelas', $validated['kelas']);
            });
        }

        // Filter status laporan
        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        // Filter kebiasaan
        if (!empty($validated['kebiasaan'])) {
            $query->whereHas('entries', function ($entryQuery) use ($validated) {
                $entryQuery->where('habit_id', $validated['kebiasaan']);
            });
        }

        // Pencarian siswa
        if (!empty($validated['q'])) {
            $keyword = $validated['q'];

            $query->whereHas('student', function ($studentQuery) use ($keyword) {
                $studentQuery->where(function ($searchQuery) use ($keyword) {
                    $searchQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('nisn', 'like', "%{$keyword}%");
                });
            });
        }

        // Statistik mengikuti filter yang sedang digunakan
        $totalLaporan = (clone $query)->count();

        $totalSiswaAktif = (clone $query)
            ->distinct()
            ->count('student_id');

        $totalAktivitas = DailyHabitEntry::whereIn(
            'daily_report_id',
            (clone $query)->select('id')
        )->count();

        // Data aktivitas dengan pagination
        $aktivitas = $query
            ->orderByDesc('report_date')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Data untuk dropdown filter
        $daftarSiswa = User::where('role', 'STUDENT')
            ->orderBy('name')
            ->get(['id', 'name', 'nisn', 'kelas']);

        $daftarKebiasaan = Habit::orderBy('sort_order')
            ->get();

        return view('administrator.aktivitas-siswa.index', compact(
            'aktivitas',
            'totalLaporan',
            'totalSiswaAktif',
            'totalAktivitas',
            'daftarSiswa',
            'daftarKebiasaan',
            'validated'
        ));
    }

    /**
     * Menampilkan detail aktivitas seorang siswa.
     */
    public function show(DailyReport $laporan)
    {
        abort_unless(
            $laporan->student && $laporan->student->role === 'STUDENT',
            404
        );

        $laporan->load([
            'student',
            'entries.habit',
            'review.teacher',
        ]);

        return view('administrator.aktivitas-siswa.detail', compact('laporan'));
    }
}
