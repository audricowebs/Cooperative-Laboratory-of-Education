<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelompok;
use App\Models\Apresiasi;
use App\Models\Jadwal;
use App\Models\Kelompok;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    /**
     * Beranda: tampilan dipilih berdasarkan role akun yang login.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role == 'guru') {
            $tugasDibuat = Tugas::where('guru_id', $user->id)->count();

            // tugas dinilai = pengumpulan yang sudah ada nilainya pada tugas milik guru ini
            $tugasDinilai = Pengumpulan::whereNotNull('nilai')
                ->whereHas('tugas', function ($query) use ($user) {
                    $query->where('guru_id', $user->id);
                })->count();

            $kelompok = Kelompok::whereHas('tugas', function ($query) use ($user) {
                $query->where('guru_id', $user->id);
            })->count();

            // tabel jadwal tidak punya guru_id, jadi jadwal guru = jadwal mapel yang dia ampu
            $jadwal = Jadwal::with(['mapel', 'kelas'])
                ->where('mapel_id', $user->mapel_id)
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');

            // jumlah baris tabel jadwal: minimal 5, atau sebanyak pelajaran terbanyak dalam satu hari kerja
            $jumlahBaris = max(5, collect(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'])
                ->map(fn ($hari) => $jadwal->get($hari, collect())->count())
                ->max());

            return view('guru.beranda', compact('user', 'tugasDibuat', 'tugasDinilai', 'kelompok', 'jadwal', 'jumlahBaris'));
        }

        if ($user->role == 'murid') {
            // semua tugas untuk murid (untuk kelasnya ATAU diberikan perorangan)
            $tugasIds = Tugas::untukMurid($user)->pluck('id');

            $tugasSelesai = $user->pengumpulanTugas($tugasIds->all())
                ->pluck('tugas_id')
                ->unique()
                ->count();

            $tugasPending = max($tugasIds->count() - $tugasSelesai, 0);

            $kelompok = AnggotaKelompok::where('user_id', $user->id)->count();

            // rating murid = rata-rata bintang yang DITERIMA dari apresiasi semua karyanya
            $rating = Apresiasi::whereHas('karya', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->avg('rating');

            $jadwal = Jadwal::with('mapel')
                ->where('kelas_id', $user->kelas_id)
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');

            // jumlah baris tabel jadwal: minimal 5, atau sebanyak pelajaran terbanyak dalam satu hari kerja
            $jumlahBaris = max(5, collect(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'])
                ->map(fn ($hari) => $jadwal->get($hari, collect())->count())
                ->max());

            return view('murid.beranda', compact('user', 'tugasPending', 'tugasSelesai', 'kelompok', 'rating', 'jadwal', 'jumlahBaris'));
        }

        // role tidak dikenali -> keluarkan paksa
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('error', 'Role akun tidak dikenali.');
    }
}
