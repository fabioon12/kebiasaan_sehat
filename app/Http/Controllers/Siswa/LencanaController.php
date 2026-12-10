<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyReport;
use Illuminate\Support\Facades\Auth;

class LencanaController extends Controller
{
     public function index()
    {
        $laporan = DailyReport::with('entries.habit')
            ->where('student_id', Auth::id())
            ->whereHas('entries', function ($query) {
                $query->where('is_completed', true);
            })
            ->get();

        // Ambil semua aktivitas yang berhasil dicatat.
        $semuaEntri = $laporan
            ->flatMap(fn ($report) => $report->entries)
            ->filter(fn ($entry) => $entry->is_completed);

        // Hitung jumlah pencatatan setiap kebiasaan.
        $jumlahBangunPagi = $semuaEntri
            ->filter(fn ($entry) => $entry->habit?->slug === 'bangun-pagi')
            ->count();

        $jumlahOlahraga = $semuaEntri
            ->filter(fn ($entry) => $entry->habit?->slug === 'berolahraga')
            ->count();

        $jumlahBelajar = $semuaEntri
            ->filter(fn ($entry) => $entry->habit?->slug === 'gemar-belajar')
            ->count();

        // Hitung jumlah tanggal berbeda yang memiliki aktivitas.
        $jumlahHariAktif = $laporan
            ->filter(fn ($report) => $report->entries
                ->contains(fn ($entry) => $entry->is_completed))
            ->pluck('report_date')
            ->map(fn ($date) => $date->format('Y-m-d'))
            ->unique()
            ->count();

        // Katalog dan syarat pencapaian lencana.
        $daftarLencana = [
            [
                'nama' => 'Early Bird',
                'deskripsi' => 'Kamu berhasil membangun kebiasaan bangun pagi.',
                'ikon' => 'sunrise',
                'warna' => 'amber',
                'jumlah' => $jumlahBangunPagi,
                'target' => 5,
                'syarat' => 'Catat kebiasaan Bangun Pagi sebanyak 5 kali.',
            ],
            [
                'nama' => 'Anak Rajin',
                'deskripsi' => 'Kamu konsisten menjalankan kebiasaan baik.',
                'ikon' => 'heart',
                'warna' => 'rose',
                'jumlah' => $jumlahHariAktif,
                'target' => 7,
                'syarat' => 'Catat minimal satu kebiasaan pada 7 hari berbeda.',
            ],
            [
                'nama' => 'Aktif Bergerak',
                'deskripsi' => 'Kamu semakin aktif menjaga kebugaran tubuh.',
                'ikon' => 'activity',
                'warna' => 'blue',
                'jumlah' => $jumlahOlahraga,
                'target' => 5,
                'syarat' => 'Catat kebiasaan Berolahraga sebanyak 5 kali.',
            ],
            [
                'nama' => 'Pintar Belajar',
                'deskripsi' => 'Kamu menunjukkan semangat dalam menuntut ilmu.',
                'ikon' => 'book-open',
                'warna' => 'indigo',
                'jumlah' => $jumlahBelajar,
                'target' => 5,
                'syarat' => 'Catat kebiasaan Gemar Belajar sebanyak 5 kali.',
            ],
        ];

        $lencana = collect($daftarLencana)->map(function ($item) {
            $item['terbuka'] = $item['jumlah'] >= $item['target'];
            $item['progress'] = min(
                100,
                (int) round(($item['jumlah'] / $item['target']) * 100)
            );

            return $item;
        });

        $totalLencana = $lencana->count();
        $lencanaTerbuka = $lencana->where('terbuka', true)->count();
        $lencanaTerkunci = $totalLencana - $lencanaTerbuka;

        return view('siswa.lencana.index', compact(
            'lencana',
            'totalLencana',
            'lencanaTerbuka',
            'lencanaTerkunci'
        ));
    }
}
