<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelompok;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Mapel;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KelompokController extends Controller
{
    // ===================== KHUSUS GURU =====================
    // Data: kelompok, anggota_kelompok, tugas, kelas, users (docs: Kelompok guru)

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // guru hanya melihat kelompok milik tugas yang dia buat sendiri
        $daftarKelompok = Kelompok::with(['tugas.mapel', 'kelas', 'anggotaKelompok.user'])
            ->whereHas('tugas', function ($query) {
                $query->where('guru_id', Auth::user()->id);
            })
            ->orderBy('tugas_id')
            ->orderBy('nomor')
            ->get();

        return view('guru.kelompok.index', compact('daftarKelompok'));
    }

    /**
     * Show the form for creating a new resource.
     * Form: tugas (jenis Kelompok), nomor, kelas, deskripsi, anggota (minimal 2 murid).
     */
    public function create()
    {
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
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            // hanya tugas milik guru ini yang berjenis Kelompok
            'tugas_id' => ['required', 'integer', Rule::exists('tugas', 'id')
                ->where('guru_id', Auth::user()->id)
                ->where('jenis', 'Kelompok')],
            // nomor unik untuk kombinasi tugas dan kelas yang sama
            'nomor' => ['required', 'integer', 'min:1', Rule::unique('kelompok', 'nomor')
                ->where(fn ($query) => $query
                    ->where('tugas_id', $request->integer('tugas_id'))
                    ->where('kelas_id', $request->integer('kelas_id')))],
            // kelas harus salah satu kelas yang dituju tugas tersebut
            'kelas_id' => ['required', 'integer', Rule::exists('tugas_kelas', 'kelas_id')
                ->where(fn ($query) => $query->where('tugas_id', $request->integer('tugas_id')))],
            'deskripsi' => ['required', 'string'],
            // anggota: minimal 2 murid dari kelas yang dipilih, tidak ganda
            'anggota' => ['required', 'array', 'min:2'],
            'anggota.*' => ['integer', 'distinct', Rule::exists('users', 'id')
                ->where('role', 'murid')
                ->where('kelas_id', $request->integer('kelas_id'))],
        ], [
            // text error yang akan muncul
            'tugas_id.required' => 'Pilih tugas yang akan diberi kelompok.',
            'tugas_id.integer' => 'Tugas yang dipilih tidak valid.',
            'tugas_id.exists' => 'Tugas yang dipilih tidak valid.',
            'nomor.required' => 'Nomor kelompok wajib diisi.',
            'nomor.integer' => 'Nomor kelompok harus berupa bilangan bulat.',
            'nomor.min' => 'Nomor kelompok minimal 1.',
            'nomor.unique' => 'Nomor kelompok sudah dipakai pada tugas dan kelas ini.',
            'kelas_id.required' => 'Pilih kelas untuk kelompok ini.',
            'kelas_id.integer' => 'Kelas yang dipilih tidak valid.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'deskripsi.required' => 'Deskripsi kelompok wajib diisi.',
            'anggota.required' => 'Pilih minimal 2 anggota kelompok.',
            'anggota.array' => 'Anggota kelompok tidak valid.',
            'anggota.min' => 'Pilih minimal 2 anggota kelompok.',
            'anggota.*.integer' => 'Murid yang dipilih tidak valid.',
            'anggota.*.distinct' => 'Anggota kelompok tidak boleh ganda.',
            'anggota.*.exists' => 'Murid yang dipilih tidak valid.',
        ]);

        $tugas = Tugas::findOrFail($validatedData['tugas_id']);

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
        if ($tolak = $this->tolak($kelompok)) {
            return $tolak;
        }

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
    public function update(Request $request, Kelompok $kelompok)
    {
        if ($tolak = $this->tolak($kelompok)) {
            return $tolak;
        }

        $validatedData = $request->validate([
            // nomor unik untuk kombinasi tugas dan kelas yang sama (dirinya sendiri dikecualikan)
            'nomor' => ['required', 'integer', 'min:1', Rule::unique('kelompok', 'nomor')
                ->where(fn ($query) => $query
                    ->where('tugas_id', $kelompok->tugas_id)
                    ->where('kelas_id', $request->integer('kelas_id')))
                ->ignore($kelompok->id)],
            // kelas harus salah satu kelas yang dituju tugas tersebut
            'kelas_id' => ['required', 'integer', Rule::exists('tugas_kelas', 'kelas_id')
                ->where(fn ($query) => $query->where('tugas_id', $kelompok->tugas_id))],
            'deskripsi' => ['required', 'string'],
            // anggota: minimal 2 murid dari kelas yang dipilih, tidak ganda
            'anggota' => ['required', 'array', 'min:2'],
            'anggota.*' => ['integer', 'distinct', Rule::exists('users', 'id')
                ->where('role', 'murid')
                ->where('kelas_id', $request->integer('kelas_id'))],
        ], [
            'nomor.required' => 'Nomor kelompok wajib diisi.',
            'nomor.integer' => 'Nomor kelompok harus berupa bilangan bulat.',
            'nomor.min' => 'Nomor kelompok minimal 1.',
            'nomor.unique' => 'Nomor kelompok sudah dipakai pada tugas dan kelas ini.',
            'kelas_id.required' => 'Pilih kelas untuk kelompok ini.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'deskripsi.required' => 'Deskripsi kelompok wajib diisi.',
            'anggota.required' => 'Pilih minimal 2 anggota kelompok.',
            'anggota.min' => 'Pilih minimal 2 anggota kelompok.',
            'anggota.*.distinct' => 'Anggota kelompok tidak boleh ganda.',
            'anggota.*.exists' => 'Murid yang dipilih tidak valid.',
        ]);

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
        if ($tolak = $this->tolak($kelompok)) {
            return $tolak;
        }

        $kelompok->delete();

        return redirect()->route('guru.kelompok.index')->with('success', 'Kelompok berhasil dihapus.');
    }

    /**
     * Acak anggota kelompok secara otomatis.
     * Murid kelas yang belum punya kelompok pada tugas ini diacak lalu dibagi rata;
     * sisa pembagian (1 orang) digabung ke kelompok terakhir agar tetap minimal 2 anggota.
     */
    public function acakStore(Request $request)
    {
        $validatedData = $request->validate([
            'tugas_id' => ['required', 'integer', Rule::exists('tugas', 'id')
                ->where('guru_id', Auth::user()->id)
                ->where('jenis', 'Kelompok')],
            // kelas harus salah satu kelas yang dituju tugas tersebut
            'kelas_id' => ['required', 'integer', Rule::exists('tugas_kelas', 'kelas_id')
                ->where(fn ($query) => $query->where('tugas_id', $request->integer('tugas_id')))],
            'jumlah_per_kelompok' => ['required', 'integer', 'min:2'],
            'deskripsi' => ['required', 'string'],
        ], [
            'tugas_id.required' => 'Pilih tugas yang akan diberi kelompok.',
            'tugas_id.integer' => 'Tugas yang dipilih tidak valid.',
            'tugas_id.exists' => 'Tugas yang dipilih tidak valid.',
            'kelas_id.required' => 'Pilih kelas untuk kelompok ini.',
            'kelas_id.integer' => 'Kelas yang dipilih tidak valid.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'jumlah_per_kelompok.required' => 'Jumlah orang per kelompok wajib diisi.',
            'jumlah_per_kelompok.integer' => 'Jumlah orang per kelompok harus berupa bilangan bulat.',
            'jumlah_per_kelompok.min' => 'Jumlah orang per kelompok minimal 2.',
            'deskripsi.required' => 'Deskripsi kelompok wajib diisi.',
        ]);

        $tugas = Tugas::findOrFail($validatedData['tugas_id']);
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

        $daftarKelompok = Kelompok::with(['tugas.mapel', 'kelas', 'anggotaKelompok.user'])
            ->whereIn('id', $kelompokIds);

        if ($mapelId > 0) {
            $daftarKelompok->where('mapel_id', $mapelId);
        }

        $daftarKelompok = $daftarKelompok->orderBy('tugas_id')->orderBy('nomor')->get();

        // daftar mapel untuk filter pills
        $daftarMapel = Mapel::orderBy('nama_mapel')->get();

        return view('murid.kelompok.index', compact('daftarKelompok', 'daftarMapel', 'mapelId'));
    }

    // ===================== BANTUAN (dipakai edit, update & destroy) =====================

    // kelompok harus milik tugas milik guru yang login; kalau bukan, kembalikan redirect-nya
    protected function tolak(Kelompok $kelompok)
    {
        if ((int) $kelompok->tugas->guru_id !== (int) Auth::user()->id) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
        return null;
    }
}
