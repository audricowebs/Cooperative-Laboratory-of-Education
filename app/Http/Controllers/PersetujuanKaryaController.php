<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use App\Models\User;
use App\Notifications\StatusKaryaNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PersetujuanKaryaController extends Controller
{
    // Halaman pemeriksaan karya sebelum tampil di galeri.
    // Hanya wali kelas yang menyetujui (admin tidak menyetujui karya).

    /**
     * Daftar karya yang menunggu persetujuan untuk wali kelas yang login.
     * Halaman ini hanya untuk guru; murid mengecek status karyanya di galerinya sendiri.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'guru') {
            abort(404);
        }

        // karya menunggu yang jadi tanggung jawab akun ini (scope menungguUntuk di model Karya)
        $daftarKarya = Karya::with(['user.kelas', 'apresiasi'])
            ->menungguUntuk($user)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // karya yang pernah diproses akun ini (untuk riwayat di bawah halaman)
        $riwayat = Karya::with(['user.kelas', 'penyetuju'])
            ->where('disetujui_oleh', $user->id)
            ->orderBy('disetujui_pada', 'desc')
            ->limit(5)
            ->get();

        return view('persetujuan.index', compact('daftarKarya', 'riwayat'));
    }

    /**
     * Setujui karya: status berubah jadi disetujui dan langsung tampil di semua galeri.
     */
    public function setujui(Request $request, Karya $karya)
    {
        $this->authorize('approve', $karya);

        $user = Auth::user();

        // yang bisa disetujui cuma yang masih menunggu (ditolak harus dikirim ulang muridnya dulu)
        if ($karya->status !== 'menunggu') {
            return redirect()->route('persetujuan.index')
                ->with('error', 'Karya ini sudah pernah diperiksa.');
        }

        $validatedData = $request->validate([
            'catatan_wali' => ['nullable', 'string', 'max:1000'],
        ], [
            'catatan_wali.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $karya->update([
            'status' => 'disetujui',
            'catatan_wali' => $validatedData['catatan_wali'] ?? null,
            'disetujui_oleh' => $user->id,
            'disetujui_pada' => now(),
        ]);

        $karya->loadMissing('user');
        $karya->user?->notify(new StatusKaryaNotification($karya));

        return redirect()->route('persetujuan.index')
            ->with('success', 'Karya "' . $karya->judul . '" disetujui dan sekarang tampil di galeri.');
    }

    /**
     * Tolak karya dengan alasan wajib: karya dikembalikan ke murid untuk diperbaiki dan dikirim ulang.
     */
    public function tolak(Request $request, Karya $karya)
    {
        $this->authorize('approve', $karya);

        $user = Auth::user();

        if ($karya->status !== 'menunggu') {
            return redirect()->route('persetujuan.index')
                ->with('error', 'Karya ini sudah pernah diperiksa.');
        }

        $validatedData = $request->validate([
            'catatan_wali' => ['required', 'string', 'max:1000'],
        ], [
            // alasan wajib supaya murid tahu apa yang harus diperbaiki
            'catatan_wali.required' => 'Tulis alasan penolakan supaya murid tahu apa yang harus diperbaiki.',
            'catatan_wali.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $karya->update([
            'status' => 'ditolak',
            'catatan_wali' => $validatedData['catatan_wali'],
            'disetujui_oleh' => $user->id,
            'disetujui_pada' => now(),
        ]);

        $karya->loadMissing('user');
        $karya->user?->notify(new StatusKaryaNotification($karya));

        return redirect()->route('persetujuan.index')
            ->with('success', 'Karya "' . $karya->judul . '" dikembalikan ke murid beserta catatanmu.');
    }
}
