<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DailyReport;
use App\Models\DailyHabitEntry;
use App\Models\Habit;

class RiwayatAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $siswaId = Auth::id();
        $bulan = $request->input('bulan');

        // Ambil laporan milik siswa yang memiliki aktivitas.
        $query = DailyReport::with(['entries.habit'])
            ->withCount('entries')
            ->where('student_id', $siswaId)
            ->whereHas('entries');

        // Filter berdasarkan bulan jika dipilih.
        if ($bulan) {
            [$tahun, $nomorBulan] = explode('-', $bulan);

            $query->whereYear('report_date', $tahun)
                ->whereMonth('report_date', $nomorBulan);
        }

        // Statistik riwayat sesuai filter.
        $totalHari = (clone $query)->count();

        $totalAktivitas = (clone $query)
            ->get()
            ->sum('entries_count');

        // Ambil riwayat dengan pagination.
        $riwayat = $query
            ->orderByDesc('report_date')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.riwayat.index', compact(
            'riwayat',
            'bulan',
            'totalHari',
            'totalAktivitas'
        ));
    }
}
