<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyReport;
use App\Models\DailyHabitEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class LaporanAktivitasController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter
        $validated = $request->validate([
            'tanggal_mulai' => [
                'nullable',
                'date',
                'before_or_equal:tanggal_akhir',
            ],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'kelas' => [
                'nullable',
                'in:X,XI,XII',
            ],
            'status' => [
                'nullable',
                'in:DRAFT,SUBMITTED,REVIEWED',
            ],
            'q' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        // Query laporan berdasarkan filter
        $query = $this->queryLaporan($validated);

        // Statistik laporan berdasarkan filter yang digunakan
        $totalLaporan = (clone $query)->count();

        $totalSudahDinilai = (clone $query)
            ->where('status', 'REVIEWED')
            ->count();

        $totalMenungguPenilaian = (clone $query)
            ->where('status', 'SUBMITTED')
            ->count();

        $totalDraft = (clone $query)
            ->where('status', 'DRAFT')
            ->count();

        $totalSiswa = (clone $query)
            ->distinct('student_id')
            ->count('student_id');

        // Total kebiasaan yang berhasil diselesaikan
        $totalAktivitas = DailyHabitEntry::query()
            ->where('is_completed', true)
            ->whereIn('daily_report_id', (clone $query)->select('id'))
            ->count();

        // Ambil daftar laporan
        $laporan = (clone $query)
            ->with([
                'student',
                'review.teacher',
            ])
            ->withCount([
                'entries',
                'entries as completed_entries_count' => function ($query) {
                    $query->where('is_completed', true);
                },
            ])
            ->orderByDesc('report_date')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Daftar kelas untuk filter
        $daftarKelas = ['X', 'XI', 'XII'];

        return view('administrator.laporan-aktivitas.index', compact(
            'laporan',
            'totalLaporan',
            'totalSudahDinilai',
            'totalMenungguPenilaian',
            'totalDraft',
            'totalSiswa',
            'totalAktivitas',
            'daftarKelas'
        ));
    }

    /**
     * Menampilkan detail satu laporan aktivitas.
     */
    public function show(DailyReport $laporan)
    {
        // Pastikan laporan dimiliki oleh siswa
        abort_unless(
            $laporan->student && $laporan->student->role === 'STUDENT',
            404
        );

        // Ambil data lengkap laporan
        $laporan->load([
            'student',
            'entries.habit',
            'review.teacher',
        ]);

        // Urutkan aktivitas berdasarkan urutan kebiasaan
        $laporan->setRelation(
            'entries',
            $laporan->entries->sortBy(function ($entry) {
                return $entry->habit->sort_order ?? 999;
            })->values()
        );

        return view('administrator.laporan-aktivitas.detail', compact(
            'laporan'
        ));
    }

    /**
     * Query dasar laporan dengan filter.
     */
    private function queryLaporan(array $filter): Builder
    {
        $query = DailyReport::query()
            ->whereHas('student', function ($studentQuery) {
                $studentQuery->where('role', 'STUDENT');
            });

        // Filter tanggal mulai
        if (!empty($filter['tanggal_mulai'])) {
            $query->whereDate(
                'report_date',
                '>=',
                $filter['tanggal_mulai']
            );
        }

        // Filter tanggal akhir
        if (!empty($filter['tanggal_akhir'])) {
            $query->whereDate(
                'report_date',
                '<=',
                $filter['tanggal_akhir']
            );
        }

        // Filter kelas
        if (!empty($filter['kelas'])) {
            $query->whereHas('student', function ($studentQuery) use ($filter) {
                $studentQuery->where('kelas', $filter['kelas']);
            });
        }

        // Filter status laporan
        if (!empty($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        // Pencarian siswa
        if (!empty($filter['q'])) {
            $keyword = $filter['q'];

            $query->whereHas('student', function ($studentQuery) use ($keyword) {
                $studentQuery->where(function ($searchQuery) use ($keyword) {
                    $searchQuery
                        ->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('nisn', 'like', "%{$keyword}%");
                });
            });
        }

        return $query;
    }
}
