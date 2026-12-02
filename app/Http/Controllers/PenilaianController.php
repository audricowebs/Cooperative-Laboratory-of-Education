<?php

namespace App\Http\Controllers;

use App\Exports\RekapNilaiExport;
use App\Exports\RekapTugasExport;
use App\Models\Kelas;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PenilaianController extends Controller
{
    // ===================== KHUSUS GURU =====================
    // Data: pengumpulan, tugas, users, kelas, mapel (docs: Penilaian & Rekap Nilai)

    /**
     * Display a listing of the resource.
     * Tabel pengumpulan: Tugas, Nama, Rayon, Nilai ("?" jika belum), Aksi (Nilai/Edit) + search + filter kelas.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = trim((string) $request->input('search', ''));
        $kelasId = $request->integer('kelas');

        // guru hanya menilai pengumpulan dari tugas yang dia buat sendiri
        $daftarPengumpulan = Pengumpulan::with(['tugas.mapel', 'siswa', 'kelas', 'kelompok'])
            ->whereHas('tugas', function ($query) use ($user) {
                $query->where('guru_id', $user->id);
            });

        // pencarian berdasarkan judul tugas atau nama murid
        if ($search !== '') {
            $daftarPengumpulan->where(function ($query) use ($search) {
                $query->whereHas('tugas', function ($tugas) use ($search) {
                    $tugas->where('judul', 'like', '%' . $search . '%');
                })->orWhereHas('siswa', function ($siswa) use ($search) {
                    $siswa->where('nama_lengkap', 'like', '%' . $search . '%');
                });
            });
        }

        if ($kelasId > 0) {
            $daftarPengumpulan->where('kelas_id', $kelasId);
        }

        $daftarPengumpulan = $daftarPengumpulan
            ->orderBy('tugas_id')
            ->orderBy('siswa_id')
            ->get();

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        // daftar tugas milik guru untuk pilihan rekap nilai per tugas
        $daftarTugasRekap = Tugas::with('mapel')
            ->where('guru_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('guru.penilaian.index', compact('daftarPengumpulan', 'daftarKelas', 'daftarTugasRekap', 'search', 'kelasId'));
    }

    /**
     * Show the form for editing the specified resource.
     * Guru membuka link/berkas murid, lalu mengisi nilai, rating murid, saran/kritik.
     */
    public function edit(Pengumpulan $pengumpulan)
    {
        // guru hanya boleh menilai pengumpulan dari tugas miliknya sendiri
        if ($tolak = $this->tolak($pengumpulan)) {
            return $tolak;
        }

        $pengumpulan->load(['tugas.mapel', 'siswa', 'kelas']);

        return view('guru.penilaian.edit', compact('pengumpulan'));
    }

    /**
     * Update the specified resource in storage.
     * nilai 0-100 (wajib), rating_murid 1-5 (wajib), komentar_guru (opsional).
     */
    public function update(Request $request, Pengumpulan $pengumpulan)
    {
        if ($tolak = $this->tolak($pengumpulan)) {
            return $tolak;
        }

        $validatedData = $request->validate([
            'nilai' => ['required', 'integer', 'min:0', 'max:100'],
            'rating_murid' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar_guru' => ['nullable', 'string'],
        ], [
            // text error yang akan muncul
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.integer' => 'Nilai harus berupa bilangan bulat.',
            'nilai.min' => 'Nilai minimal 0.',
            'nilai.max' => 'Nilai maksimal 100.',
            'rating_murid.required' => 'Rating murid wajib dipilih.',
            'rating_murid.integer' => 'Rating murid harus berupa bilangan bulat.',
            'rating_murid.min' => 'Rating murid minimal 1.',
            'rating_murid.max' => 'Rating murid maksimal 5.',
        ]);

        $pengumpulan->update([
            'nilai' => $validatedData['nilai'],
            'rating_murid' => $validatedData['rating_murid'],
            'komentar_guru' => $validatedData['komentar_guru'] ?? null,
        ]);

        return redirect()->route('guru.penilaian.index')->with('success', 'Nilai berhasil disimpan.');
    }

    /**
     * Download rekap nilai (Excel) per kelas.
     * Kalau tidak ada data nilai: "Belum ada nilai yang dapat direkap."
     */
    public function rekap(Request $request)
    {
        $user = Auth::user();

        // kelas boleh kosong (berarti semua kelas), tapi kalau diisi harus ada
        $kelas = Kelas::find($request->integer('kelas_id'));

        if ($request->filled('kelas_id') && ! $kelas) {
            return redirect()->route('guru.penilaian.index')->with('error', 'Kelas yang dipilih tidak valid.');
        }

        $suffixKelas = $kelas ? '-' . Str::slug($kelas->nama_kelas) : '';

        // ===== mode 1: rekap satu tugas (termasuk siswa yang belum mengumpulkan) =====
        if ($request->input('mode') == 'tugas') {
            // tugas harus milik guru yang login
            $tugas = Tugas::where('guru_id', $user->id)->find($request->integer('tugas_id'));

            if (! $tugas) {
                return redirect()->route('guru.penilaian.index')->with('error', 'Pilih tugas yang akan direkap.');
            }

            $namaFile = 'rekap-' . Str::slug($tugas->judul) . $suffixKelas . '.xlsx';

            return Excel::download(new RekapTugasExport($tugas, $kelas->id ?? null), $namaFile);
        }

        // ===== mode 2: rekap semua tugas milik guru, urut per tugas lalu per murid =====
        // sesuai dokumen: hanya nilai yang sudah dinilai (centangnya bisa dilepas di form)
        $hanyaDinilai = $request->boolean('hanya_dinilai');

        // tidak ada data pada pilihan tersebut -> file tidak dibuat
        $adaData = Pengumpulan::whereHas('tugas', function ($query) use ($user) {
            $query->where('guru_id', $user->id);
        })->when($kelas, function ($query) use ($kelas) {
            $query->where('kelas_id', $kelas->id);
        })->when($hanyaDinilai, function ($query) {
            $query->whereNotNull('nilai');
        })->exists();

        if (! $adaData) {
            return redirect()->route('guru.penilaian.index')->with('error', 'Belum ada nilai yang dapat direkap.');
        }

        return Excel::download(new RekapNilaiExport($user->id, $kelas->id ?? null, $hanyaDinilai), 'rekap-semua-tugas' . $suffixKelas . '.xlsx');
    }

    // ===================== BANTUAN (dipakai edit & update) =====================

    // cek apakah pengumpulan ini boleh dinilai guru yang login; kalau tidak, kembalikan redirect-nya
    protected function tolak(Pengumpulan $pengumpulan)
    {
        if ((int) $pengumpulan->tugas->guru_id !== (int) Auth::user()->id) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return null;
    }
}
