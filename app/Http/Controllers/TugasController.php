<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTugasRequest;
use App\Http\Requests\UpdateTugasRequest;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Tugas;
use App\Models\TugasKelas;
use App\Models\TugasMurid;
use App\Models\User;
use App\Notifications\TugasBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class TugasController extends Controller
{
    // ===================== KHUSUS GURU =====================
    // Data: tugas, tugas_kelas, kelas (docs: Tugas-Tugas guru)

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Tugas::class);

        // guru hanya melihat tugas yang dia buat sendiri
        $daftarTugas = Tugas::with(['mapel', 'tugasKelas.kelas', 'tugasMurid'])
            ->where('guru_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('guru.tugas.index', compact('daftarTugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Tugas::class);

        $guru = Auth::user();
        $daftarMapelSaya = $guru->mapelList()->orderBy('nama_mapel')->get();
        $daftarKelas = $this->daftarKelasUntukGuru($guru, $daftarMapelSaya->pluck('id')->all());
        $daftarMurid = User::with('kelas')->where('role', 'murid')->orderBy('nama_lengkap')->get();

        return view('guru.tugas.create', ['tugas' => null] + compact('daftarKelas', 'daftarMurid', 'daftarMapelSaya'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTugasRequest $request)
    {
        $guru = Auth::user();
        $validatedData = $request->validated();

        $this->authorize('kelolaPadaMapelDanKelas', [
            Tugas::class,
            (int) $validatedData['mapel_id'],
            $validatedData['kelas'] ?? [],
        ]);

        [$kelasDipilih, $muridPerorangan] = $this->hitungPenerima($validatedData);

        // pakai transaction supaya tugas dan penerimanya tersimpan bersamaan
        $tugas = DB::transaction(function () use ($validatedData, $guru, $kelasDipilih, $muridPerorangan) {
            $tugasBaru = Tugas::create([
                'guru_id' => $guru->id,
                'mapel_id' => $validatedData['mapel_id'],
                'judul' => $validatedData['judul'],
                'jenis' => $validatedData['jenis'],
                'tenggat' => Carbon::parse($validatedData['tenggat']),
                'deskripsi' => $validatedData['deskripsi'],
            ]);

            $this->simpanPenerima($tugasBaru, $kelasDipilih, $muridPerorangan);

            return $tugasBaru;
        });

        $penerima = User::where('role', 'murid')
            ->where(function ($query) use ($kelasDipilih, $muridPerorangan) {
                $query->whereIn('kelas_id', $kelasDipilih->all())
                    ->orWhereIn('id', $muridPerorangan->all());
            })
            ->get();

        if ($penerima->isNotEmpty()) {
            Notification::send($penerima, new TugasBaruNotification($tugas));
        }

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    /**
     * Salin tugas: buat duplikat dengan penerima kelas & murid yang sama.
     * Kelompok tidak ikut disalin supaya murid membentuk kelompok baru.
     */
    public function salin(Tugas $tugas)
    {
        $this->authorize('salin', $tugas);

        $tugas->load(['tugasKelas', 'tugasMurid']);

        $salinan = DB::transaction(function () use ($tugas) {
            // replicate tanpa id & timestamp: salinan dianggap tugas baru
            $baru = $tugas->replicate(['id', 'created_at', 'updated_at']);
            $baru->judul = $tugas->judul . ' (Salinan)';
            $baru->save();

            // penerima kelas & murid perorangan ikut disalin
            foreach ($tugas->tugasKelas as $tugasKelas) {
                TugasKelas::create(['tugas_id' => $baru->id, 'kelas_id' => $tugasKelas->kelas_id]);
            }
            foreach ($tugas->tugasMurid as $tugasMurid) {
                TugasMurid::create(['tugas_id' => $baru->id, 'user_id' => $tugasMurid->user_id]);
            }

            return $baru;
        });

        return redirect()->route('guru.tugas.edit', $salinan->id)
            ->with('success', 'Tugas berhasil disalin. Periksa judul dan tenggatnya sebelum dipakai.');
    }

    /**
     * Kalender tenggat tugas milik murid yang login (tampilan bulanan, grid dimulai hari Senin).
     */
    public function kalender(Request $request)
    {
        $user = Auth::user();

        // bulan yang ditampilkan: dari query ?bulan= (format Y-m), kosong/tidak valid = bulan sekarang
        $nilaiBulan = (string) $request->query('bulan', now()->format('Y-m'));

        try {
            // dipaksa tanggal 1 supaya bulan pendek tidak meleset ke bulan berikutnya
            $bulan = preg_match('/^\d{4}-\d{2}$/', $nilaiBulan)
                ? Carbon::parse($nilaiBulan . '-01')->startOfDay()
                : now()->startOfMonth();
        } catch (\Throwable) {
            $bulan = now()->startOfMonth();
        }

        // tugas yang ditujukan ke murid ini pada bulan yang dipilih, dikelompokkan per tanggal
        $tugasPerTanggal = Tugas::with('mapel')
            ->untukMurid($user)
            ->whereBetween('tenggat', [$bulan->copy(), $bulan->copy()->endOfMonth()->endOfDay()])
            ->orderBy('tenggat')
            ->get()
            ->groupBy(fn ($tugas) => $tugas->tenggat->format('Y-m-d'));

        // daftar rapi buat panel di bawah kalender
        $tugasBulan = $tugasPerTanggal->flatten()->sortBy('tenggat')->values();

        // grid kalender: 6 minggu penuh supaya tingginya konsisten antar bulan
        $awal = $bulan->copy()->startOfWeek(Carbon::MONDAY);
        $sel = collect(range(0, 41))->map(fn ($i) => $awal->copy()->addDays($i));

        return view('murid.kalender', [
            'bulan' => $bulan,
            'sel' => $sel,
            'tugasPerTanggal' => $tugasPerTanggal,
            'tugasBulan' => $tugasBulan,
            'hariIni' => now()->format('Y-m-d'),
            'bulanSebelumnya' => $bulan->copy()->subMonth(),
            'bulanBerikutnya' => $bulan->copy()->addMonth(),
        ]);
    }

    /**
     * Display the specified resource.
     * Termasuk pantauan siapa yang sudah / belum mengumpulkan.
     */
    public function show(Tugas $tugas)
    {
        $this->authorize('view', $tugas);

        $tugas->load([
            'mapel', 'guru', 'tugasKelas.kelas', 'tugasMurid.user.kelas',
            'pengumpulan.siswa.kelas', 'pengumpulan.kelompok', 'kelompok.anggotaKelompok.user.kelas',
        ]);
        $jumlahPengumpulan = $tugas->pengumpulan->count();

        // semua murid yang jadi target tugas ini: murid di kelas penerima + murid perorangan yang ditunjuk
        $targetMurid = User::with('kelas')->where('role', 'murid')
            ->where(function ($query) use ($tugas) {
                $query->whereIn('kelas_id', $tugas->tugasKelas->pluck('kelas_id')->all())
                    ->orWhereIn('id', $tugas->tugasMurid->pluck('user_id')->all());
            })
            ->orderBy('nama_lengkap')
            ->get();

        // pengumpulan yang sudah masuk, terbaru di atas (individu: per murid, kelompok: per kelompok)
        $pengumpulanMasuk = $tugas->pengumpulan
            ->filter(fn ($pengumpulan) => $tugas->jenis === 'Kelompok'
                ? $pengumpulan->kelompok_id !== null
                : $pengumpulan->siswa_id !== null)
            ->sortByDesc('waktu_kumpul')
            ->values();

        $belumIndividu = null;
        $belumKelompok = null;
        $tanpaKelompok = null;

        if ($tugas->jenis === 'Kelompok') {
            // kelompok yang belum ada pengumpulannya
            $kelompokSudah = $tugas->pengumpulan->pluck('kelompok_id')->filter()->unique();
            $belumKelompok = $tugas->kelompok
                ->reject(fn ($kelompok) => $kelompokSudah->contains($kelompok->id))
                ->values();

            // murid target yang belum gabung di kelompok manapun pada tugas ini
            $muridDalamKelompok = $tugas->kelompok
                ->flatMap(fn ($kelompok) => $kelompok->anggotaKelompok->pluck('user_id'))
                ->unique();
            $tanpaKelompok = $targetMurid
                ->reject(fn ($murid) => $muridDalamKelompok->contains((int) $murid->id))
                ->values();
        } else {
            // tugas individu: murid yang tidak punya pengumpulan sendiri
            $sudahIds = $tugas->pengumpulan->pluck('siswa_id')->filter()->unique();
            $belumIndividu = $targetMurid
                ->reject(fn ($murid) => $sudahIds->contains((int) $murid->id))
                ->values();
        }

        return view('guru.tugas.show', compact(
            'tugas', 'jumlahPengumpulan', 'pengumpulanMasuk', 'belumIndividu', 'belumKelompok', 'tanpaKelompok'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tugas $tugas)
    {
        $this->authorize('update', $tugas);

        $tugas->load(['tugasKelas', 'tugasMurid']);
        // id kelas & murid yang sudah terpilih (untuk mencentang isian lama)
        $kelasDipilih = $tugas->tugasKelas->pluck('kelas_id')->all();
        $muridDipilih = $tugas->tugasMurid->pluck('user_id')->all();

        $guru = Auth::user();
        $daftarMapelSaya = $guru->mapelList()->orderBy('nama_mapel')->get();
        $daftarKelas = $this->daftarKelasUntukGuru($guru, $daftarMapelSaya->pluck('id')->all());
        $daftarMurid = User::with('kelas')->where('role', 'murid')->orderBy('nama_lengkap')->get();

        return view('guru.tugas.edit', compact('tugas', 'daftarKelas', 'daftarMurid', 'daftarMapelSaya', 'kelasDipilih', 'muridDipilih'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTugasRequest $request, Tugas $tugas)
    {
        $validatedData = $request->validated();

        $this->authorize('kelolaPadaMapelDanKelas', [
            Tugas::class,
            (int) $validatedData['mapel_id'],
            $validatedData['kelas'] ?? [],
        ]);

        [$kelasDipilih, $muridPerorangan] = $this->hitungPenerima($validatedData);

        DB::transaction(function () use ($validatedData, $tugas, $kelasDipilih, $muridPerorangan) {
            $tugas->update([
                'mapel_id' => $validatedData['mapel_id'],
                'judul' => $validatedData['judul'],
                'jenis' => $validatedData['jenis'],
                'tenggat' => Carbon::parse($validatedData['tenggat']),
                'deskripsi' => $validatedData['deskripsi'],
            ]);

            // penerima lama dihapus, lalu diisi ulang sesuai pilihan terbaru
            TugasKelas::where('tugas_id', $tugas->id)->delete();
            TugasMurid::where('tugas_id', $tugas->id)->delete();
            $this->simpanPenerima($tugas, $kelasDipilih, $muridPerorangan);
        });

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     * Penerima, kelompok + anggota, dan seluruh pengumpulan (termasuk nilai) ikut terhapus (CASCADE).
     */
    public function destroy(Tugas $tugas)
    {
        $this->authorize('delete', $tugas);

        $tugas->delete();

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil dihapus.');
    }

    // ===================== KHUSUS MURID =====================
    // Data: tugas, tugas_kelas, mapel, pengumpulan (docs: Tugas-Tugas murid)

    /**
     * Daftar tugas murid (bisa difilter berdasarkan mata pelajaran).
     */
    public function muridIndex(Request $request)
    {
        $user = Auth::user();
        $mapelId = $request->integer('mapel');

        $daftarTugas = Tugas::with(['mapel', 'guru'])->untukMurid($user);

        if ($mapelId > 0) {
            $daftarTugas->where('mapel_id', $mapelId);
        }

        $daftarTugas = $daftarTugas->orderBy('created_at', 'desc')->orderBy('id', 'desc')->get();

        // status pengumpulan murid untuk tiap tugas
        $pengumpulan = $user->pengumpulanTugas($daftarTugas->pluck('id')->all())->keyBy('tugas_id');

        $daftarMapel = Mapel::orderBy('nama_mapel')->get();

        return view('murid.tugas.index', compact('daftarTugas', 'daftarMapel', 'mapelId', 'pengumpulan'));
    }

    /**
     * Detail satu tugas untuk murid.
     */
    public function muridShow(string $id)
    {
        $user = Auth::user();
        $tugas = Tugas::with(['mapel', 'guru'])->findOrFail($id);

        $this->authorize('view', $tugas);

        $pengumpulanSaya = $user->pengumpulanTugas([$tugas->id])->first();
        $pengumpulanSaya?->loadMissing(['siswa', 'riwayat.pengunggah']);

        return view('murid.tugas.show', compact('tugas', 'pengumpulanSaya'));
    }

    // ===================== BANTUAN (dipakai create, store & update) =====================

    // daftar kelas yang memiliki jadwal untuk mapel yang diampu guru (fallback semua kelas jika belum ada jadwal)
    protected function daftarKelasUntukGuru(User $guru, array $mapelIds)
    {
        $kelasIdsTerjadwal = Jadwal::whereIn('mapel_id', $mapelIds)->pluck('kelas_id')->unique();

        if ($kelasIdsTerjadwal->isNotEmpty()) {
            return Kelas::whereIn('id', $kelasIdsTerjadwal)->orderBy('nama_kelas')->get();
        }

        return Kelas::orderBy('nama_kelas')->get();
    }

    // hasilnya [kelas yang dipilih, murid perorangan]
    protected function hitungPenerima(array $validatedData)
    {
        $kelasDipilih = collect($validatedData['kelas'] ?? [])->map(fn ($id) => (int) $id);

        // murid perorangan: buang murid yang kelasnya sudah dipilih (sudah otomatis dapat tugas lewat kelas)
        $muridPerorangan = User::whereIn('id', $validatedData['murid'] ?? [])
            ->where('role', 'murid')
            ->get()
            ->reject(fn ($murid) => $kelasDipilih->contains((int) $murid->kelas_id))
            ->pluck('id');

        return [$kelasDipilih, $muridPerorangan];
    }

    // simpan penerima tugas ke tabel tugas_kelas dan tugas_murid
    protected function simpanPenerima(Tugas $tugas, $kelasDipilih, $muridPerorangan)
    {
        foreach ($kelasDipilih as $kelasId) {
            TugasKelas::create([
                'tugas_id' => $tugas->id,
                'kelas_id' => $kelasId,
            ]);
        }

        foreach ($muridPerorangan as $muridId) {
            TugasMurid::create([
                'tugas_id' => $tugas->id,
                'user_id' => $muridId,
            ]);
        }
    }
}
