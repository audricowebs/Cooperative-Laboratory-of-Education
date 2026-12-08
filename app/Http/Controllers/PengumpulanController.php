<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengumpulanRequest;
use App\Http\Requests\UpdatePengumpulanRequest;
use App\Models\Kelompok;
use App\Models\Pengumpulan;
use App\Models\RiwayatPengumpulan;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengumpulanController extends Controller
{
    // ===================== KHUSUS MURID =====================
    // Data: pengumpulan (docs: Kumpul tugas)

    /**
     * Form kumpul tugas: link_tugas, berkas, catatan_siswa.
     */
    public function create(Tugas $tugas)
    {
        $this->authorize('kumpul', $tugas);

        // kalau murid tidak boleh mengumpulkan tugas ini, langsung dialihkan
        if ($tolak = $this->tolak($tugas)) {
            return $tolak;
        }

        $tugas->load(['mapel', 'guru']);

        return view('murid.pengumpulan.create', compact('tugas'));
    }

    /**
     * Halaman "Nilai Saya": rekap semua nilai pengumpulan milik murid ini
     * (yang dikirim sendiri maupun yang dikumpulkan kelompoknya).
     */
    public function nilaiSaya()
    {
        $user = Auth::user();

        $daftarPengumpulan = Pengumpulan::with(['tugas.mapel', 'kelompok', 'riwayat'])
            ->where(function ($query) use ($user) {
                $query->where('siswa_id', $user->id)
                    ->orWhereHas('kelompok.anggotaKelompok', fn ($q) => $q->where('user_id', $user->id));
            })
            ->get()
            // paling atas = tugas dengan tenggat paling baru
            ->sortByDesc(fn ($pengumpulan) => $pengumpulan->tugas->tenggat->getTimestamp())
            ->values();

        // ringkasan buat kartu statistik di atas
        $yangDinilai = $daftarPengumpulan->whereNotNull('nilai');
        $jumlahDinilai = $yangDinilai->count();
        $jumlahBelum = $daftarPengumpulan->count() - $jumlahDinilai;
        $rataNilai = $jumlahDinilai > 0 ? $yangDinilai->avg('nilai') : null;

        return view('murid.nilai.index', compact('daftarPengumpulan', 'jumlahDinilai', 'jumlahBelum', 'rataNilai'));
    }

    /**
     * Simpan pengumpulan.
     * status = "Selesai" jika waktu_kumpul <= tenggat, "Terlambat" jika lewat.
     */
    public function store(StorePengumpulanRequest $request, Tugas $tugas)
    {
        $this->authorize('kumpul', $tugas);

        if ($tolak = $this->tolak($tugas)) {
            return $tolak;
        }

        $user = Auth::user();
        $validatedData = $request->validated();

        // kalau input file berkas ada, proses simpan file ke disk privat (local)
        if ($request->file('berkas')) {
            $berkas = $request->file('berkas');
            $namaBerkas = time() . '_' . $user->id . '.' . $berkas->getClientOriginalExtension();
            Storage::disk('local')->putFileAs('berkas-tugas', $berkas, $namaBerkas);
            $validatedData['berkas'] = 'berkas-tugas/' . $namaBerkas;
        }

        // kelompok_id terisi jika tugas berjenis Kelompok, kosong jika Individu
        $kelompokId = null;
        if ($tugas->jenis == 'Kelompok') {
            $kelompokId = $this->kelompokMurid($tugas)->id;
        }

        $waktuKumpul = now();

        DB::transaction(function () use ($tugas, $user, $kelompokId, $validatedData, $waktuKumpul) {
            $pengumpulan = Pengumpulan::create([
                'tugas_id' => $tugas->id,
                'kelas_id' => $user->kelas_id,
                'siswa_id' => $user->id,
                'kelompok_id' => $kelompokId,
                'link_tugas' => $validatedData['link_tugas'] ?? null,
                'berkas' => $validatedData['berkas'] ?? null,
                'catatan_siswa' => $validatedData['catatan_siswa'] ?? null,
                'waktu_kumpul' => $waktuKumpul,
                // Selesai kalau waktu kumpul sebelum atau sama dengan tenggat
                'status' => $waktuKumpul->lessThanOrEqualTo($tugas->tenggat) ? 'Selesai' : 'Terlambat',
                'status_pengumpulan' => Pengumpulan::STATUS_MENUNGGU_NILAI,
            ]);

            RiwayatPengumpulan::create([
                'pengumpulan_id' => $pengumpulan->id,
                'user_id' => $user->id,
                'versi' => 1,
                'link_tugas' => $pengumpulan->link_tugas,
                'berkas' => $pengumpulan->berkas,
                'catatan_siswa' => $pengumpulan->catatan_siswa,
                'waktu_unggah' => $waktuKumpul,
            ]);
        });

        return redirect()->route('murid.tugas.index')->with('success', 'Tugas berhasil dikumpulkan.');
    }

    /**
     * Form revisi pengumpulan: perbaiki link/berkas/catatan.
     * Bisa dilakukan sebelum dinilai guru, atau saat guru meminta revisi.
     */
    public function edit(Pengumpulan $pengumpulan)
    {
        $pengumpulan->loadMissing('tugas');
        $this->authorize('revisiPengumpulan', [$pengumpulan->tugas, $pengumpulan]);

        if ($tolak = $this->tolakSudahDinilai($pengumpulan)) {
            return $tolak;
        }

        $pengumpulan->load(['tugas.mapel', 'tugas.guru', 'riwayat.pengunggah']);
        $tugas = $pengumpulan->tugas;

        return view('murid.pengumpulan.edit', compact('tugas', 'pengumpulan'));
    }

    /**
     * Simpan revisi / resubmisi tanpa menghapus bukti pengumpulan sebelumnya.
     */
    public function update(UpdatePengumpulanRequest $request, Pengumpulan $pengumpulan)
    {
        $pengumpulan->loadMissing('tugas');
        $this->authorize('revisiPengumpulan', [$pengumpulan->tugas, $pengumpulan]);

        if ($tolak = $this->tolakSudahDinilai($pengumpulan)) {
            return $tolak;
        }

        $user = Auth::user();
        $validatedData = $request->validated();

        // tetap harus ada jawaban: link diisi, atau ada berkas (baru atau yang lama)
        if (empty($validatedData['link_tugas']) && ! $request->file('berkas') && ! $pengumpulan->berkas) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Isi link atau unggah berkas.');
        }

        // berkas baru disimpan tanpa menghapus berkas lama agar riwayat_pengumpulan tetap utuh
        if ($request->file('berkas')) {
            $berkas = $request->file('berkas');
            $namaBerkas = time() . '_' . $user->id . '_' . uniqid() . '.' . $berkas->getClientOriginalExtension();
            Storage::disk('local')->putFileAs('berkas-tugas', $berkas, $namaBerkas);
            $validatedData['berkas'] = 'berkas-tugas/' . $namaBerkas;
        }

        $waktuUnggah = now();

        DB::transaction(function () use ($pengumpulan, $user, $validatedData, $waktuUnggah) {
            // Jika pengumpulan lama belum punya catatan versi awal, simpan dulu sebagai versi 1
            if ($pengumpulan->riwayat()->doesntExist()) {
                RiwayatPengumpulan::create([
                    'pengumpulan_id' => $pengumpulan->id,
                    'user_id' => $pengumpulan->siswa_id,
                    'versi' => 1,
                    'link_tugas' => $pengumpulan->link_tugas,
                    'berkas' => $pengumpulan->berkas,
                    'catatan_siswa' => $pengumpulan->catatan_siswa,
                    'waktu_unggah' => $pengumpulan->waktu_kumpul ?? $pengumpulan->created_at ?? $waktuUnggah,
                ]);
            }

            $versiBaru = (int) $pengumpulan->riwayat()->max('versi') + 1;
            $linkBaru = $validatedData['link_tugas'] ?? null;
            $berkasBaru = $validatedData['berkas'] ?? $pengumpulan->berkas;
            $catatanBaru = $validatedData['catatan_siswa'] ?? null;

            RiwayatPengumpulan::create([
                'pengumpulan_id' => $pengumpulan->id,
                'user_id' => $user->id,
                'versi' => $versiBaru,
                'link_tugas' => $linkBaru,
                'berkas' => $berkasBaru,
                'catatan_siswa' => $catatanBaru,
                'waktu_unggah' => $waktuUnggah,
            ]);

            $pengumpulan->update([
                'link_tugas' => $linkBaru,
                'berkas' => $berkasBaru,
                'catatan_siswa' => $catatanBaru,
                'status_pengumpulan' => Pengumpulan::STATUS_MENUNGGU_NILAI,
            ]);
        });

        return redirect()->route('murid.tugas.show', $pengumpulan->tugas_id)
            ->with('success', 'Pengumpulan berhasil dikirim ulang dan menunggu pemeriksaan guru.');
    }

    // ===================== BERKAS PRIVAT =====================

    /**
     * Sajikan berkas pengumpulan lewat route ber-otorisasi.
     */
    public function berkas(Pengumpulan $pengumpulan)
    {
        abort_unless($this->bolehLihatBerkas($pengumpulan), 404);

        return $this->berkasPrivat($pengumpulan->berkas);
    }

    /**
     * Sajikan berkas salah satu versi riwayat pengumpulan.
     */
    public function berkasRiwayat(RiwayatPengumpulan $riwayat)
    {
        $pengumpulan = $riwayat->pengumpulan;

        abort_unless($pengumpulan && $this->bolehLihatBerkas($pengumpulan), 404);

        return $this->berkasPrivat($riwayat->berkas);
    }

    // pemilik/anggota kelompok, guru pengampu tugas, dan admin boleh membuka berkas
    protected function bolehLihatBerkas(Pengumpulan $pengumpulan): bool
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return true;
        }

        if ((int) $pengumpulan->siswa_id === (int) $user->id) {
            return true;
        }

        $pengumpulan->loadMissing(['tugas', 'kelompok.anggotaKelompok']);

        if ($pengumpulan->tugas && (int) $pengumpulan->tugas->guru_id === (int) $user->id) {
            return true;
        }

        return $pengumpulan->kelompok
            && $pengumpulan->kelompok->anggotaKelompok->contains('user_id', $user->id);
    }

    // ===================== BANTUAN =====================

    // kelompok milik murid yang login pada tugas ini (null kalau belum punya)
    protected function kelompokMurid(Tugas $tugas)
    {
        return Kelompok::where('tugas_id', $tugas->id)
            ->whereHas('anggotaKelompok', function ($query) {
                $query->where('user_id', Auth::user()->id);
            })->first();
    }

    // cek apakah murid boleh mengumpulkan tugas ini; kalau tidak boleh, kembalikan redirect-nya
    protected function tolak(Tugas $tugas)
    {
        $user = Auth::user();

        // kelas_id wajib terisi di tabel pengumpulan
        if (! $user->kelas_id) {
            return redirect()->route('beranda')->with('error', 'Akun Anda belum memiliki kelas.');
        }

        // sudah dikumpulkan (sendiri, atau oleh anggota kelompoknya)
        if ($user->pengumpulanTugas([$tugas->id])->isNotEmpty()) {
            return redirect()->route('murid.tugas.show', $tugas->id)->with('error', 'Tugas ini sudah dikumpulkan.');
        }

        // tugas kelompok tapi murid belum punya kelompok
        if ($tugas->jenis == 'Kelompok' && ! $this->kelompokMurid($tugas)) {
            return redirect()->route('murid.tugas.show', $tugas->id)->with('error', 'Anda belum tergabung dalam kelompok untuk tugas ini.');
        }

        return null;
    }

    // cek apakah pengumpulan masih bisa direvisi (menunggu nilai atau diminta revisi guru)
    protected function tolakSudahDinilai(Pengumpulan $pengumpulan)
    {
        if (! $pengumpulan->bisaDirevisiMurid()) {
            return redirect()->route('murid.tugas.show', $pengumpulan->tugas_id)
                ->with('error', 'Pengumpulan ini sudah dinilai guru, jadi tidak bisa direvisi lagi.');
        }

        return null;
    }
}
