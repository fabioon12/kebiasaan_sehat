<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Habit;
use App\Models\DailyReport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
public function index()
    {
        $siswaId = Auth::id();
        $hariIni = today();

        // Ambil seluruh kebiasaan yang aktif dari database.
        $habits = Habit::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($habit) {
                // Informasi tampilan tetap mengikuti desain Dashboard.
                $tampilan = [
                    'bangun-pagi' => [
                        'color' => 'orange',
                        'time' => 'Pagi hari',
                        'image' => 'images/habits/bangun-pagi.png',
                    ],
                    'beribadah' => [
                        'color' => 'violet',
                        'time' => 'Setiap hari',
                        'image' => 'images/habits/beribadah.png',
                    ],
                    'berolahraga' => [
                        'color' => 'blue',
                        'time' => 'Pagi / Sore',
                        'image' => 'images/habits/berolahraga.png',
                    ],
                    'makan-sehat-dan-bergizi' => [
                        'color' => 'green',
                        'time' => 'Setiap hari',
                        'image' => 'images/habits/makan-sehat.png',
                    ],
                    'gemar-belajar' => [
                        'color' => 'indigo',
                        'time' => 'Setiap hari',
                        'image' => 'images/habits/gemar-belajar.png',
                    ],
                    'bermasyarakat' => [
                        'color' => 'pink',
                        'time' => 'Setiap hari',
                        'image' => 'images/habits/bermasyarakat.png',
                    ],
                    'tidur-cepat' => [
                        'color' => 'sky',
                        'time' => 'Malam hari',
                        'image' => 'images/habits/tidur-cepat.png',
                    ],
                ];

                $detail = $tampilan[$habit->slug] ?? [
                    'color' => 'emerald',
                    'time' => 'Setiap hari',
                    'image' => 'images/habits/default.png',
                ];

                return array_merge($habit->toArray(), [
                    'color' => $detail['color'],
                    'time' => $detail['time'],
                    'image' => asset($detail['image']),
                ]);
            });

        $totalKebiasaan = $habits->count();

        // Ambil laporan siswa untuk hari ini.
        $laporanHariIni = DailyReport::with('entries.habit')
            ->where('student_id', $siswaId)
            ->whereDate('report_date', $hariIni)
            ->first();

        // Ambil entri yang sudah selesai.
        $entriSelesaiHariIni = collect();

        if ($laporanHariIni) {
            $entriSelesaiHariIni = $laporanHariIni->entries
                ->where('is_completed', true);
        }

        $selesaiHariIni = $entriSelesaiHariIni->count();

        // Menggunakan sort_order karena kartu Dashboard
        // yang sekarang memeriksa index + 1.
        $kebiasaanSelesai = $entriSelesaiHariIni
            ->map(function ($entry) {
                return $entry->habit?->sort_order;
            })
            ->filter()
            ->values()
            ->all();

        // Ambil laporan selama 7 hari terakhir.
        $tanggalMulai = $hariIni->copy()->subDays(6);

        $laporanMingguan = DailyReport::with('entries')
            ->where('student_id', $siswaId)
            ->whereBetween('report_date', [
                $tanggalMulai->toDateString(),
                $hariIni->toDateString(),
            ])
            ->get()
            ->keyBy(function ($laporan) {
                return Carbon::parse($laporan->report_date)
                    ->toDateString();
            });

        $namaHari = [
            'Monday' => 'Sen',
            'Tuesday' => 'Sel',
            'Wednesday' => 'Rab',
            'Thursday' => 'Kam',
            'Friday' => 'Jum',
            'Saturday' => 'Sab',
            'Sunday' => 'Min',
        ];

        $aktivitasMingguan = collect();

        for ($i = 0; $i < 7; $i++) {
            $tanggal = $tanggalMulai->copy()->addDays($i);
            $tanggalKey = $tanggal->toDateString();

            $laporan = $laporanMingguan->get($tanggalKey);

            $jumlahSelesai = $laporan
                ? $laporan->entries->where('is_completed', true)->count()
                : 0;

            $aktivitasMingguan->push([
                'hari' => $namaHari[$tanggal->format('l')],
                'jumlah' => $jumlahSelesai,
            ]);
        }

        // Hitung streak: hari berurutan dengan seluruh
        // kebiasaan aktif telah diselesaikan.
        $streak = 0;

        if ($totalKebiasaan > 0) {
            $tanggalStreak = $hariIni->copy();

            // Jika hari ini belum lengkap, mulai pemeriksaan
            // dari hari sebelumnya.
            $laporanHariIniLengkap = $laporanHariIni
                && $laporanHariIni->entries
                    ->where('is_completed', true)
                    ->count() >= $totalKebiasaan;

            if (!$laporanHariIniLengkap) {
                $tanggalStreak->subDay();
            }

            while (true) {
                $laporan = DailyReport::with('entries')
                    ->where('student_id', $siswaId)
                    ->whereDate('report_date', $tanggalStreak)
                    ->first();

                if (!$laporan) {
                    break;
                }

                $jumlahSelesai = $laporan->entries
                    ->where('is_completed', true)
                    ->count();

                if ($jumlahSelesai < $totalKebiasaan) {
                    break;
                }

                $streak++;
                $tanggalStreak->subDay();
            }
        }

        return view('siswa.dashboard.index', compact(
            'habits',
            'laporanHariIni',
            'selesaiHariIni',
            'kebiasaanSelesai',
            'aktivitasMingguan',
            'streak'
        ));
    }
}
