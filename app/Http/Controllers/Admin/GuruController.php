<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
     public function index(Request $request)
    {
        $query = User::where('role', 'TEACHER');

        // Pencarian nama, NIDN, email, atau mata pelajaran
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nidn', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mapel', 'like', "%{$search}%");
            });
        }

        // Filter status verifikasi
        if ($request->filled('status')) {
            $query->where('status_verifikasi', $request->status);
        }

        $guru = $query->latest()->paginate(10)->withQueryString();

        $totalGuru = User::where('role', 'TEACHER')->count();

        $totalDisetujui = User::where('role', 'TEACHER')
            ->where('status_verifikasi', 'APPROVED')
            ->count();

        $totalPending = User::where('role', 'TEACHER')
            ->where('status_verifikasi', 'PENDING')
            ->count();

        $totalDitolak = User::where('role', 'TEACHER')
            ->where('status_verifikasi', 'REJECTED')
            ->count();

        return view('administrator.guru.index', compact(
            'guru',
            'totalGuru',
            'totalDisetujui',
            'totalPending',
            'totalDitolak'
        ));
    }
    public function show($id)
    {
        $guru = User::where('role', 'TEACHER')->findOrFail($id);

        return view('administrator.guru.show', compact('guru'));
    }
    public function edit($id)
    {
        $guru = User::where('role', 'TEACHER')->findOrFail($id);

        return view('administrator.guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = User::where('role', 'TEACHER')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $guru->id,
            'nidn' => 'nullable|string|max:50',
            'nuptk' => 'nullable|string|max:50',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'no_telepon' => 'nullable|string|max:20',
            'status_verifikasi' => 'required|in:PENDING,APPROVED,REJECTED',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($guru->image && Storage::disk('public')->exists($guru->image)) {
                Storage::disk('public')->delete($guru->image);
            }

            $validated['image'] = $request->file('image')
                ->store('profiles', 'public');
        }

        $guru->update($validated);

        return redirect()
            ->route('administrator.guru.show', $guru->id)
            ->with('success', 'Data guru berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $guru = User::where('role', 'TEACHER')->findOrFail($id);

        $namaGuru = $guru->name;

        // Hapus foto profil jika tersedia
        if ($guru->image && Storage::disk('public')->exists($guru->image)) {
            Storage::disk('public')->delete($guru->image);
        }

        $guru->delete();

        return redirect()
            ->route('administrator.guru.index')
            ->with('success', "Akun guru {$namaGuru} berhasil dihapus.");
    }
}
