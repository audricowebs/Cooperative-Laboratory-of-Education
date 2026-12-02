<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    // Data: users, karya, apresiasi (docs: Profil siswa)

    /**
     * Halaman profil siswa (bisa dibuka tanpa login).
     * Berisi identitas, statistik bintang dari apresiasi karya miliknya, dan semua karyanya.
     */
    public function show(User $user)
    {
        // profil ini khusus murid; guru tidak punya halaman profil
        if ($user->role !== 'murid') {
            abort(404);
        }

        $user->load('kelas');

        $daftarKarya = Karya::with('apresiasi')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // statistik bintang dihitung dari seluruh apresiasi pada karya milik murid ini
        $semuaRating = $daftarKarya->flatMap(fn ($karya) => $karya->apresiasi->pluck('rating'));
        $rataRating = $semuaRating->isEmpty() ? 0.0 : $semuaRating->avg();
        $totalBintang = $semuaRating->sum();
        $jumlahUlasan = $daftarKarya->sum(fn ($karya) => $karya->apresiasi->count());

        return view('publik.profil.show', compact('user', 'daftarKarya', 'rataRating', 'totalBintang', 'jumlahUlasan'));
    }

    /**
     * Ubah foto profil murid yang sedang login.
     * Foto lama dihapus supaya storage tidak menumpuk.
     */
    public function updateFoto(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'foto_profil' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'foto_profil.required' => 'Pilih foto profil terlebih dahulu.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.mimes' => 'Foto harus berformat jpg, jpeg, png, atau webp.',
            'foto_profil.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $foto = $request->file('foto_profil');
        // nama file: waktu upload + id murid + ekstensi, supaya tidak sama antar murid
        $namaFoto = time() . '_' . $user->id . '.' . $foto->getClientOriginalExtension();

        // hapus foto lama bila ada
        if ($user->foto_profil) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $user->foto_profil));
        }

        Storage::disk('public')->putFileAs('foto-profil', $foto, $namaFoto);
        $user->update(['foto_profil' => Storage::url('foto-profil/' . $namaFoto)]);

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
