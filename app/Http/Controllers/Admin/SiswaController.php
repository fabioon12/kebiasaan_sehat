<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
     public function index(Request $request)
    {
        // Total seluruh siswa
        $totalSiswa = User::where('role', 'STUDENT')->count();

        // Ambil daftar kelas dari kolom offering dan kelas
        $daftarKelas = User::where('role', 'STUDENT')
            ->get(['offering', 'kelas'])
            ->flatMap(function ($user) {
                return [
                    $user->offering,
                    $user->kelas,
                ];
            })
            ->filter()
            ->unique()
            ->sort()
            ->values();

        // Query utama siswa
        $query = User::where('role', 'STUDENT');

        // Pencarian nama, NISN, atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter kelas
        if ($request->filled('kelas')) {
            $kelas = $request->kelas;

            $query->where(function ($q) use ($kelas) {
                $q->where('offering', $kelas)
                    ->orWhere('kelas', $kelas);
            });
        }

        // Pagination
        $siswa = $query
            ->orderBy('name', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Jumlah kelas
        $totalKelas = $daftarKelas->count();

        return view('administrator.siswa.index', compact(
            'siswa',
            'totalSiswa',
            'totalKelas',
            'daftarKelas'
        ));
    }
    public function approve($id)
    {
        $siswa = User::where('role', 'STUDENT')
            ->findOrFail($id);

        $siswa->update([
            'status_verifikasi' => 'APPROVED',
        ]);

        return back()->with(
            'success',
            'Akun siswa berhasil diverifikasi.'
        );
    }
    public function reject($id)
    {
        $siswa = User::where('role', 'STUDENT')
            ->findOrFail($id);

        $siswa->update([
            'status_verifikasi' => 'REJECTED',
        ]);

        return back()->with(
            'success',
            'Pendaftaran siswa berhasil ditolak.'
        );
    }
    public function show($id)
    {
        $siswa = User::where('role', 'STUDENT')
            ->findOrFail($id);

        return view('administrator.siswa.show', compact('siswa'));
    }
    public function edit($id)
    {
        $siswa = User::where('role', 'STUDENT')
            ->findOrFail($id);

        return view('administrator.siswa.edit', compact('siswa'));
    }

    // Memperbarui data siswa
    public function update(Request $request, $id)
    {
        $siswa = User::where('role', 'STUDENT')
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($siswa->id),
            ],

            'nisn' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'nisn')->ignore($siswa->id),
            ],

            'jurusan' => ['required', 'string', 'max:255'],

            'kelas' => ['required', Rule::in(['X', 'XI', 'XII'])],

            'offering' => ['required', 'string', 'max:255'],

            'status_verifikasi' => [
                'required',
                Rule::in(['PENDING', 'APPROVED', 'REJECTED']),
            ],

            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama siswa wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.unique' => 'NISN sudah digunakan akun lain.',
            'jurusan.required' => 'Jurusan wajib dipilih.',
            'kelas.required' => 'Kelas wajib dipilih.',
            'offering.required' => 'Rombongan belajar wajib diisi.',
            'status_verifikasi.required' => 'Status verifikasi wajib dipilih.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Simpan foto baru jika administrator mengunggah foto
        if ($request->hasFile('image')) {
            $oldImage = $siswa->image;

            $validated['image'] = $request->file('image')
                ->store('profiles', 'public');

            // Hapus foto lama setelah foto baru berhasil disimpan
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $siswa->update($validated);

        return redirect()
            ->route('administrator.siswa.show', $siswa->id)
            ->with('success', 'Data siswa berhasil diperbarui.');
    }
    
    public function destroy($id)
    {
        $siswa = User::where('role', 'STUDENT')
            ->findOrFail($id);

        // Simpan informasi siswa untuk pesan notifikasi
        $namaSiswa = $siswa->name;

        // Hapus foto profil jika tersedia
        if ($siswa->image && Storage::disk('public')->exists($siswa->image)) {
            Storage::disk('public')->delete($siswa->image);
        }

        // Hapus akun siswa
        $siswa->delete();

        return redirect()
            ->route('administrator.siswa.index')
            ->with('success', "Akun siswa {$namaSiswa} berhasil dihapus.");
    }

}
