<?php

namespace App\Http\Controllers;

use App\Exports\RekapNilaiExport;
use App\Exports\RekapTugasExport;
use App\Http\Requests\UpdatePenilaianRequest;
use App\Models\Kelas;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use App\Models\User;
use App\Notifications\PenilaianTugasNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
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

        $mapelIds = $user->mapelList()->pluck('mapel.id');

        // guru hanya menilai pengumpulan dari tugas yang dia buat sendiri pada mapel yang diampunya
        $daftarPengumpulan = Pengumpulan::with(['tugas.mapel', 'siswa', 'kelas', 'kelompok'])
            ->whereHas('tugas', function ($query) use ($user, $mapelIds) {
                $query->where('guru_id', $user->id)
                    ->whereIn('mapel_id', $mapelIds);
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
            ->whereIn('mapel_id', $mapelIds)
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
        $pengumpulan->loadMissing('tugas');
        $this->authorize('nilai', [$pengumpulan->tugas, $pengumpulan]);

        $pengumpulan->load(['tugas.mapel', 'siswa', 'kelas', 'kelompok', 'riwayat.pengunggah']);

        return view('guru.penilaian.edit', compact('pengumpulan'));
    }

    /**
     * Update the specified resource in storage.
     * Guru dapat menyimpan nilai akhir atau mengembalikan pengumpulan untuk revisi.
     */
    public function update(UpdatePenilaianRequest $request, Pengumpulan $pengumpulan)
    {
        $validatedData = $request->validated();
        $aksi = $validatedData['aksi'] ?? 'nilai';
        $dimintaRevisi = $aksi === 'revisi';

        if ($dimintaRevisi) {
            $pengumpulan->update([
                'status_pengumpulan' => Pengumpulan::STATUS_PERLU_REVISI,
                'catatan_guru' => $validatedData['catatan_guru'],
                'nilai' => null,
                'rating_murid' => null,
            ]);
        } else {
            $statusAkhir = $pengumpulan->status === 'Terlambat'
                ? Pengumpulan::STATUS_TERLAMBAT
                : Pengumpulan::STATUS_SELESAI;

            $pengumpulan->update([
                'nilai' => $validatedData['nilai'],
                'rating_murid' => $validatedData['rating_murid'],
                'komentar_guru' => $validatedData['komentar_guru'] ?? null,
                'catatan_guru' => $validatedData['catatan_guru'] ?? $pengumpulan->catatan_guru,
                'status_pengumpulan' => $statusAkhir,
            ]);
        }

        // Kirim notifikasi ke siswa pengumpul atau seluruh anggota kelompoknya
        $pengumpulan->load(['tugas', 'siswa', 'kelompok.anggotaKelompok.user']);
        $penerima = $this->penerimaNotifikasi($pengumpulan);
        if ($penerima->isNotEmpty()) {
            Notification::send($penerima, new PenilaianTugasNotification($pengumpulan, $dimintaRevisi));
        }

        $pesan = $dimintaRevisi
            ? 'Tugas dikembalikan ke murid untuk diperbaiki.'
            : 'Nilai berhasil disimpan.';

        return redirect()->route('guru.penilaian.index')->with('success', $pesan);
    }

    protected function penerimaNotifikasi(Pengumpulan $pengumpulan)
    {
        if ($pengumpulan->kelompok_id && $pengumpulan->kelompok) {
            $anggota = $pengumpulan->kelompok->anggotaKelompok
                ->map(fn ($item) => $item->user)
                ->filter();

            if ($anggota->isNotEmpty()) {
                return $anggota->unique('id')->values();
            }
        }

        return collect([$pengumpulan->siswa])->filter();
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

            $this->authorize('view', $tugas);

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
}
