<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
  public function index()
    {
        $totalSiswa = User::where('role', 'STUDENT')->count();

        $totalGuru = User::where('role', 'TEACHER')->count();

        $siswaTerbimbing = 0;

        $siswaBelumTerbimbing = $totalSiswa;

        $siswaMengisiHariIni = 0;
        $siswaBelumMengisiHariIni = $totalSiswa;
        $totalAktivitasHariIni = 0;

        return view('administrator.dashboard.index', compact(
            'totalSiswa',
            'totalGuru',
            'siswaTerbimbing',
            'siswaBelumTerbimbing',
            'siswaMengisiHariIni',
            'siswaBelumMengisiHariIni',
            'totalAktivitasHariIni'
        ));
    }
}
