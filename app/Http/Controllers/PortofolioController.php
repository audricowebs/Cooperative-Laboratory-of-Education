<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use App\Models\User;
use App\Services\BadgeService;
use App\Services\PoinService;

class PortofolioController extends Controller
{
    /**
     * Halaman profil publik siswa (/siswa/{username}) — satu-satunya halaman siswa
     * (menggabungkan profil & portofolio). Menampilkan identitas siswa, karya yang
     * disetujui, total poin (PoinService), dan lencana (badges).
     */
    public function show(string $username)
    {
        $user = User::with('kelas')
            ->where('username', $username)
            ->where('role', 'murid')
            ->firstOrFail();

        $daftarKarya = Karya::with('apresiasi')
            ->disetujui()
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $rincianPoin = PoinService::rincian($user);
        BadgeService::sinkronkanUntukMurid($user, $rincianPoin['total'], $daftarKarya->count());

        $user->load(['badges' => fn ($query) => $query->orderByPivot('diperoleh_pada', 'desc')]);

        $semuaRating = $daftarKarya->flatMap(fn ($karya) => $karya->apresiasi->pluck('rating'));
        $rataRating = $semuaRating->isEmpty() ? 0.0 : $semuaRating->avg();
        $totalBintang = $semuaRating->sum();
        $jumlahUlasan = $daftarKarya->sum(fn ($karya) => $karya->apresiasi->count());

        return view('publik.portofolio.show', compact(
            'user',
            'daftarKarya',
            'rincianPoin',
            'rataRating',
            'totalBintang',
            'jumlahUlasan'
        ));
    }
}
