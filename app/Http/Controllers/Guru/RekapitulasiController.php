<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
class RekapitulasiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'kelas' => ['nullable', 'in:X,XI,XII'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $guruId = auth()->id();

        // Periode default: bulan berjalan
        $tanggalMulai = $request->input(
            'tanggal_mulai',
            now()->startOfMonth()->toDateString()
        );

        $tanggalAkhir = $request->input(
            'tanggal_akhir',
            now()->endOfMonth()->toDateString()
        );

        $kelas = $request->input('kelas');
        $search = $request->input('search');

        // Hanya siswa yang menjadi tanggung jawab guru login
        $siswaQuery = User::query()
            ->where('role', 'STUDENT')
            ->where('guru_pembimbing_id', $guruId);

        if ($kelas) {
            $siswaQuery->where('kelas', $kelas);
        }

        if ($search) {
            $siswaQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        $siswaIds = (clone $siswaQuery)->pluck('id');

        // Ringkasan seluruh laporan dalam periode terpilih
        $laporanQuery = DB::table('daily_reports')
            ->whereIn('student_id', $siswaIds)
            ->whereBetween('report_date', [$tanggalMulai, $tanggalAkhir])
            ->whereIn('status', ['SUBMITTED', 'REVIEWED']);

        $totalLaporan = (clone $laporanQuery)->count();

        $totalMenunggu = (clone $laporanQuery)
            ->where('status', 'SUBMITTED')
            ->count();

        $totalDinilai = (clone $laporanQuery)
            ->where('status', 'REVIEWED')
            ->count();

        // Menghitung seluruh entri kebiasaan pada laporan periode tersebut
        $rekapEntri = DB::table('daily_habit_entries')
            ->join(
                'daily_reports',
                'daily_habit_entries.daily_report_id',
                '=',
                'daily_reports.id'
            )
            ->whereIn('daily_reports.student_id', $siswaIds)
            ->whereBetween('daily_reports.report_date', [
                $tanggalMulai,
                $tanggalAkhir
            ])
            ->whereIn('daily_reports.status', ['SUBMITTED', 'REVIEWED']);

        $totalEntri = (clone $rekapEntri)->count();

        $totalKebiasaanSelesai = (clone $rekapEntri)
            ->where('daily_habit_entries.is_completed', true)
            ->count();

        $persentaseKeseluruhan = $totalEntri > 0
            ? round(($totalKebiasaanSelesai / $totalEntri) * 100)
            : 0;

        // Rekapitulasi per siswa
        $rekapSiswa = $siswaQuery
            ->select([
                'users.id',
                'users.name',
                'users.nisn',
                'users.kelas',
                'users.jurusan',
                'users.image',
            ])
            ->selectSub(function ($query) use ($tanggalMulai, $tanggalAkhir) {
                $query->from('daily_reports')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('daily_reports.student_id', 'users.id')
                    ->whereBetween('daily_reports.report_date', [
                        $tanggalMulai,
                        $tanggalAkhir
                    ])
                    ->whereIn('daily_reports.status', ['SUBMITTED', 'REVIEWED']);
            }, 'total_laporan')
            ->selectSub(function ($query) use ($tanggalMulai, $tanggalAkhir) {
                $query->from('daily_reports')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('daily_reports.student_id', 'users.id')
                    ->whereBetween('daily_reports.report_date', [
                        $tanggalMulai,
                        $tanggalAkhir
                    ])
                    ->where('daily_reports.status', 'SUBMITTED');
            }, 'laporan_menunggu')
            ->selectSub(function ($query) use ($tanggalMulai, $tanggalAkhir) {
                $query->from('daily_reports')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('daily_reports.student_id', 'users.id')
                    ->whereBetween('daily_reports.report_date', [
                        $tanggalMulai,
                        $tanggalAkhir
                    ])
                    ->where('daily_reports.status', 'REVIEWED');
            }, 'laporan_dinilai')
            ->selectSub(function ($query) use ($tanggalMulai, $tanggalAkhir) {
                $query->from('daily_habit_entries')
                    ->join(
                        'daily_reports',
                        'daily_habit_entries.daily_report_id',
                        '=',
                        'daily_reports.id'
                    )
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('daily_reports.student_id', 'users.id')
                    ->whereBetween('daily_reports.report_date', [
                        $tanggalMulai,
                        $tanggalAkhir
                    ])
                    ->whereIn('daily_reports.status', ['SUBMITTED', 'REVIEWED'])
                    ->where('daily_habit_entries.is_completed', true);
            }, 'kebiasaan_selesai')
            ->selectSub(function ($query) use ($tanggalMulai, $tanggalAkhir) {
                $query->from('daily_habit_entries')
                    ->join(
                        'daily_reports',
                        'daily_habit_entries.daily_report_id',
                        '=',
                        'daily_reports.id'
                    )
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('daily_reports.student_id', 'users.id')
                    ->whereBetween('daily_reports.report_date', [
                        $tanggalMulai,
                        $tanggalAkhir
                    ])
                    ->whereIn('daily_reports.status', ['SUBMITTED', 'REVIEWED']);
            }, 'total_entri')
            ->orderBy('users.name')
            ->paginate(10)
            ->withQueryString();

        // Hitung persentase masing-masing siswa
        $rekapSiswa->getCollection()->transform(function ($siswa) {
            $siswa->persentase = $siswa->total_entri > 0
                ? round(
                    ($siswa->kebiasaan_selesai / $siswa->total_entri) * 100
                )
                : 0;

            return $siswa;
        });

        $totalSiswa = $siswaIds->count();

        return view('guru.rekapitulasi.index', compact(
            'tanggalMulai',
            'tanggalAkhir',
            'kelas',
            'search',
            'totalSiswa',
            'totalLaporan',
            'totalMenunggu',
            'totalDinilai',
            'totalEntri',
            'totalKebiasaanSelesai',
            'persentaseKeseluruhan',
            'rekapSiswa'
        ));
    }
}
