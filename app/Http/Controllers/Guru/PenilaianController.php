<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyReport;
use App\Models\TeacherReview;


class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['nullable', 'date'],
            'status' => ['nullable', 'in:SUBMITTED,REVIEWED'],
        ]);

        $guruId = auth()->id();

        $query = DailyReport::with([
            'student',
            'entries.habit',
            'review',
        ])
        ->whereIn('status', ['SUBMITTED', 'REVIEWED'])
        ->whereHas('student', function ($q) use ($guruId) {
            $q->where('guru_pembimbing_id', $guruId)
              ->where('role', 'STUDENT');
        });

        // Pencarian nama atau NISN siswa
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('report_date', $request->tanggal);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Statistik
        $totalMenunggu = (clone $query)
            ->where('status', 'SUBMITTED')
            ->count();

        $totalDinilai = (clone $query)
            ->where('status', 'REVIEWED')
            ->count();

        // Daftar laporan
        $laporan = $query
            ->orderByRaw("CASE WHEN status = 'SUBMITTED' THEN 0 ELSE 1 END")
            ->orderByDesc('report_date')
            ->paginate(10)
            ->withQueryString();

        return view('guru.penilaian.index', compact(
            'laporan',
            'totalMenunggu',
            'totalDinilai'
        ));
    }

    // Menampilkan form penilaian
    public function create($id)
    {
        $laporan = $this->findLaporanGuru($id);

        if ($laporan->status === 'DRAFT') {
            abort(403, 'Laporan ini belum dikirim oleh siswa.');
        }

        return view('guru.penilaian.form', compact('laporan'));
    }

    // Menyimpan atau memperbarui penilaian
    public function store(Request $request, $id)
    {
        $request->validate([
            'evaluation' => [
                'required',
                'in:BAIK,CUKUP,PERLU_PENDAMPINGAN'
            ],
            'feedback' => [
                'required',
                'string',
                'max:2000'
            ],
        ]);

        $laporan = $this->findLaporanGuru($id);

        if ($laporan->status === 'DRAFT') {
            abort(403, 'Laporan ini belum dikirim oleh siswa.');
        }

        TeacherReview::updateOrCreate(
            [
                'daily_report_id' => $laporan->id,
            ],
            [
                'teacher_id' => auth()->id(),
                'evaluation' => $request->evaluation,
                'feedback' => $request->feedback,
                'reviewed_at' => now(),
            ]
        );

        $laporan->update([
            'status' => 'REVIEWED',
        ]);

        return redirect()
            ->route('guru.penilaian.index')
            ->with('success', 'Penilaian siswa berhasil disimpan.');
    }

    // Memastikan laporan hanya milik siswa bimbingan guru
    private function findLaporanGuru($id)
    {
        $guruId = auth()->id();

        return DailyReport::with([
            'student',
            'entries.habit',
            'review',
        ])
        ->whereHas('student', function ($q) use ($guruId) {
            $q->where('guru_pembimbing_id', $guruId)
              ->where('role', 'STUDENT');
        })
        ->findOrFail($id);
    }
}
