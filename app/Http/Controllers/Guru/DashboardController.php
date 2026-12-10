<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DailyReport;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $guruId = auth()->id();

        // ID seluruh siswa yang dibimbing guru ini
        $siswaIds = User::where('role', 'STUDENT')
            ->where('guru_pembimbing_id', $guruId)
            ->pluck('id');

        // Total siswa bimbingan
        $totalSiswa = $siswaIds->count();

        // Laporan yang sudah dikirim hari ini
        $siswaMengisiHariIni = DailyReport::whereIn('student_id', $siswaIds)
            ->whereDate('report_date', today())
            ->whereIn('status', ['SUBMITTED', 'REVIEWED'])
            ->distinct('student_id')
            ->count('student_id');

        // Siswa yang belum mengisi laporan hari ini
        $siswaBelumMengisiHariIni = max(
            0,
            $totalSiswa - $siswaMengisiHariIni
        );

        // Laporan yang menunggu pemeriksaan guru
        $perluDiperiksa = DailyReport::whereIn('student_id', $siswaIds)
            ->where('status', 'SUBMITTED')
            ->count();

        // Total aktivitas yang diselesaikan hari ini
        $aktivitasSelesaiHariIni = DB::table('daily_habit_entries')
            ->join(
                'daily_reports',
                'daily_habit_entries.daily_report_id',
                '=',
                'daily_reports.id'
            )
            ->whereIn('daily_reports.student_id', $siswaIds)
            ->whereDate('daily_reports.report_date', today())
            ->where('daily_habit_entries.is_completed', true)
            ->count();

        // Laporan terbaru dari siswa bimbingan
        $laporanTerbaru = DailyReport::with('student')
            ->whereIn('student_id', $siswaIds)
            ->orderByDesc('report_date')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('guru.dashboard.index', compact(
            'totalSiswa',
            'siswaMengisiHariIni',
            'siswaBelumMengisiHariIni',
            'perluDiperiksa',
            'aktivitasSelesaiHariIni',
            'laporanTerbaru'
        ));
    }
}
