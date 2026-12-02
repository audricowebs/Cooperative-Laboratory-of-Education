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
     * Simpan apresiasi (guru dan murid).
     * Aturan: bintang 1-5 wajib, komentar opsional, satu apresiasi per user per karya,
     * tidak boleh memberi apresiasi pada karya sendiri.
     */
    public function store(Request $request, Karya $karya)
    {
        $user = Auth::user();

        // tidak boleh memberi apresiasi pada karya sendiri
        if ((int) $karya->user_id === (int) $user->id) {
            return redirect()->route(Auth::user()->role . '.karya.show', $karya->id)
                ->with('error', 'Kamu tidak bisa memberi apresiasi pada karya sendiri.');
        }

        // satu apresiasi per user per karya (db juga punya unique karya_id + user_id)
        if (Apresiasi::where('karya_id', $karya->id)->where('user_id', $user->id)->exists()) {
            return redirect()->route(Auth::user()->role . '.karya.show', $karya->id)
                ->with('error', 'Kamu sudah memberi apresiasi pada karya ini.');
        }

        $validatedData = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string'],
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
            'komentar' => $validatedData['komentar'] ?? null,
        ]);

        return redirect()->route(Auth::user()->role . '.karya.show', $karya->id)
            ->with('success', 'Apresiasi berhasil dikirim.');
    }
}
