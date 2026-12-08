<?php

namespace App\Http\Controllers;

use App\Models\Apresiasi;
use App\Models\Karya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApresiasiController extends Controller
{
    // Data: apresiasi (docs: Beri apresiasi)

    /**
     * Simpan apresiasi (guru, murid, maupun admin).
     * Aturan: bintang 1-5 wajib, satu apresiasi per user per karya,
     * dan hanya untuk karya disetujui milik orang lain (lihat KaryaPolicy::apresiasi()).
     * Teks/komentar dikirim lewat forum diskusi (KomentarController), bukan di sini.
     */
    public function store(Request $request, Karya $karya)
    {
        $user = Auth::user();

        // otorisasi dipusatkan di KaryaPolicy: karya harus disetujui & bukan karya sendiri
        if ($user->cannot('apresiasi', $karya)) {
            return redirect()->back()->with('error', 'Apresiasi hanya bisa diberikan pada karya yang sudah disetujui milik orang lain.');
        }

        // satu apresiasi per user per karya (db juga punya unique karya_id + user_id)
        if (Apresiasi::where('karya_id', $karya->id)->where('user_id', $user->id)->exists()) {
            return redirect()->back()->with('error', 'Kamu sudah memberi apresiasi pada karya ini.');
        }

        $validatedData = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ], [
            // text error yang akan muncul
            'rating.required' => 'Bintang apresiasi wajib dipilih.',
            'rating.integer' => 'Bintang apresiasi harus berupa bilangan bulat.',
            'rating.min' => 'Bintang apresiasi minimal 1.',
            'rating.max' => 'Bintang apresiasi maksimal 5.',
        ]);

        Apresiasi::create([
            'karya_id' => $karya->id,
            'user_id' => $user->id,
            'rating' => $validatedData['rating'],
        ]);

        // balik ke halaman detail karya tempat form dikirim (guru, murid, maupun admin)
        return redirect()->back()
            ->with('success', 'Apresiasi berhasil dikirim.');
    }
}
