<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
      public function index()
    {
        return view('auth.login.index');
    }

    public function login(Request $request)
    {
        // Validasi data login
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Periksa email dan password
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang Anda masukkan salah.',
                ])
                ->onlyInput('email');
        }

        // Regenerasi session setelah login berhasil
        $request->session()->regenerate();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI AKUN SISWA
        |--------------------------------------------------------------------------
        | Siswa hanya dapat login jika status_verifikasi = APPROVED.
        */

        if (
            strtoupper($user->role) === 'STUDENT' &&
            $user->status_verifikasi !== 'APPROVED'
        ) {
            $statusVerifikasi = $user->status_verifikasi;

            // Keluarkan pengguna dari sistem
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Jika akun ditolak administrator
            if ($statusVerifikasi === 'REJECTED') {
                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' => 'Maaf, pendaftaran akun Anda ditolak oleh administrator. Silakan hubungi pihak sekolah.',
                    ]);
            }

            // Jika akun masih menunggu persetujuan
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun Anda belum diverifikasi oleh administrator. Silakan tunggu persetujuan sebelum login.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | PENGALIHAN BERDASARKAN ROLE
        |--------------------------------------------------------------------------
        */

        return match (strtoupper($user->role)) {
            'STUDENT' => redirect()->route('siswa.dashboard')
             ->with('success', 'Selamat datang! Anda berhasil login sebagai Siswa.'),

            'TEACHER' => redirect()->route('guru.dashboard')
            ->with('success', 'Selamat datang! Anda berhasil login sebagai Guru.'),

            'ADMINISTRATOR' => redirect()->route('administrator.dashboard')
             ->with('success', 'Selamat datang! Anda berhasil login sebagai Administrator.'),


            default => $this->logoutInvalidRole($request),
        };
    }

    /**
     * Logout jika role tidak dikenali.
     */
    private function logoutInvalidRole(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Role akun Anda tidak dikenali.',
            ]);
    }

    /**
     * Logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil keluar.');
    }
}
