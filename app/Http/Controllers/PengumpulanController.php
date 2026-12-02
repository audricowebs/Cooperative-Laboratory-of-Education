<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        // kalau murid tidak boleh mengumpulkan tugas ini, langsung dialihkan
        if ($tolak = $this->tolak($tugas)) {
            return $tolak;
        }

        $tugas->load(['mapel', 'guru']);

        return view('murid.pengumpulan.create', compact('tugas'));
    }

    /**
     * Simpan pengumpulan.
     * status = "Selesai" jika waktu_kumpul <= tenggat, "Terlambat" jika lewat.
     */
    public function store(Request $request, Tugas $tugas)
    {
        if ($tolak = $this->tolak($tugas)) {
            return $tolak;
        }

        $user = Auth::user();

        $validatedData = $request->validate([
            // link atau berkas, salah satu wajib diisi
            'link_tugas' => ['required_without:berkas', 'nullable', 'url', 'max:255'],
            'berkas' => ['required_without:link_tugas', 'nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi,webm,pdf,doc,docx,ppt,pptx,xls,xlsx', 'max:20480'],
            'catatan_siswa' => ['nullable', 'string'],
        ], [
            // text error yang akan muncul
            'link_tugas.required_without' => 'Isi link atau unggah berkas.',
            'link_tugas.url' => 'Format link tidak valid (harus diawali http:// atau https://).',
            'link_tugas.max' => 'Link maksimal 255 karakter.',
            'berkas.required_without' => 'Isi link atau unggah berkas.',
            'berkas.file' => 'Berkas tidak valid.',
            'berkas.uploaded' => 'Berkas gagal diunggah, ukurannya melebihi batas server.',
            'berkas.mimes' => 'Berkas harus berupa foto, video, atau dokumen.',
            'berkas.max' => 'Ukuran berkas maksimal 20 MB.',
        ]);

        // kalau inputfile berkas ada, proses simpan file ke storage
        if ($request->file('berkas')) {
            $berkas = $request->file('berkas');
            // nama file: waktu upload + id murid + ekstensi, supaya tidak sama antar murid
            $namaBerkas = time() . '_' . $user->id . '.' . $berkas->getClientOriginalExtension();
            // disk('public') = storage/app/public (bisa dibuka lewat public/storage setelah storage:link)
            Storage::disk('public')->putFileAs('berkas-tugas', $berkas, $namaBerkas);
            $validatedData['berkas'] = Storage::url('berkas-tugas/' . $namaBerkas);
        }

        // kelompok_id terisi jika tugas berjenis Kelompok, kosong jika Individu
        $kelompokId = null;
        if ($tugas->jenis == 'Kelompok') {
            $kelompokId = $this->kelompokMurid($tugas)->id;
        }

        $waktuKumpul = now();

        Pengumpulan::create([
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
        ]);

        return redirect()->route('murid.tugas.index')->with('success', 'Tugas berhasil dikumpulkan.');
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

        // tugas bukan untuk murid ini
        if (! Tugas::untukMurid($user)->where('id', $tugas->id)->exists()) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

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
}
