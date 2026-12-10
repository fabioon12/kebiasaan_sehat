<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GuruPembimbingController extends Controller
{
 public function index(Request $request)
    {
        // Mengambil guru yang sudah disetujui
        $guru = User::where('role', 'TEACHER')
            ->where('status_verifikasi', 'APPROVED')
            ->withCount([
                'siswaBimbingan as siswa_bimbingan_count'
            ])
            ->orderBy('name')
            ->get();

        // Statistik siswa
        $totalSiswa = User::where('role', 'STUDENT')->count();

        $totalBelumDibimbing = User::where('role', 'STUDENT')
            ->whereNull('guru_pembimbing_id')
            ->count();

        // Query daftar siswa
        $query = User::where('role', 'STUDENT')
            ->with('guruPembimbing');

        // Pencarian siswa
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // Filter status pembimbing
        if ($request->status === 'assigned') {
            $query->whereNotNull('guru_pembimbing_id');
        } elseif ($request->status === 'unassigned') {
            $query->whereNull('guru_pembimbing_id');
        }

        $siswa = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('administrator.guru-pembimbing.index', compact(
            'guru',
            'siswa',
            'totalSiswa',
            'totalBelumDibimbing'
        ));
    }

    public function update(Request $request, $siswa)
    {
        $request->validate([
            'guru_pembimbing_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', 'TEACHER')
                        ->where('status_verifikasi', 'APPROVED');
                }),
            ],
        ]);

        DB::transaction(function () use ($request, $siswa) {

            $dataSiswa = User::where('role', 'STUDENT')
                ->lockForUpdate()
                ->findOrFail($siswa);

            $guruBaruId = $request->filled('guru_pembimbing_id')
                ? $request->guru_pembimbing_id
                : null;

            // Tidak ada perubahan
            if ((string) $dataSiswa->guru_pembimbing_id === (string) $guruBaruId) {
                return;
            }

            // Menutup riwayat pembimbing sebelumnya
            DB::table('teacher_student_assignments')
                ->where('student_id', $dataSiswa->id)
                ->whereNull('ended_at')
                ->update([
                    'ended_at' => now(),
                    'updated_at' => now(),
                ]);

            // Menyimpan riwayat pembimbing baru
            if ($guruBaruId) {
                DB::table('teacher_student_assignments')->insert([
                    'student_id' => $dataSiswa->id,
                    'teacher_id' => $guruBaruId,
                    'assigned_by' => auth()->id(),
                    'started_at' => now(),
                    'ended_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Memperbarui pembimbing aktif
            $dataSiswa->guru_pembimbing_id = $guruBaruId;
            $dataSiswa->save();
        });

        return redirect()
            ->route('administrator.guru-pembimbing.index')
            ->with('success', 'Penugasan guru pembimbing berhasil diperbarui.');
    }
}
