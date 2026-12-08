<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKomentarRequest;
use App\Models\Jadwal;
use App\Models\Karya;
use App\Models\Komentar;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class KomentarController extends Controller
{
    /**
     * Simpan komentar polymorphic pada Materi atau Karya.
     */
    public function store(StoreKomentarRequest $request)
    {
        $validated = $request->validated();
        $user = Auth::user();

        $target = match ($validated['komentarable_type']) {
            'materi' => Materi::findOrFail((int) $validated['komentarable_id']),
            'karya' => Karya::findOrFail((int) $validated['komentarable_id']),
        };

        $this->pastikanBolehBerdiskusi($target, $user);

        $target->komentars()->create([
            'user_id' => $user->id,
            'isi_komentar' => trim($validated['isi_komentar']),
        ]);

        return redirect()->to(url()->previous() . '#forum-diskusi')
            ->with('success', 'Komentar berhasil dikirim.');
    }

    /**
     * Hapus komentar (hanya penulis komentar, pemilik materi, atau admin).
     */
    public function destroy(Komentar $komentar)
    {
        $user = Auth::user();
        $pemilikKomentar = (int) $komentar->user_id === (int) $user->id;
        $pemilikMateri = $komentar->komentarable instanceof Materi
            && (int) $komentar->komentarable->guru_id === (int) $user->id;
        $moderatorKarya = $komentar->komentarable instanceof Karya
            && in_array($user->role, ['guru', 'admin'], true);

        abort_unless($pemilikKomentar || $pemilikMateri || $moderatorKarya || $user->role === 'admin', 403);

        $komentar->delete();

        return redirect()->to(url()->previous() . '#forum-diskusi')
            ->with('success', 'Komentar berhasil dihapus.');
    }

    /**
     * Cek hak akses diskusi agar pengguna tidak bisa berkomentar di materi/karya yang bukan haknya (anti-IDOR).
     */
    protected function pastikanBolehBerdiskusi(Materi|Karya $target, $user): void
    {
        if ($target instanceof Karya) {
            abort_unless(Gate::allows('view', $target), 403);

            return;
        }

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'guru') {
            abort_unless(
                (int) $target->guru_id === (int) $user->id || $user->mengampuMapel((int) $target->mapel_id),
                403
            );

            return;
        }

        if ($user->role === 'murid') {
            $terjadwal = $user->kelas_id
                && Jadwal::where('kelas_id', $user->kelas_id)->where('mapel_id', $target->mapel_id)->exists();
            abort_unless($terjadwal, 403);

            return;
        }

        abort(403);
    }
}
