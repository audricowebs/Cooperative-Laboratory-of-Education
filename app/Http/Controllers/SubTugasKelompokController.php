<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubTugasKelompokRequest;
use App\Http\Requests\UpdateStatusSubTugasRequest;
use App\Models\Kelompok;
use App\Models\SubTugasKelompok;

class SubTugasKelompokController extends Controller
{
    /**
     * Tambahkan sub-tugas baru ke Mini Task Board kelompok.
     */
    public function store(StoreSubTugasKelompokRequest $request, Kelompok $kelompok)
    {
        $validated = $request->validated();

        SubTugasKelompok::create([
            'kelompok_id' => $kelompok->id,
            'ditugaskan_ke' => $validated['ditugaskan_ke'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => $validated['status'] ?? 'todo',
            'tenggat_waktu' => $validated['tenggat_waktu'] ?? null,
        ]);

        return redirect()->route('murid.kelompok.show', $kelompok->id)
            ->with('success', 'Sub-tugas kelompok berhasil ditambahkan.');
    }

    /**
     * Perbarui status sub-tugas (todo / in_progress / done).
     */
    public function updateStatus(UpdateStatusSubTugasRequest $request, Kelompok $kelompok, SubTugasKelompok $subTugas)
    {
        $subTugas->update([
            'status' => $request->validated()['status'],
        ]);

        return redirect()->route('murid.kelompok.show', $kelompok->id)
            ->with('success', 'Status sub-tugas berhasil diperbarui.');
    }

    /**
     * Hapus sub-tugas dari Mini Task Board kelompok.
     */
    public function destroy(Kelompok $kelompok, SubTugasKelompok $subTugas)
    {
        abort_if((int) $subTugas->kelompok_id !== (int) $kelompok->id, 404);
        $this->authorize('kelolaSubTugas', $kelompok);

        $subTugas->delete();

        return redirect()->route('murid.kelompok.show', $kelompok->id)
            ->with('success', 'Sub-tugas berhasil dihapus.');
    }
}
