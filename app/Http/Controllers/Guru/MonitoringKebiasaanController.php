<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Habit;
use App\Models\User;

use Illuminate\Support\Facades\DB;

class MonitoringKebiasaanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal' => ['nullable', 'date'],
            'kelas' => ['nullable', 'in:X,XI,XII'],
        ]);

        $guruId = auth()->id();
        $tanggal = $request->input('tanggal', today()->toDateString());
        $kelas = $request->input('kelas');

        // Siswa yang menjadi tanggung jawab guru
        $siswaQuery = User::query()
            ->where('role', 'STUDENT')
            ->where('guru_pembimbing_id', $guruId);

        if ($kelas) {
            $siswaQuery->where('kelas', $kelas);
        }

        $totalSiswa = (clone $siswaQuery)->count();

        $siswaIds = (clone $siswaQuery)->pluck('id');

        // Siswa yang sudah mengirim laporan pada tanggal terpilih
        $siswaMengisi = DB::table('daily_reports')
            ->whereIn('student_id', $siswaIds)
            ->whereDate('report_date', $tanggal)
            ->whereIn('status', ['SUBMITTED', 'REVIEWED'])
            ->distinct()
            ->count('student_id');

        $siswaBelumMengisi = max(0, $totalSiswa - $siswaMengisi);

        // Rekap pelaksanaan setiap kebiasaan
        $rekapKebiasaan = DB::table('habits')
            ->leftJoin('daily_habit_entries', 'habits.id', '=', 'daily_habit_entries.habit_id')
            ->leftJoin('daily_reports', function ($join) use ($tanggal, $siswaIds) {
                $join->on('daily_habit_entries.daily_report_id', '=', 'daily_reports.id')
                    ->whereDate('daily_reports.report_date', $tanggal)
                    ->whereIn('daily_reports.status', ['SUBMITTED', 'REVIEWED'])
                    ->whereIn('daily_reports.student_id', $siswaIds);
            })
            ->where('habits.is_active', true)
            ->select(
                'habits.id',
                'habits.name',
                'habits.slug',
                'habits.icon',
                'habits.sort_order',
                DB::raw('COUNT(daily_reports.id) as total_pengisian'),
                DB::raw('SUM(CASE WHEN daily_habit_entries.is_completed = 1 AND daily_reports.id IS NOT NULL THEN 1 ELSE 0 END) as total_selesai')
            )
            ->groupBy(
                'habits.id',
                'habits.name',
                'habits.slug',
                'habits.icon',
                'habits.sort_order'
            )
            ->orderBy('habits.sort_order')
            ->get()
            ->map(function ($habit) use ($totalSiswa) {
                $habit->total_belum = max(
                    0,
                    $totalSiswa - (int) $habit->total_selesai
                );

                $habit->persentase = $totalSiswa > 0
                    ? round(($habit->total_selesai / $totalSiswa) * 100)
                    : 0;

                return $habit;
            });

        // Aktivitas terbaru pada tanggal terpilih
        $aktivitasTerbaru = DB::table('daily_habit_entries')
            ->join('daily_reports', 'daily_habit_entries.daily_report_id', '=', 'daily_reports.id')
            ->join('users', 'daily_reports.student_id', '=', 'users.id')
            ->join('habits', 'daily_habit_entries.habit_id', '=', 'habits.id')
            ->whereIn('daily_reports.student_id', $siswaIds)
            ->whereDate('daily_reports.report_date', $tanggal)
            ->whereIn('daily_reports.status', ['SUBMITTED', 'REVIEWED'])
            ->select(
                'daily_habit_entries.id',
                'daily_habit_entries.is_completed',
                'daily_habit_entries.activity_time',
                'daily_habit_entries.notes',
                'daily_habit_entries.evidence',
                'daily_reports.id as report_id',
                'users.name as nama_siswa',
                'users.kelas',
                'habits.name as nama_kebiasaan'
            )
            ->orderBy('users.name')
            ->orderBy('habits.sort_order')
            ->get();

        return view('guru.monitoring.index', compact(
            'tanggal',
            'kelas',
            'totalSiswa',
            'siswaMengisi',
            'siswaBelumMengisi',
            'rekapKebiasaan',
            'aktivitasTerbaru'
        ));
    }
}
