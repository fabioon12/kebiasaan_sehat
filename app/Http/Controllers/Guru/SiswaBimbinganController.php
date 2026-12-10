<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;


class SiswaBimbinganController extends Controller
{
    public function index(Request $request)
    {
        $guruId = auth()->id();

        // Query hanya siswa yang dibimbing oleh guru yang sedang login.
        $query = User::query()
            ->where('role', 'STUDENT')
            ->where('guru_pembimbing_id', $guruId);

        // Statistik jumlah seluruh siswa bimbingan.
        $totalSiswa = (clone $query)->count();

        // Pencarian nama, NISN, atau email.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kelas.
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        // Daftar siswa dengan pagination.
        $siswa = $query
            ->orderBy('kelas')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('guru.siswa.index', compact(
            'siswa',
            'totalSiswa'
        ));
    }
}
