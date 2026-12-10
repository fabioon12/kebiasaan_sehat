<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\DailyReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class UmpanBalikController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $bulan = $request->input('bulan');

        $query = DailyReport::with([
            'review.teacher',
        ])
            ->where('student_id', Auth::id())
            ->whereHas('review');

        if ($bulan) {
            [$tahun, $nomorBulan] = explode('-', $bulan);

            $query->whereYear('report_date', $tahun)
                ->whereMonth('report_date', $nomorBulan);
        }

        $semuaUmpanBalik = (clone $query)->get();

        $totalUmpanBalik = $semuaUmpanBalik->count();

        $totalBaik = $semuaUmpanBalik
            ->filter(fn ($laporan) =>
                $laporan->review->evaluation === 'BAIK'
            )->count();

        $totalCukup = $semuaUmpanBalik
            ->filter(fn ($laporan) =>
                $laporan->review->evaluation === 'CUKUP'
            )->count();

        $totalPendampingan = $semuaUmpanBalik
            ->filter(fn ($laporan) =>
                $laporan->review->evaluation === 'PERLU_PENDAMPINGAN'
            )->count();

        $umpanBalik = $query
            ->orderByDesc('report_date')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.umpan-balik.index', compact(
            'bulan',
            'umpanBalik',
            'totalUmpanBalik',
            'totalBaik',
            'totalCukup',
            'totalPendampingan'
        ));
    }
}
