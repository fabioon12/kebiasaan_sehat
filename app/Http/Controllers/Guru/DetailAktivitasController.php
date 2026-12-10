<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyReport;
use App\Models\User;

class DetailAktivitasController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['nullable', 'date'],
            'status' => ['nullable', 'in:DRAFT,SUBMITTED,REVIEWED'],
        ]);

        $guruId = auth()->id();

        // Mengambil laporan milik siswa bimbingan guru
        $query = DailyReport::with([
            'student',
            'entries.habit',
            'review',
        ])
        ->whereHas('student', function ($q) use ($guruId) {
            $q->where('guru_pembimbing_id', $guruId)
              ->where('role', 'STUDENT');
        });

        // Pencarian berdasarkan nama atau NISN siswa
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan tanggal laporan
        if ($request->filled('tanggal')) {
            $query->whereDate('report_date', $request->tanggal);
        }

        // Filter berdasarkan status laporan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Statistik berdasarkan filter yang dipilih
        $totalLaporan = (clone $query)->count();

        $totalDraft = (clone $query)
            ->where('status', 'DRAFT')
            ->count();

        $totalMenungguPemeriksaan = (clone $query)
            ->where('status', 'SUBMITTED')
            ->count();

        $totalSelesaiDiperiksa = (clone $query)
            ->where('status', 'REVIEWED')
            ->count();

        // Mengambil daftar laporan
        $aktivitas = $query
            ->orderByDesc('report_date')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('guru.aktivitas.index', compact(
            'aktivitas',
            'totalLaporan',
            'totalDraft',
            'totalMenungguPemeriksaan',
            'totalSelesaiDiperiksa'
        ));
    }
    public function show($id)
    {
        $guruId = auth()->id();

        $laporan = DailyReport::with([
            'student',
            'entries.habit',
            'review',
        ])
        ->whereHas('student', function ($query) use ($guruId) {
            $query->where('guru_pembimbing_id', $guruId)
                  ->where('role', 'STUDENT');
        })
        ->findOrFail($id);

        // Menghitung progres kebiasaan
        $totalKebiasaan = $laporan->entries->count();

        $kebiasaanSelesai = $laporan->entries
            ->where('is_completed', true)
            ->count();

        $persentase = $totalKebiasaan > 0
            ? round(($kebiasaanSelesai / $totalKebiasaan) * 100)
            : 0;

        return view('guru.aktivitas.detail', compact(
            'laporan',
            'totalKebiasaan',
            'kebiasaanSelesai',
            'persentase'
        ));
    }
}
