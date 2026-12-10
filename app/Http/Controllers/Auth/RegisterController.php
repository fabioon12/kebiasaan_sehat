<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Throwable;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register.index');
    }

    /**
     * Memproses pendaftaran akun siswa dan guru.
     */

    public function store(Request $request)
    {
        $role = $request->input('role');

        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'role' => [
                'required',
                Rule::in(['STUDENT', 'TEACHER']),
            ],

            // DATA UMUM
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],

            'no_telepon' => [
                'required',
                'string',
                'max:20',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            /*
            |--------------------------------------------------------------------------
            | DATA SISWA
            |--------------------------------------------------------------------------
            */

            'nisn' => [
                'required_if:role,STUDENT',
                'nullable',
                'string',
                'max:20',
                'unique:users,nisn',
            ],

            'jurusan' => [
                'required_if:role,STUDENT',
                'nullable',
                'string',
                'max:255',
            ],

            'kelas' => [
                'required_if:role,STUDENT',
                'nullable',
                Rule::in(['X', 'XI', 'XII']),
            ],

            'offering' => [
                'required_if:role,STUDENT',
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | DATA GURU
            |--------------------------------------------------------------------------
            */

            'nidn' => [
                'required_if:role,TEACHER',
                'nullable',
                'string',
                'max:30',
                'unique:users,nidn',
            ],

            'nuptk' => [
                'nullable',
                'string',
                'max:30',
                'unique:users,nuptk',
            ],

            'mapel' => [
                'required_if:role,TEACHER',
                'nullable',
                'string',
                'max:255',
            ],

        ], [
            'role.required' => 'Silakan pilih jenis akun.',
            'role.in' => 'Jenis akun tidak valid.',

            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',

            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Pilihan jenis kelamin tidak valid.',

            'no_telepon.required' => 'Nomor telepon wajib diisi.',

            // SISWA
            'nisn.required_if' => 'NISN wajib diisi untuk akun siswa.',
            'nisn.unique' => 'NISN sudah digunakan oleh akun lain.',
            'jurusan.required_if' => 'Jurusan wajib diisi.',
            'kelas.required_if' => 'Kelas wajib dipilih.',
            'offering.required_if' => 'Offering wajib diisi.',

            // GURU
            'nidn.required_if' => 'NIDN wajib diisi untuk akun guru.',
            'nidn.unique' => 'NIDN sudah digunakan oleh akun lain.',
            'nuptk.unique' => 'NUPTK sudah digunakan oleh akun lain.',
            'mapel.required_if' => 'Mata pelajaran wajib diisi.',

            // FOTO
            'image.image' => 'File foto harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',

            // PASSWORD
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SUSUN DATA AKUN
        |--------------------------------------------------------------------------
        */

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],

            // DATA PROFIL
            'image' => null,
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'no_telepon' => $validated['no_telepon'],

            // STATUS VERIFIKASI
            'status_verifikasi' => 'PENDING',

            // DATA SISWA
            'nisn' => null,
            'kelas' => null,
            'jurusan' => null,
            'offering' => null,

            // DATA GURU
            'nidn' => null,
            'nuptk' => null,
            'mapel' => null,
        ];

        /*
        |--------------------------------------------------------------------------
        | ISI DATA BERDASARKAN ROLE
        |--------------------------------------------------------------------------
        */

        if ($role === 'STUDENT') {
            $userData['nisn'] = $validated['nisn'];
            $userData['kelas'] = $validated['kelas'];
            $userData['jurusan'] = $validated['jurusan'];
            $userData['offering'] = $validated['offering'];
        }

        if ($role === 'TEACHER') {
            $userData['nidn'] = $validated['nidn'];
            $userData['nuptk'] = $validated['nuptk'] ?? null;
            $userData['mapel'] = $validated['mapel'];
        }

        /*
        |--------------------------------------------------------------------------
        | UPLOAD FOTO PROFIL
        |--------------------------------------------------------------------------
        */

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('profiles', 'public');

            $userData['image'] = $imagePath;
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN AKUN KE DATABASE
        |--------------------------------------------------------------------------
        */

        try {
            $user = DB::transaction(function () use ($userData) {
                return User::create($userData);
            });

        } catch (Throwable $e) {

            // Hapus foto jika penyimpanan akun gagal.
            if (
                $imagePath &&
                Storage::disk('public')->exists($imagePath)
            ) {
                Storage::disk('public')->delete($imagePath);
            }

            Log::error('Registrasi akun gagal: ' . $e->getMessage());

            return back()
                ->withInput($request->except([
                    'password',
                    'password_confirmation',
                    'image',
                ]))
                ->with(
                    'error',
                    'Terjadi kesalahan saat membuat akun. Silakan coba kembali.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT SETELAH BERHASIL
        |--------------------------------------------------------------------------
        */

        $message = $role === 'STUDENT'
            ? 'Pendaftaran berhasil! Akun kamu sedang menunggu verifikasi administrator. Kamu dapat login setelah akun disetujui.'
            : 'Pendaftaran berhasil! Akun guru sedang menunggu verifikasi administrator.';

        return redirect()
            ->route('login')
            ->with('success', $message);
    }

}