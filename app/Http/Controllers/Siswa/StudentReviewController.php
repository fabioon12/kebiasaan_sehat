<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentReviewController extends Controller
{
        public function index()
    {
        $siswaId = auth()->id();

        /*
        |--------------------------------------------------------------------------
        | 1. Laporan Aktivitas Hari Ini
        |--------------------------------------------------------------------------
        */

        $tanggalHariIni = today()->toDateString();

        $laporanHariIni = DailyReport::with([
            'entries.habit',
        ])
        ->where('student_id', $siswaId)
        ->whereDate('report_date', $tanggalHariIni)
        ->first();

        // Ambil entri kebiasaan yang sudah selesai
        $entriSelesai = $laporanHariIni
            ? $laporanHariIni->entries
                ->where('is_completed', true)
            : collect();

        // Total kebiasaan selesai hari ini
        $selesaiHariIni = $entriSelesai->count();

        // Ambil urutan kebiasaan yang sudah selesai
        // Digunakan untuk menampilkan tanda centang pada kartu kebiasaan
        $kebiasaanSelesai = $entriSelesai
            ->map(function ($entry) {
                return $entry->habit?->sort_order;
            })
            ->filter()
            ->values()
            ->all();


        /*
        |--------------------------------------------------------------------------
        | 2. Aktivitas Mingguan
        |--------------------------------------------------------------------------
        */

        $awalMinggu = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $akhirMinggu = Carbon::now()->endOfWeek(Carbon::SUNDAY);

        $laporanMingguan = DailyReport::with('entries')
            ->where('student_id', $siswaId)
            ->whereBetween('report_date', [
                $awalMinggu->toDateString(),
                $akhirMinggu->toDateString(),
            ])
            ->get();

        $aktivitasMingguan = collect();

        for ($i = 0; $i < 7; $i++) {

            $tanggal = $awalMinggu->copy()->addDays($i);

            $laporan = $laporanMingguan->first(function ($item) use ($tanggal) {
                return $item->report_date->toDateString() === $tanggal->toDateString();
            });

            $jumlahSelesai = $laporan
                ? $laporan->entries->where('is_completed', true)->count()
                : 0;

            $aktivitasMingguan->push([
                'hari' => $tanggal->translatedFormat('D'),
                'jumlah' => $jumlahSelesai,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 3. Streak Harian
        |--------------------------------------------------------------------------
        |
        | Streak dihitung berdasarkan laporan yang memiliki
        | minimal 7 entri kebiasaan selesai.
        |
        */

        $laporanStreak = DailyReport::withCount([
            'entries as completed_entries_count' => function ($query) {
                $query->where('is_completed', true);
            },
        ])
        ->where('student_id', $siswaId)
        ->whereDate('report_date', '>=', now()->subDays(365)->toDateString())
        ->orderByDesc('report_date')
        ->get();

        $tanggalLengkap = $laporanStreak
            ->filter(function ($laporan) {
                return $laporan->completed_entries_count >= 7;
            })
            ->map(function ($laporan) {
                return $laporan->report_date->toDateString();
            })
            ->unique()
            ->flip();

        // Jika hari ini belum selesai, streak masih bisa dihitung
        // mulai dari hari sebelumnya.
        $tanggalPerhitungan = Carbon::today();

        if (!$tanggalLengkap->has($tanggalPerhitungan->toDateString())) {
            $tanggalPerhitungan->subDay();
        }

        $streak = 0;

        while ($tanggalLengkap->has($tanggalPerhitungan->toDateString())) {
            $streak++;

            $tanggalPerhitungan->subDay();
        }


        /*
        |--------------------------------------------------------------------------
        | 4. Kirim Data ke Dashboard
        |--------------------------------------------------------------------------
        */

        return view('siswa.dashboard.index', compact(
            'laporanHariIni',
            'selesaiHariIni',
            'kebiasaanSelesai',
            'aktivitasMingguan',
            'streak'
        ));
    }
}
