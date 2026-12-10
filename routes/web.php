<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\AktivitasController as SiswaAktivitasController;
use App\Http\Controllers\Siswa\RiwayatAktivitasController as SiswaRiwayatAktivitasController;
use App\Http\Controllers\Siswa\ProgressKebiasaanController as SiswaProgressKebiasaanController;
use App\Http\Controllers\Siswa\LencanaController as SiswaLencanaController;
use App\Http\Controllers\Siswa\UmpanBalikController as SiswaUmpanBalikController;
use App\Http\Controllers\Siswa\ProfilController as SiswaProfilController;

use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\SiswaBimbinganController as GuruSiswaBimbinganController;
use App\Http\Controllers\Guru\DetailAktivitasController as GuruDetailAktivitasController;
use App\Http\Controllers\Guru\MonitoringKebiasaanController as GuruMonitoringKebiasaanController;
use App\Http\Controllers\Guru\PenilaianController as GuruPenilaianController;
use App\Http\Controllers\Guru\RekapitulasiController as GuruRekapitulasiController;
use App\Http\Controllers\Guru\ProfilController as GuruProfilController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\GuruPembimbingController as AdminGuruPembimbingController;
use App\Http\Controllers\Admin\AktivitasSiswaController as AdminAktivitasSiswaController;
use App\Http\Controllers\Admin\KebiasaanController as AdminKebiasaanController;
use App\Http\Controllers\Admin\LaporanAktivitasController as AdminLaporanAktivitasController;



Route::get('/', function () {
    return view('landingpage.index');
})->name('landingpage');


// =====================================================
// HALAMAN GUEST (BELUM LOGIN)
// =====================================================

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [LoginController::class, 'index'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

    // Register
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

});


// =====================================================
// HALAMAN SEMUA PENGGUNA YANG SUDAH LOGIN
// =====================================================

    Route::middleware('auth')->group(function () {
        // Logout
        Route::post('/logout', [LoginController::class, 'logout'])
            ->name('logout');
    });


// =====================================================
// HALAMAN SISWA
// Hanya role STUDENT yang boleh mengakses
// =====================================================

    Route::middleware(['auth', 'role:STUDENT'])->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/aktivitas', [SiswaAktivitasController::class, 'index'])->name('aktivitas.index');
        Route::post('/aktivitas', [SiswaAktivitasController::class, 'store'])->name('aktivitas.store');
        Route::post('/aktivitas/{habit}/catat', [SiswaAktivitasController::class, 'catat'])->name('aktivitas.catat');

        Route::get('/riwayat', [SiswaRiwayatAktivitasController::class, 'index'])->name('riwayat.index');
        Route::get('/progress-kebiasaan', [SiswaProgressKebiasaanController::class, 'index'])->name('progress.index');
        Route::get('/lencana', [SiswaLencanaController::class, 'index'])->name('lencana.index');
        Route::get('/umpan-balik', [SiswaUmpanBalikController::class, 'index'])->name('umpan-balik.index');
        Route::get('/profil', [SiswaProfilController::class, 'index'])
            ->name('profil.index');

        Route::get('/profil/edit', [SiswaProfilController::class, 'edit'])
            ->name('profil.edit');

        Route::put('/profil', [SiswaProfilController::class, 'update'])
            ->name('profil.update');
    });


// =====================================================
// HALAMAN GURU
// Hanya role TEACHER yang boleh mengakses
// =====================================================

    Route::middleware(['auth', 'role:TEACHER'])->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');

        Route::get('/siswa-bimbingan', [GuruSiswaBimbinganController::class, 'index'])->name('siswa.index');
        
        Route::get('/aktivitas', [GuruDetailAktivitasController::class, 'index'])->name('aktivitas.index');
        Route::get('/aktivitas/{id}', [GuruDetailAktivitasController::class, 'show'])->name('aktivitas.show');

        Route::get('/monitoring', [GuruMonitoringKebiasaanController::class, 'index'])->name('monitoring.index');
        Route::get('/penilaian', [GuruPenilaianController::class, 'index'])->name('penilaian.index');

        Route::get('/penilaian/{id}', [GuruPenilaianController::class, 'create'])->name('penilaian.create');

        Route::post('/penilaian/{id}', [GuruPenilaianController::class, 'store'])->name('penilaian.store');
        Route::get('/rekapitulasi', [GuruRekapitulasiController::class, 'index'])->name('rekapitulasi.index');

        Route::get('/profil', [GuruProfilController::class, 'index'])->name('profil.index');

        Route::put('/profil', [ProfilController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/foto', [GuruProfilController::class, 'updateFoto'])
            ->name('profil.foto.update');

        Route::put('/profil/password', [GuruProfilController::class, 'updatePassword'])
            ->name('profil.password.update');
    });

// =====================================================
// HALAMAN ADMINISTRATOR
// Hanya role ADMINISTRATOR yang boleh mengakses
// =====================================================

    Route::middleware(['auth', 'role:ADMINISTRATOR'])->prefix('administrator')->name('administrator.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        //Data Siswa
        Route::get('/siswa', [AdminSiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/{id}', [AdminSiswaController::class, 'show'])->name('siswa.show');
        Route::get('/siswa/{id}/edit', [AdminSiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/siswa/{id}', [AdminSiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/siswa/{id}', [AdminSiswaController::class, 'destroy'])->name('siswa.destroy');
        Route::patch('/siswa/{id}/approve', [AdminSiswaController::class, 'approve'])->name('siswa.approve');
        Route::patch('/siswa/{id}/reject', [AdminSiswaController::class, 'reject'])->name('siswa.reject');

        //Data Guru
        Route::get('/guru', [AdminGuruController::class, 'index'])->name('guru.index');
        Route::get('/guru/{id}', [AdminGuruController::class, 'show'])->name('guru.show');
        Route::get('/guru/{id}/edit', [AdminGuruController::class, 'edit'])->name('guru.edit');
        Route::put('/guru/{id}', [AdminGuruController::class, 'update'])->name('guru.update');
        Route::delete('/guru/{id}', [AdminGuruController::class, 'destroy'])->name('guru.destroy');

        //Guru Pembimbing
        Route::get('/guru-pembimbing', [AdminGuruPembimbingController::class,'index'])->name('guru-pembimbing.index');
        Route::patch('/guru-pembimbing/{siswa}', [AdminGuruPembimbingController::class,'update'])->name('guru-pembimbing.update');

        Route::get('/aktivitas-siswa', [AdminAktivitasSiswaController::class, 'index'])
            ->name('aktivitas-siswa.index');

        Route::get('/aktivitas-siswa/{laporan}', [AdminAktivitasSiswaController::class, 'show'])
            ->name('aktivitas-siswa.show');

        Route::get('/kebiasaan', [AdminKebiasaanController::class, 'index'])
            ->name('kebiasaan.index');

        Route::put('/kebiasaan/{kebiasaan}', [AdminKebiasaanController::class, 'update'])
            ->name('kebiasaan.update');

        Route::patch('/kebiasaan/{kebiasaan}/status', [AdminKebiasaanController::class, 'toggleStatus'])
            ->name('kebiasaan.toggle-status');
        
        Route::get('/laporan-aktivitas', [AdminLaporanAktivitasController::class, 'index'])
            ->name('laporan-aktivitas.index');

        Route::get('/laporan-aktivitas/{laporan}', [AdminLaporanAktivitasController::class, 'show'])
            ->name('laporan-aktivitas.show');
            });