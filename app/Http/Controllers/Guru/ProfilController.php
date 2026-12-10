<?php

namespace App\Http\Controllers\Guru;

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
        $guru = Auth::user();

        return view('guru.profil.index', compact('guru'));
    }

    /**
     * Memperbarui informasi profil guru.
     */
    public function update(Request $request)
    {
        $guru = Auth::user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($guru->id),
            ],
            'no_telepon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'jenis_kelamin' => [
                'nullable',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'nidn' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('users', 'nidn')->ignore($guru->id),
            ],
            'nuptk' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('users', 'nuptk')->ignore($guru->id),
            ],
            'mapel' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $guru->update($validated);

        return redirect()
            ->route('guru.profil.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Memperbarui foto profil guru.
     */
    public function updateFoto(Request $request)
    {
        $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $guru = Auth::user();

        // Hapus foto lama jika tersedia
        if ($guru->image && Storage::disk('public')->exists($guru->image)) {
            Storage::disk('public')->delete($guru->image);
        }

        // Simpan foto baru
        $path = $request->file('image')->store('foto-profil/guru', 'public');

        $guru->update([
            'image' => $path,
        ]);

        return redirect()
            ->route('guru.profil.index')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Mengubah password guru.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => [
                'required',
                'current_password',
            ],
            'password_baru' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'password_lama.current_password' => 'Password lama yang dimasukkan tidak sesuai.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $guru = Auth::user();

        $guru->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()
            ->route('guru.profil.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
