<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelompok;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Mapel;
use App\Models\Pengumuman;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use App\Models\User;
use App\Services\PoinService;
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

        // pengumuman dari admin, tampil di beranda guru & murid
        $pengumuman = Pengumuman::orderBy('created_at', 'desc')->orderBy('id', 'desc')->limit(3)->get();

        // admin: ringkasan jumlah data yang dia kelola
        if ($user->role == 'admin') {
            $jumlahGuru = User::where('role', 'guru')->count();
            $jumlahMurid = User::where('role', 'murid')->count();
            $jumlahKelas = Kelas::count();
            $jumlahMapel = Mapel::count();

            return view('admin.beranda', compact('user', 'jumlahGuru', 'jumlahMurid', 'jumlahKelas', 'jumlahMapel'));
        }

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

            // tabel jadwal tidak punya guru_id, jadi jadwal guru = jadwal semua mapel yang dia ampu
            $jadwal = Jadwal::with(['mapel', 'kelas'])
                ->whereIn('mapel_id', $user->mapelList->pluck('id'))
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');

            // jumlah baris tabel jadwal: minimal 5, atau sebanyak pelajaran terbanyak dalam satu hari kerja
            $jumlahBaris = max(5, collect(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'])
                ->map(fn ($hari) => $jadwal->get($hari, collect())->count())
                ->max());

            return view('guru.beranda', compact('user', 'tugasDibuat', 'tugasDinilai', 'kelompok', 'jadwal', 'jumlahBaris', 'pengumuman'));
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

            // poin & peringkat kelas (gamifikasi)
            $poin = PoinService::poinMurid($user);
            $peringkatKelas = PoinService::peringkatKelas($user);

            // tugas terdekat: belum dikumpulkan dan tenggatnya paling dekat (maksimal 3)
            $tugasMendekat = Tugas::with('mapel')->untukMurid($user)
                ->where('tenggat', '>=', now())
                ->orderBy('tenggat')
                ->limit(12)
                ->get();
            // id tugas yang sudah dikumpulkan, dibandingkan sebagai angka biar tidak meleset karena tipe data
            $sudahKumpul = $user->pengumpulanTugas($tugasMendekat->pluck('id')->all())
                ->pluck('tugas_id')
                ->map(fn ($id) => (int) $id);

            $tugasTerdekat = $tugasMendekat
                ->reject(fn ($tugasItem) => $sudahKumpul->contains((int) $tugasItem->id))
                ->take(3);

            $jadwal = Jadwal::with('mapel')
                ->where('kelas_id', $user->kelas_id)
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');

            // jumlah baris tabel jadwal: minimal 5, atau sebanyak pelajaran terbanyak dalam satu hari kerja
            $jumlahBaris = max(5, collect(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'])
                ->map(fn ($hari) => $jadwal->get($hari, collect())->count())
                ->max());

            return view('murid.beranda', compact('user', 'tugasPending', 'tugasSelesai', 'kelompok', 'poin', 'peringkatKelas', 'jadwal', 'jumlahBaris', 'tugasTerdekat', 'pengumuman'));
        }

        // role tidak dikenali -> keluarkan paksa
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('error', 'Role akun tidak dikenali.');
    }
}
