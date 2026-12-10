<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\DailyReport;
use App\Models\Habit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProgressKebiasaanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $bulan = $request->input('bulan', now()->format('Y-m'));

        $awalBulan = Carbon::createFromFormat('Y-m', $bulan)
            ->startOfMonth();

        $akhirBulan = $awalBulan->copy()->endOfMonth();

        // Perhitungan hanya sampai hari ini untuk bulan berjalan.
        $hariIni = now()->startOfDay();

        if ($awalBulan->greaterThan($hariIni)) {
            $jumlahHari = 0;
            $tanggalAkhir = $awalBulan->copy();
        } else {
            $tanggalAkhir = $akhirBulan->greaterThan($hariIni)
                ? $hariIni
                : $akhirBulan;

            $jumlahHari = $awalBulan->diffInDays($tanggalAkhir) + 1;
        }

        // Ambil kebiasaan aktif.
        $kebiasaan = Habit::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Ambil laporan milik siswa pada periode terpilih.
        $laporan = DailyReport::with(['entries.habit'])
            ->where('student_id', Auth::id())
            ->whereBetween('report_date', [
                $awalBulan->toDateString(),
                $tanggalAkhir->toDateString(),
            ])
            ->whereHas('entries')
            ->orderBy('report_date')
            ->get();

        // Ambil seluruh entri yang berhasil dicatat.
        $entriSelesai = $laporan
            ->flatMap->entries
            ->filter(fn ($entry) => $entry->is_completed);

        $totalAktivitas = $entriSelesai->count();

        $jumlahHariAktif = $laporan
            ->filter(fn ($report) => $report->entries
                ->contains(fn ($entry) => $entry->is_completed))
            ->count();

        // Target seluruh kebiasaan selama periode.
        $totalTarget = $jumlahHari * $kebiasaan->count();

        $persentaseKeseluruhan = $totalTarget > 0
            ? round(($totalAktivitas / $totalTarget) * 100)
            : 0;

        // Progress masing-masing kebiasaan.
        $progressKebiasaan = $kebiasaan->map(function ($habit) use (
            $entriSelesai,
            $jumlahHari
        ) {
            $jumlahDicatat = $entriSelesai
                ->where('habit_id', $habit->id)
                ->count();

            $persentase = $jumlahHari > 0
                ? round(($jumlahDicatat / $jumlahHari) * 100)
                : 0;

            return [
                'habit' => $habit,
                'jumlah_dicatat' => $jumlahDicatat,
                'persentase' => min($persentase, 100),
            ];
        });

        // Ringkasan aktivitas setiap tanggal.
        $progressHarian = $laporan->map(function ($report) {
            $jumlahDicatat = $report->entries
                ->where('is_completed', true)
                ->count();

            return [
                'tanggal' => $report->report_date,
                'jumlah_dicatat' => $jumlahDicatat,
            ];
        })->sortByDesc('tanggal')->take(7)->values();

        return view('siswa.progress.index', compact(
            'bulan',
            'jumlahHari',
            'jumlahHariAktif',
            'totalAktivitas',
            'totalTarget',
            'persentaseKeseluruhan',
            'progressKebiasaan',
            'progressHarian'
        ));
    }
}
