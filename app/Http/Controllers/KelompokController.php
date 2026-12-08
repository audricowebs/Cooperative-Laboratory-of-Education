<?php

namespace App\Http\Controllers;

use App\Http\Requests\AcakKelompokRequest;
use App\Http\Requests\StoreKelompokRequest;
use App\Http\Requests\UpdateKelompokRequest;
use App\Models\AnggotaKelompok;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Mapel;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KelompokController extends Controller
{
    // ===================== KHUSUS GURU =====================
    // Data: kelompok, anggota_kelompok, tugas, kelas, users (docs: Kelompok guru)

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Kelompok::class);

        // guru hanya melihat kelompok milik tugas yang dia buat sendiri
        $daftarKelompok = Kelompok::with([
            'tugas.mapel',
            'kelas',
            'anggotaKelompok.user',
            'subTugas',
            'pengumpulan',
        ])
            ->whereHas('tugas', function ($query) {
                $query->where('guru_id', Auth::user()->id);
            })
            ->orderBy('tugas_id')
            ->orderBy('nomor')
            ->get();

        return view('guru.kelompok.index', compact('daftarKelompok'));
    }

    /**
     * Detail kelompok untuk Guru: info kelompok, rasio penyelesaian sub-tugas,
     * serta ringkasan kontribusi tiap anggota.
     */
    public function show(Kelompok $kelompok)
    {
        $this->authorize('view', $kelompok);

        $kelompok->load([
            'tugas.mapel',
            'mapel',
            'kelas',
            'anggotaKelompok.user',
            'subTugas.penerima',
            'pengumpulan.siswa',
        ]);

        $rasioSubTugas = $kelompok->rasioPenyelesaianSubTugas();
        $pengumpulanKelompok = $kelompok->pengumpulan->sortByDesc('waktu_kumpul')->first();

        $subTugasPerAnggota = $kelompok->subTugas->groupBy('ditugaskan_ke');

        $kontribusiAnggota = $kelompok->anggotaKelompok->map(function ($anggota) use ($subTugasPerAnggota) {
            $murid = $anggota->user;
            $subList = $subTugasPerAnggota->get($murid->id, collect());
            $totalSub = $subList->count();
            $selesaiSub = $subList->where('status', 'done')->count();

            return [
                'user' => $murid,
                'sub_total' => $totalSub,
                'sub_selesai' => $selesaiSub,
                'sub_persen' => $totalSub > 0 ? round(($selesaiSub / $totalSub) * 100, 1) : null,
            ];
        });

        return view('guru.kelompok.show', compact(
            'kelompok',
            'rasioSubTugas',
            'pengumpulanKelompok',
            'kontribusiAnggota'
        ));
    }

    /**
     * Show the form for creating a new resource.
     * Form: tugas (jenis Kelompok), nomor, kelas, deskripsi, anggota (minimal 2 murid).
     */
    public function create()
    {
        $this->authorize('create', Kelompok::class);

        // hanya tugas milik guru ini yang berjenis Kelompok
        $daftarTugas = Tugas::with('tugasKelas')
            ->where('guru_id', Auth::user()->id)
            ->where('jenis', 'Kelompok')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // daftar murid dipakai untuk kotak pilih anggota (difilter sesuai kelas yang dipilih)
        $daftarMurid = User::with('kelas')->where('role', 'murid')->orderBy('nama_lengkap')->get();

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        return view('guru.kelompok.create', compact('daftarTugas', 'daftarMurid', 'daftarKelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKelompokRequest $request)
    {
        $validatedData = $request->validated();

        $tugas = Tugas::findOrFail($validatedData['tugas_id']);
        $this->authorize('acak', [Kelompok::class, $tugas]);
        abort_unless(
            Auth::user()->mengampuKelasUntukMapel((int) $tugas->mapel_id, (int) $validatedData['kelas_id']),
            403,
            'Anda tidak mengampu mata pelajaran pada kelas ini.'
        );

        // pakai transaction supaya kelompok dan anggotanya tersimpan bersamaan
        DB::transaction(function () use ($validatedData, $tugas) {
            // mapel diambil otomatis dari tugas yang dipilih
            $kelompok = Kelompok::create([
                'tugas_id' => $tugas->id,
                'kelas_id' => $validatedData['kelas_id'],
                'mapel_id' => $tugas->mapel_id,
                'nomor' => $validatedData['nomor'],
                'deskripsi' => $validatedData['deskripsi'],
            ]);

            // satu baris anggota_kelompok untuk tiap murid yang dipilih
            foreach ($validatedData['anggota'] as $muridId) {
                AnggotaKelompok::create([
                    'kelompok_id' => $kelompok->id,
                    'user_id' => $muridId,
                ]);
            }
        });

        return redirect()->route('guru.kelompok.index')->with('success', 'Kelompok berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     * Tugas kelompok tidak dapat diubah saat edit; nomor/kelas/deskripsi/anggota bisa.
     */
    public function edit(Kelompok $kelompok)
    {
        $this->authorize('update', $kelompok);

        $kelompok->load(['tugas.tugasKelas', 'anggotaKelompok']);

        // daftar tugas kelompok milik guru (tugas milik kelompok ini pasti ikut tampil)
        $daftarTugas = Tugas::with('tugasKelas')
            ->where('guru_id', Auth::user()->id)
            ->where('jenis', 'Kelompok')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $daftarMurid = User::with('kelas')->where('role', 'murid')->orderBy('nama_lengkap')->get();
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        // id anggota lama untuk mencentang checkbox
        $anggotaDipilih = $kelompok->anggotaKelompok->pluck('user_id')->all();

        return view('guru.kelompok.edit', compact('kelompok', 'daftarTugas', 'daftarMurid', 'daftarKelas', 'anggotaDipilih'));
    }

    /**
     * Update the specified resource in storage.
     * Tugas tidak berubah; nomor unik per tugas+kelas dengan pengecualian dirinya sendiri.
     */
    public function update(UpdateKelompokRequest $request, Kelompok $kelompok)
    {
        $validatedData = $request->validated();

        abort_unless(
            Auth::user()->mengampuKelasUntukMapel((int) $kelompok->mapel_id, (int) $validatedData['kelas_id']),
            403,
            'Anda tidak mengampu mata pelajaran pada kelas ini.'
        );

        // pakai transaction: update kelompok + tulis ulang anggota
        DB::transaction(function () use ($validatedData, $kelompok) {
            $kelompok->update([
                'kelas_id' => $validatedData['kelas_id'],
                'nomor' => $validatedData['nomor'],
                'deskripsi' => $validatedData['deskripsi'],
            ]);

            // anggota lama dihapus lalu ditulis ulang sesuai pilihan terbaru
            AnggotaKelompok::where('kelompok_id', $kelompok->id)->delete();
            foreach ($validatedData['anggota'] as $muridId) {
                AnggotaKelompok::create(['kelompok_id' => $kelompok->id, 'user_id' => $muridId]);
            }
        });

        return redirect()->route('guru.kelompok.index')->with('success', 'Kelompok berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     * anggota_kelompok ikut terhapus (CASCADE); pengumpulan.kelompok_id menjadi null (SET NULL).
     */
    public function destroy(Kelompok $kelompok)
    {
        $this->authorize('delete', $kelompok);

        $kelompok->delete();

        return redirect()->route('guru.kelompok.index')->with('success', 'Kelompok berhasil dihapus.');
    }

    /**
     * Acak anggota kelompok secara otomatis.
     * Murid kelas yang belum punya kelompok pada tugas ini diacak lalu dibagi rata;
     * sisa pembagian (1 orang) digabung ke kelompok terakhir agar tetap minimal 2 anggota.
     */
    public function acakStore(AcakKelompokRequest $request)
    {
        $validatedData = $request->validated();

        $tugas = Tugas::findOrFail($validatedData['tugas_id']);
        $this->authorize('acak', [Kelompok::class, $tugas]);
        abort_unless(
            Auth::user()->mengampuKelasUntukMapel((int) $tugas->mapel_id, (int) $validatedData['kelas_id']),
            403,
            'Anda tidak mengampu mata pelajaran pada kelas ini.'
        );

        $kelasId = (int) $validatedData['kelas_id'];
        $jumlahPerKelompok = (int) $validatedData['jumlah_per_kelompok'];

        // murid kelas ini yang belum jadi anggota kelompok mana pun pada tugas ini
        $kelompokTerpakaiIds = Kelompok::where('tugas_id', $tugas->id)->pluck('id');
        $muridBelumKelompok = User::where('role', 'murid')
            ->where('kelas_id', $kelasId)
            ->whereNotIn('id', AnggotaKelompok::whereIn('kelompok_id', $kelompokTerpakaiIds)->pluck('user_id'))
            ->orderBy('nama_lengkap')
            ->get();

        if ($muridBelumKelompok->count() < $jumlahPerKelompok || $muridBelumKelompok->count() < 2) {
            return redirect()->route('guru.kelompok.index')
                ->with('error', 'Jumlah murid yang belum memiliki kelompok tidak mencukupi.');
        }

        // acak lalu potong sesuai jumlah orang per kelompok
        $potongan = $muridBelumKelompok->shuffle()->chunk($jumlahPerKelompok);

        // potongan terakhir yang cuma berisi 1 orang digabung ke kelompok sebelumnya
        $sisa = $potongan->pop();
        if ($potongan->isNotEmpty() && $sisa->count() < 2) {
            $potongan->last()->push($sisa->first());
        } else {
            $potongan->push($sisa);
        }

        $jumlahKelompokBaru = $potongan->count();

        DB::transaction(function () use ($potongan, $tugas, $kelasId, $validatedData) {
            // nomor kelompok lanjut dari nomor terbesar yang sudah ada (per tugas + kelas)
            $nomorAwal = (int) Kelompok::where('tugas_id', $tugas->id)->where('kelas_id', $kelasId)->max('nomor');

            foreach ($potongan as $i => $muridKelompok) {
                $kelompok = Kelompok::create([
                    'tugas_id' => $tugas->id,
                    'kelas_id' => $kelasId,
                    'mapel_id' => $tugas->mapel_id,
                    'nomor' => $nomorAwal + $i + 1,
                    'deskripsi' => $validatedData['deskripsi'],
                ]);

                foreach ($muridKelompok as $murid) {
                    AnggotaKelompok::create([
                        'kelompok_id' => $kelompok->id,
                        'user_id' => $murid->id,
                    ]);
                }
            }
        });

        return redirect()->route('guru.kelompok.index')
            ->with('success', $jumlahKelompokBaru . ' kelompok baru berhasil dibuat secara acak.');
    }

    // ===================== KHUSUS MURID =====================
    // Data: kelompok, anggota_kelompok, users (docs: Kelompok murid)

    /**
     * Murid hanya melihat nomor kelompok, deskripsi, dan daftar anggota.
     */
    public function muridIndex(Request $request)
    {
        $user = Auth::user();
        $mapelId = $request->integer('mapel');

        // hanya kelompok yang jadi anggotanya (pivot anggota_kelompok)
        $kelompokIds = AnggotaKelompok::where('user_id', $user->id)->pluck('kelompok_id');

        $daftarKelompok = Kelompok::with([
            'tugas.mapel',
            'kelas',
            'anggotaKelompok.user',
            'subTugas',
            'pengumpulan',
        ])
            ->whereIn('id', $kelompokIds);

        if ($mapelId > 0) {
            $daftarKelompok->where('mapel_id', $mapelId);
        }

        $daftarKelompok = $daftarKelompok->orderBy('tugas_id')->orderBy('nomor')->get();

        // daftar mapel untuk filter pills
        $daftarMapel = Mapel::orderBy('nama_mapel')->get();

        return view('murid.kelompok.index', compact('daftarKelompok', 'daftarMapel', 'mapelId'));
    }

    /**
     * Detail kelompok untuk Murid: Mini Task Board kelompok.
     */
    public function muridShow(Kelompok $kelompok)
    {
        $this->authorize('view', $kelompok);

        $kelompok->load([
            'tugas.mapel',
            'mapel',
            'kelas',
            'anggotaKelompok.user',
            'subTugas.penerima',
            'pengumpulan',
        ]);

        $subTugasPerStatus = [
            'todo' => $kelompok->subTugas->where('status', 'todo')->values(),
            'in_progress' => $kelompok->subTugas->where('status', 'in_progress')->values(),
            'done' => $kelompok->subTugas->where('status', 'done')->values(),
        ];

        $rasioSubTugas = $kelompok->rasioPenyelesaianSubTugas();
        $sudahKumpul = $kelompok->sudahMengumpulkan();

        return view('murid.kelompok.show', compact(
            'kelompok',
            'subTugasPerStatus',
            'rasioSubTugas',
            'sudahKumpul'
        ));
    }
}
