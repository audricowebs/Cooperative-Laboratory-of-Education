<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\User;
use App\Notifications\PengumumanBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class AdminPengumumanController extends Controller
{
    // Data: pengumuman — tulisan admin yang tampil di beranda guru & murid (3 terbaru)

    /**
     * Daftar pengumuman (terbaru dulu).
     */
    public function index()
    {
        $daftarPengumuman = Pengumuman::with('admin')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.pengumuman.index', compact('daftarPengumuman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pengumuman.create', ['pengumuman' => null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $this->validasiPengumuman($request);

        $pengumuman = Pengumuman::create($validatedData + ['admin_id' => Auth::id()]);

        $penerima = User::whereIn('role', ['guru', 'murid'])->get();
        if ($penerima->isNotEmpty()) {
            Notification::send($penerima, new PengumumanBaruNotification($pengumuman));
        }

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        $pengumuman->update($this->validasiPengumuman($request));

        // sinkronkan notifikasi: kirim ulang ke guru & murid bila judul/isi berubah
        // supaya revisi pengumuman tidak tertinggal di lonceng penerima
        if ($pengumuman->wasChanged(['judul', 'isi'])) {
            $penerima = User::whereIn('role', ['guru', 'murid'])->get();
            if ($penerima->isNotEmpty()) {
                Notification::send($penerima, new PengumumanBaruNotification($pengumuman));
            }
        }

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * Pengumuman tidak dipakai tabel lain, jadi bebas dihapus.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    // validasi form pengumuman, dipakai store dan update
    protected function validasiPengumuman(Request $request)
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'judul.max' => 'Judul pengumuman maksimal 150 karakter.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
        ]);
    }
}
