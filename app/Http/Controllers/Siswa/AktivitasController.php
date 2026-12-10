<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyReport;
use App\Models\DailyHabitEntry;
use App\Models\Habit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class AktivitasController extends Controller
{
    public function index()
    {
        $siswaId = Auth::id();

        $waktuSekarang = now();
        $tanggalHariIni = $waktuSekarang->toDateString();

        $kebiasaan = Habit::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $laporan = DailyReport::with('entries.habit')
            ->where('student_id', $siswaId)
            ->whereDate('report_date', $tanggalHariIni)
            ->first();

        $entri = $laporan
            ? $laporan->entries->keyBy('habit_id')
            : collect();

        return view('siswa.aktivitas.index', compact(
            'kebiasaan',
            'laporan',
            'entri',
            'tanggalHariIni',
            'waktuSekarang'
        ));
    }

    /**
     * Menyimpan draft atau mengirim laporan aktivitas.
     */
    public function store(Request $request)
    {
        $siswaId = Auth::id();
        $tanggalHariIni = today()->toDateString();

        $request->validate([
            'aksi' => ['required', 'in:draft,submit'],
            'general_notes' => ['nullable', 'string', 'max:2000'],

            'entries' => ['nullable', 'array'],
            'entries.*.is_completed' => ['nullable', 'boolean'],
            'entries.*.activity_time' => [
                'nullable',
                'date_format:H:i',
            ],
            'entries.*.notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'entries.*.evidence' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'aksi.required' => 'Silakan pilih tindakan penyimpanan.',
            'aksi.in' => 'Tindakan yang dipilih tidak valid.',
            'entries.*.activity_time.date_format' => 'Format waktu aktivitas harus jam dan menit.',
            'entries.*.evidence.image' => 'Bukti aktivitas harus berupa gambar.',
            'entries.*.evidence.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'entries.*.evidence.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Ambil seluruh kebiasaan aktif.
        $kebiasaan = Habit::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($kebiasaan->isEmpty()) {
            return redirect()
                ->back()
                ->with('error', 'Data kebiasaan belum tersedia.')
                ->withInput();
        }

        // Periksa laporan hari ini milik siswa.
        $laporan = DailyReport::where('student_id', $siswaId)
            ->whereDate('report_date', $tanggalHariIni)
            ->first();

        // Laporan yang sudah dikirim atau diperiksa tidak boleh diubah.
        if ($laporan && $laporan->status !== 'DRAFT') {
            return redirect()
                ->route('siswa.aktivitas.index')
                ->with('error', 'Laporan hari ini sudah dikirim dan tidak dapat diubah.');
        }

        // Pastikan hanya ID kebiasaan aktif yang boleh dikirim.
        $entriesInput = $request->input('entries', []);

        $idKebiasaanAktif = $kebiasaan
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        foreach (array_keys($entriesInput) as $habitId) {
            if (!in_array((string) $habitId, $idKebiasaanAktif, true)) {
                throw ValidationException::withMessages([
                    'entries' => 'Terdapat data kebiasaan yang tidak valid.',
                ]);
            }
        }

        DB::transaction(function () use (
            $request,
            $siswaId,
            $tanggalHariIni,
            $kebiasaan,
            $entriesInput,
            &$laporan
        ) {
            // Buat laporan baru atau gunakan draft yang sudah ada.
            if (!$laporan) {
                $laporan = new DailyReport();
                $laporan->student_id = $siswaId;
                $laporan->report_date = $tanggalHariIni;
            }

            $laporan->general_notes = $request->input('general_notes');

            if ($request->aksi === 'submit') {
                $laporan->status = 'SUBMITTED';
                $laporan->submitted_at = now();
            } else {
                $laporan->status = 'DRAFT';
                $laporan->submitted_at = null;
            }

            $laporan->save();

            // Simpan satu entri untuk setiap kebiasaan aktif.
            foreach ($kebiasaan as $habit) {
                $data = $entriesInput[$habit->id] ?? [];

                $entry = DailyHabitEntry::firstOrNew([
                    'daily_report_id' => $laporan->id,
                    'habit_id' => $habit->id,
                ]);

                $entry->is_completed = (bool) (
                    $data['is_completed'] ?? false
                );

                $entry->activity_time = $data['activity_time'] ?? null;
                $entry->notes = $data['notes'] ?? null;

                // Simpan foto bukti jika siswa mengunggah foto baru.
                if (
                    $request->hasFile("entries.{$habit->id}.evidence")
                ) {
                    $fotoBaru = $request->file(
                        "entries.{$habit->id}.evidence"
                    );

                    $pathBaru = $fotoBaru->store(
                        'bukti-aktivitas/' . $siswaId,
                        'public'
                    );

                    // Hapus bukti lama setelah foto baru tersimpan.
                    if ($entry->evidence) {
                        Storage::disk('public')->delete($entry->evidence);
                    }

                    $entry->evidence = $pathBaru;
                }

                $entry->save();
            }
        });

        if ($request->aksi === 'submit') {
            return redirect()
                ->route('siswa.aktivitas.index')
                ->with('success', 'Laporan aktivitas harian berhasil dikirim kepada guru.');
        }

        return redirect()
            ->route('siswa.aktivitas.index')
            ->with('success', 'Aktivitas harian berhasil disimpan sebagai draft.');
    }

    /**
     * Menyimpan aktivitas sebagai draft atau mengirim laporan.
     */

    public function catat(Request $request, Habit $habit)
    {
        $siswaId = Auth::id();

        // Pastikan kebiasaan masih aktif.
        abort_unless($habit->is_active, 404);

        // Waktu diambil dari server, bukan dari browser.
        $waktuSekarang = now();
        $jamSekarang = $waktuSekarang->format('H:i:s');
        $tanggalHariIni = $waktuSekarang->toDateString();

        // Validasi jadwal pencatatan.
        if (
            !$habit->start_time ||
            !$habit->end_time ||
            $jamSekarang < $habit->start_time ||
            $jamSekarang >= $habit->end_time
        ) {
            return back()->with(
                'error',
                'Waktu pencatatan kebiasaan ini sudah dimulai atau sudah berakhir.'
            );
        }

        // Validasi informasi tambahan.
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
            'evidence' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $pathFoto = null;

        DB::transaction(function () use (
            $siswaId,
            $habit,
            $tanggalHariIni,
            $waktuSekarang,
            $validated,
            $request,
            &$pathFoto
        ) {
            // Cari atau buat laporan harian siswa.
            $laporan = DailyReport::firstOrCreate(
                [
                    'student_id' => $siswaId,
                    'report_date' => $tanggalHariIni,
                ],
                [
                    'status' => 'DRAFT',
                ]
            );

            // Kunci laporan selama proses pencatatan.
            $laporan = DailyReport::whereKey($laporan->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Laporan yang sudah dikirim atau dinilai tidak boleh diubah.
            if ($laporan->status !== 'DRAFT') {
                throw ValidationException::withMessages([
                    'habit' => 'Laporan hari ini sudah dikirim dan tidak dapat diubah.',
                ]);
            }

            // Cegah pencatatan ganda.
            $sudahDicatat = DailyHabitEntry::where(
                'daily_report_id',
                $laporan->id
            )->where('habit_id', $habit->id)->exists();

            if ($sudahDicatat) {
                throw ValidationException::withMessages([
                    'habit' => 'Kebiasaan ini sudah berhasil dicatat hari ini.',
                ]);
            }

            // Simpan foto bukti jika tersedia.
            if ($request->hasFile('evidence')) {
                $pathFoto = $request->file('evidence')->store(
                    'bukti-aktivitas/' . $siswaId,
                    'public'
                );
            }

            // Simpan entri dengan waktu aktual dari server.
            $entry = new DailyHabitEntry();

            $entry->daily_report_id = $laporan->id;
            $entry->habit_id = $habit->id;
            $entry->is_completed = true;
            $entry->activity_time = null;
            $entry->recorded_at = $waktuSekarang;
            $entry->notes = $validated['notes'] ?? null;
            $entry->evidence = $pathFoto;

            $entry->save();
        });

        return redirect()
            ->route('siswa.aktivitas.index')
            ->with(
                'success',
                'Kebiasaan ' . $habit->name . ' berhasil dicatat pada pukul ' .
                $waktuSekarang->format('H:i') . ' WIB.'
            );
    }

}
