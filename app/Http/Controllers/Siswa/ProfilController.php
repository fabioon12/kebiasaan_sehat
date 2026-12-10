<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->load('guruPembimbing');

        return view('siswa.profil.index', compact('siswa'));
    }
     public function edit()
    {
        $siswa = Auth::user();

        return view('siswa.profil.edit', compact('siswa'));
    }

    public function update(Request $request)
    {
        $siswa = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($siswa->id),
            ],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => [
                'nullable',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'nisn' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'nisn')->ignore($siswa->id),
            ],
            'kelas' => [
                'nullable',
                Rule::in(['X', 'XI', 'XII']),
            ],
            'jurusan' => ['nullable', 'string', 'max:100'],
            'offering' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'current_password' => [
                'required_with:password',
                'current_password',
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'nisn.unique' => 'NISN tersebut sudah digunakan akun lain.',
            'image.image' => 'File foto harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
            'current_password.required_with' => 'Masukkan password saat ini untuk mengganti password.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        // Simpan foto profil baru jika diunggah.
        if ($request->hasFile('image')) {
            $fotoLama = $siswa->image;

            $validated['image'] = $request->file('image')
                ->store('foto-profil/siswa', 'public');

            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }
        }

        // Password hanya diperbarui jika diisi.
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        unset($validated['current_password']);

        $siswa->update($validated);

        return redirect()
            ->route('siswa.profil.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
