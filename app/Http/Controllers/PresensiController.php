<?php

namespace App\Http\Controllers;

use App\Exports\RekapPresensiExport;
use App\Http\Requests\BukaSesiPresensiRequest;
use App\Http\Requests\CheckInPresensiRequest;
use App\Http\Requests\SimpanAbsensiRequest;
use App\Http\Requests\StorePertemuanRequest;
use App\Http\Requests\UpdatePertemuanRequest;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Pertemuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PresensiController extends Controller
{
    // ===================== KHUSUS GURU =====================
    // Guru membuat pertemuan (per kelas + mapel + tanggal), mengisi kehadiran muridnya,
    // lalu melihat rekap per kelas (matriks murid x pertemuan) yang bisa diunduh sebagai Excel.

    /**
     * Daftar pertemuan milik guru yang login (terbaru dulu).
     */
    public function guruIndex()
    {
        $daftarPertemuan = Pertemuan::with(['kelas', 'mapel', 'absensi'])
            ->where('guru_id', Auth::user()->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('guru.presensi.index', compact('daftarPertemuan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.presensi.create', [
            'pertemuan' => null,
            'daftarKelas' => Kelas::orderBy('nama_kelas')->get(),
            'daftarMapelSaya' => Auth::user()->mapelList()->orderBy('nama_mapel')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage: buat pertemuan, lalu lanjut ke form isi absensi.
     */
    public function store(StorePertemuanRequest $request)
    {
        $validatedData = $request->validated();

        abort_unless(
            Auth::user()->mengampuKelasUntukMapel((int) $validatedData['mapel_id'], (int) $validatedData['kelas_id']),
            403,
            'Mata pelajaran yang dipilih bukan mapel yang Anda ampu pada kelas ini.'
        );

        $pertemuan = Pertemuan::create([
            'guru_id' => Auth::user()->id,
            'kelas_id' => $validatedData['kelas_id'],
            'mapel_id' => $validatedData['mapel_id'],
            'tanggal' => $validatedData['tanggal'],
            'topik' => $validatedData['topik'] ?? null,
        ]);

        return redirect()->route('guru.presensi.isi', $pertemuan->id)
            ->with('success', 'Pertemuan dibuat. Sekarang isi kehadiran muridnya.');
    }

    /**
     * Show the form for editing the specified resource (tanggal, kelas, mapel, topik).
     */
    public function edit(Pertemuan $pertemuan)
    {
        $this->pastikanPemilik($pertemuan);

        return view('guru.presensi.edit', [
            'pertemuan' => $pertemuan,
            'daftarKelas' => Kelas::orderBy('nama_kelas')->get(),
            'daftarMapelSaya' => Auth::user()->mapelList()->orderBy('nama_mapel')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * Kalau kelasnya diganti, absensi murid yang tidak ada di kelas barunya dihapus.
     */
    public function update(UpdatePertemuanRequest $request, Pertemuan $pertemuan)
    {
        $validatedData = $request->validated();

        abort_unless(
            Auth::user()->mengampuKelasUntukMapel((int) $validatedData['mapel_id'], (int) $validatedData['kelas_id']),
            403,
            'Mata pelajaran yang dipilih bukan mapel yang Anda ampu pada kelas ini.'
        );

        // kelas sebelum diubah (dipakai untuk membereskan absensi kalau kelasnya diganti)
        $kelasLama = (int) $pertemuan->kelas_id;

        $pertemuan->update([
            'kelas_id' => $validatedData['kelas_id'],
            'mapel_id' => $validatedData['mapel_id'],
            'tanggal' => $validatedData['tanggal'],
            'topik' => $validatedData['topik'] ?? null,
        ]);

        if ($kelasLama !== (int) $validatedData['kelas_id']) {
            $muridKelasBaru = User::where('role', 'murid')
                ->where('kelas_id', $validatedData['kelas_id'])
                ->pluck('id');

            $pertemuan->absensi()->whereNotIn('user_id', $muridKelasBaru)->delete();
        }

        return redirect()->route('guru.presensi.isi', $pertemuan->id)
            ->with('success', 'Pertemuan berhasil diperbarui.');
    }

    /**
     * Form isi kehadiran: daftar murid kelas dengan pilihan Hadir/Izin/Sakit/Alfa.
     * Yang sudah pernah diisi ditampilkan tercentang sesuai nilai tersimpannya.
     */
    public function isi(Pertemuan $pertemuan)
    {
        $this->pastikanPemilik($pertemuan);

        $pertemuan->load(['kelas', 'mapel']);

        // murid di kelas pertemuan ini, urut nama
        $daftarMurid = User::where('role', 'murid')
            ->where('kelas_id', $pertemuan->kelas_id)
            ->orderBy('nama_lengkap')
            ->orderBy('id')
            ->get();

        // absensi yang sudah tersimpan, dicari cepat berdasarkan user_id
        $absensiTersimpan = $pertemuan->absensi->keyBy('user_id');

        return view('guru.presensi.isi', compact('pertemuan', 'daftarMurid', 'absensiTersimpan'));
    }

    /**
     * Simpan kehadiran sekaligus untuk semua murid di form (updateOrCreate per murid).
     */
    public function simpan(SimpanAbsensiRequest $request, Pertemuan $pertemuan)
    {
        $validated = $request->validated();
        $isi = $validated['absensi'] ?? [];
        $tersimpan = 0;

        // hanya murid yang memang ada di kelas pertemuan ini yang boleh dicatat
        $muridKelas = User::where('role', 'murid')
            ->where('kelas_id', $pertemuan->kelas_id)
            ->pluck('id')
            ->map(fn ($id) => (int) $id);

        foreach ($isi as $muridId => $baris) {
            $status = trim((string) ($baris['status'] ?? ''));

            // lewati baris dengan status tidak dikenal / murid yang tidak ada di kelas ini
            if (! in_array($status, Absensi::STATUS) || ! $muridKelas->contains((int) $muridId)) {
                continue;
            }

            $keterangan = trim((string) ($baris['keterangan'] ?? ''));

            $pertemuan->absensi()->updateOrCreate(
                ['user_id' => (int) $muridId],
                [
                    'status' => $status,
                    'keterangan' => $keterangan !== '' ? $keterangan : null,
                ]
            );

            $tersimpan++;
        }

        if ($tersimpan === 0) {
            return redirect()->back()->with('error', 'Belum ada kehadiran yang diisi.');
        }

        return redirect()->route('guru.presensi.index')
            ->with('success', "Absensi {$tersimpan} murid berhasil disimpan.");
    }

    /**
     * Remove the specified resource from storage.
     * Absensi murid pada pertemuan ini ikut terhapus (CASCADE).
     */
    public function destroy(Pertemuan $pertemuan)
    {
        $this->pastikanPemilik($pertemuan);

        $pertemuan->delete();

        return redirect()->route('guru.presensi.index')->with('success', 'Pertemuan berhasil dihapus.');
    }

    /**
     * Tampilkan layar kode sesi / QR dinamis untuk diproyeksikan Guru di kelas.
     */
    public function sesi(Pertemuan $pertemuan)
    {
        $this->pastikanPemilik($pertemuan);

        $pertemuan->load(['kelas', 'mapel', 'absensi.user']);

        // Jika belum pernah ada token atau token belum dibuat, guru bisa langsung membukanya dari halaman ini
        $urlCheckIn = $pertemuan->kode_sesi
            ? route('murid.presensi.index', ['kode' => $pertemuan->kode_sesi])
            : null;

        return view('guru.presensi.sesi', compact('pertemuan', 'urlCheckIn'));
    }

    /**
     * Buka atau perbarui kode sesi presensi mandiri dengan durasi tertentu.
     */
    public function bukaSesi(BukaSesiPresensiRequest $request, Pertemuan $pertemuan)
    {
        $durasi = (int) $request->validated()['durasi_menit'];

        $pertemuan->update([
            'kode_sesi' => Pertemuan::buatKodeSesiUnik(),
            'batas_waktu_kode' => now()->addMinutes($durasi),
        ]);

        return redirect()->route('guru.presensi.sesi', $pertemuan->id)
            ->with('success', "Sesi presensi mandiri dibuka selama {$durasi} menit.");
    }

    /**
     * Tutup sesi presensi mandiri secara manual sebelum batas waktu berakhir.
     */
    public function tutupSesi(Pertemuan $pertemuan)
    {
        $this->pastikanPemilik($pertemuan);

        $pertemuan->update([
            'batas_waktu_kode' => now(),
        ]);

        return redirect()->route('guru.presensi.sesi', $pertemuan->id)
            ->with('success', 'Sesi presensi mandiri telah ditutup.');
    }

    /**
     * Rekap presensi satu kelas: matriks murid x pertemuan + total & persentase kehadiran.
     */
    public function rekap(Request $request)
    {
        $kelasId = $request->integer('kelas');
        $kelasDipilih = null;

        // kelas yang pernah dibuatkan pertemuan oleh guru ini
        $daftarKelas = Kelas::whereIn('id', Pertemuan::where('guru_id', Auth::user()->id)->pluck('kelas_id'))
            ->orderBy('nama_kelas')->get();

        if ($kelasId > 0) {
            $kelasDipilih = $daftarKelas->firstWhere('id', $kelasId);
        }

        [$pertemuan, $matriks] = $kelasDipilih ? $this->susunRekap((int) $kelasDipilih->id) : [collect(), collect()];

        return view('guru.presensi.rekap', compact('daftarKelas', 'kelasDipilih', 'pertemuan', 'matriks'));
    }

    /**
     * Unduh rekap presensi satu kelas sebagai Excel.
     */
    public function rekapExport(Request $request)
    {
        $kelas = Kelas::whereIn('id', Pertemuan::where('guru_id', Auth::user()->id)->pluck('kelas_id'))
            ->find($request->integer('kelas'));

        if (! $kelas) {
            return redirect()->route('guru.presensi.rekap')->with('error', 'Pilih kelas yang akan direkap.');
        }

        [$pertemuan, $matriks] = $this->susunRekap((int) $kelas->id);

        return Excel::download(
            new RekapPresensiExport($pertemuan, $matriks),
            'rekap-presensi-' . Str::slug($kelas->nama_kelas) . '.xlsx'
        );
    }

    // ===================== KHUSUS MURID =====================

    /**
     * Presensi milik murid yang login: rekap jumlah Hadir/Izin/Sakit/Alfa + riwayat + check-in mandiri.
     */
    public function muridIndex(Request $request)
    {
        $riwayat = Absensi::with(['pertemuan.mapel', 'pertemuan.guru'])
            ->where('user_id', Auth::user()->id)
            ->get()
            ->filter(fn ($absensi) => $absensi->pertemuan)
            ->sortByDesc(fn ($absensi) => $absensi->pertemuan->tanggal->getTimestamp())
            ->values();

        // rekap per status
        $rekap = array_fill_keys(Absensi::STATUS, 0);
        foreach ($riwayat as $absensi) {
            if (isset($rekap[$absensi->status])) {
                $rekap[$absensi->status]++;
            }
        }

        // tingkat kehadiran = hadir dibagi seluruh pertemuan yang tercatat
        $totalCatatan = array_sum($rekap);
        $persenHadir = $totalCatatan > 0 ? round($rekap['Hadir'] / $totalCatatan * 100, 1) : null;
        $kodePrefill = strtoupper(trim((string) $request->query('kode', '')));

        return view('murid.presensi.index', compact('riwayat', 'rekap', 'persenHadir', 'kodePrefill'));
    }

    /**
     * Check-in presensi mandiri oleh Murid menggunakan kode sesi / QR selama token masih valid.
     */
    public function checkIn(CheckInPresensiRequest $request)
    {
        $user = Auth::user();
        $kode = strtoupper(trim($request->validated()['kode_sesi']));

        $pertemuan = Pertemuan::with(['kelas', 'mapel'])
            ->where('kode_sesi', $kode)
            ->first();

        if (! $pertemuan || ! $pertemuan->sesiAktif()) {
            return redirect()->route('murid.presensi.index')
                ->withInput()
                ->with('error', 'Kode sesi presensi tidak ditemukan atau sudah kedaluwarsa.');
        }

        if (! $user->kelas_id || (int) $pertemuan->kelas_id !== (int) $user->kelas_id) {
            return redirect()->route('murid.presensi.index')
                ->with('error', 'Kode sesi ini bukan untuk kelas Anda.');
        }

        Absensi::updateOrCreate(
            [
                'pertemuan_id' => $pertemuan->id,
                'user_id' => $user->id,
            ],
            [
                'status' => 'Hadir',
                'keterangan' => 'Check-in mandiri via kode sesi',
            ]
        );

        return redirect()->route('murid.presensi.index')
            ->with('success', 'Check-in berhasil! Kehadiran Anda untuk ' . ($pertemuan->mapel->nama_mapel ?? 'pertemuan') . ' tercatat Hadir.');
    }

    // ===================== BANTUAN =====================

    // susun data rekap satu kelas: [daftar pertemuan, baris per murid (status per pertemuan + total)]
    protected function susunRekap(int $kelasId): array
    {
        $pertemuan = Pertemuan::with('mapel')
            ->where('guru_id', Auth::user()->id)
            ->where('kelas_id', $kelasId)
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        if ($pertemuan->isEmpty()) {
            return [$pertemuan, collect()];
        }

        // kunci gabungan supaya satu baris absensi bisa dicari langsung
        $absensi = Absensi::whereIn('pertemuan_id', $pertemuan->pluck('id'))
            ->get()
            ->keyBy(fn ($item) => $item->pertemuan_id . '-' . $item->user_id);

        $matriks = User::where('role', 'murid')
            ->where('kelas_id', $kelasId)
            ->orderBy('nama_lengkap')
            ->orderBy('id')
            ->get()
            ->map(function ($murid) use ($pertemuan, $absensi) {
                $status = [];
                $total = array_fill_keys(Absensi::STATUS, 0);

                foreach ($pertemuan as $item) {
                    $catatan = $absensi->get($item->id . '-' . $murid->id)?->status;
                    $status[] = $catatan;

                    if ($catatan !== null && isset($total[$catatan])) {
                        $total[$catatan]++;
                    }
                }

                $tercatat = array_sum($total);

                return [
                    'murid' => $murid,
                    'status' => $status,
                    'total' => $total,
                    'persen' => $tercatat > 0 ? round($total['Hadir'] / $tercatat * 100, 1) : null,
                ];
            });

        return [$pertemuan, $matriks];
    }

    // pastikan pertemuan milik guru yang login
    protected function pastikanPemilik(Pertemuan $pertemuan): void
    {
        abort_if((int) $pertemuan->guru_id !== (int) Auth::id(), 403, 'Pertemuan ini bukan milik Anda.');
    }
}
