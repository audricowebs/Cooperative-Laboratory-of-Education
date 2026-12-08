<?php

namespace App\Services;

use App\Models\AnggotaKelompok;
use App\Models\Karya;
use App\Models\Pengumpulan;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Perhitungan poin gamifikasi murid.
 * Aturan poin:
 *  - Mengumpulkan tugas tepat waktu (status Selesai) : +10 (terlambat : +4)
 *  - Nilai guru: >= 90 : +20, 80-89 : +15, 70-79 : +10, di bawah 70 : +5
 *  - Karya disetujui wali kelas : +15 per karya
 *  - Apresiasi diterima : +2 poin per bintang yang diterima
 * Semua anggota kelompok mendapat poin pengumpulan & nilai kelompoknya.
 */
class PoinService
{
    public const POIN_TEPAT = 10;
    public const POIN_TERLAMBAT = 4;
    public const POIN_KARYA = 15;
    public const POIN_PER_BINTANG = 2;

    // poin tambahan dari nilai yang diberikan guru
    public static function poinNilai($nilai): int
    {
        $nilai = (float) $nilai;

        return $nilai >= 90 ? 20 : ($nilai >= 80 ? 15 : ($nilai >= 70 ? 10 : 5));
    }

    // rincian kosong satu murid
    protected static function rincianKosong(): array
    {
        return ['kumpul' => 0, 'nilai' => 0, 'karya' => 0, 'apresiasi' => 0, 'total' => 0];
    }

    /**
     * Rincian poin banyak murid sekaligus dengan sedikit query (dipakai untuk peringkat kelas).
     * Hasil: [user_id => ['kumpul', 'nilai', 'karya', 'apresiasi', 'total']].
     */
    public static function rincianBanyak(Collection $murids): array
    {
        $ids = $murids->pluck('id')->map(fn ($id) => (int) $id)->all();
        $hasil = [];

        foreach ($ids as $id) {
            $hasil[$id] = self::rincianKosong();
        }

        if (empty($ids)) {
            return $hasil;
        }

        // kelompok yang diikuti murid-murid ini: kelompok_id => [user_id anggotanya]
        $anggotaPerKelompok = [];
        foreach (AnggotaKelompok::whereIn('user_id', $ids)->get(['kelompok_id', 'user_id']) as $anggota) {
            $anggotaPerKelompok[(int) $anggota->kelompok_id][] = (int) $anggota->user_id;
        }

        // pengumpulan yang dikirim sendiri
        $pengumpulanSendiri = Pengumpulan::whereIn('siswa_id', $ids)->get(['siswa_id', 'status', 'nilai']);
        foreach ($pengumpulanSendiri as $item) {
            self::tambahPoinPengumpulan($hasil, (int) $item->siswa_id, $item);
        }

        // pengumpulan lewat kelompok: anggota lain ikut mendapat poinnya
        // (yang mengumpulkan sudah dihitung lewat pengumpulan sendiri di atas)
        if ($anggotaPerKelompok) {
            $pengumpulanKelompok = Pengumpulan::whereIn('kelompok_id', array_keys($anggotaPerKelompok))
                ->get(['kelompok_id', 'siswa_id', 'status', 'nilai']);

            foreach ($pengumpulanKelompok as $item) {
                foreach ($anggotaPerKelompok[(int) $item->kelompok_id] ?? [] as $anggotaId) {
                    if ($anggotaId === (int) $item->siswa_id) {
                        continue;
                    }

                    self::tambahPoinPengumpulan($hasil, $anggotaId, $item);
                }
            }
        }

        // karya yang sudah disetujui wali kelas
        $karyaPerMurid = Karya::whereIn('user_id', $ids)->where('status', 'disetujui')
            ->selectRaw('user_id, count(*) as jumlah')->groupBy('user_id')->get();
        foreach ($karyaPerMurid as $baris) {
            $hasil[(int) $baris->user_id]['karya'] = (int) $baris->jumlah * self::POIN_KARYA;
        }

        // total bintang yang diterima dari apresiasi pada semua karyanya
        $bintangPerMurid = DB::table('apresiasi')
            ->join('karya', 'karya.id', '=', 'apresiasi.karya_id')
            ->whereIn('karya.user_id', $ids)
            ->selectRaw('karya.user_id as pemilik_id, sum(apresiasi.rating) as bintang')
            ->groupBy('karya.user_id')->get();
        foreach ($bintangPerMurid as $baris) {
            $hasil[(int) $baris->pemilik_id]['apresiasi'] = (int) $baris->bintang * self::POIN_PER_BINTANG;
        }

        foreach ($hasil as $id => $rincian) {
            $hasil[$id]['total'] = $rincian['kumpul'] + $rincian['nilai'] + $rincian['karya'] + $rincian['apresiasi'];
        }

        return $hasil;
    }

    // tambahkan poin satu pengumpulan (tepat waktu/terlambat + nilai) ke rincian seorang murid
    protected static function tambahPoinPengumpulan(array &$hasil, int $userId, Pengumpulan $pengumpulan): void
    {
        if (! isset($hasil[$userId])) {
            return;
        }

        $hasil[$userId]['kumpul'] += $pengumpulan->status === 'Selesai' ? self::POIN_TEPAT : self::POIN_TERLAMBAT;

        if ($pengumpulan->nilai !== null) {
            $hasil[$userId]['nilai'] += self::poinNilai($pengumpulan->nilai);
        }
    }

    // rincian poin satu murid: kumpul, nilai, karya, apresiasi, total
    public static function rincian(User $murid): array
    {
        return self::rincianBanyak(collect([$murid]))[(int) $murid->id] ?? self::rincianKosong();
    }

    // total poin satu murid
    public static function poinMurid(User $murid): int
    {
        return self::rincian($murid)['total'];
    }

    // peringkat murid di kelasnya: ['peringkat' => int, 'total' => int, 'daftar' => [['user', 'poin', 'peringkat'], ...]]
    // poin yang sama mendapat peringkat yang sama.
    public static function peringkatKelas(User $murid): array
    {
        $teman = User::where('role', 'murid')->where('kelas_id', $murid->kelas_id)->get();

        $rincianSemua = self::rincianBanyak($teman);

        $urutPoin = $teman
            ->map(fn ($user) => ['user' => $user, 'poin' => $rincianSemua[(int) $user->id]['total']])
            ->sortByDesc('poin')
            ->values();

        $peringkatSaya = 0;
        $peringkatBerjalan = 0;
        $poinSebelumnya = null;
        $daftar = [];

        foreach ($urutPoin as $posisi => $baris) {
            // poin berbeda dari baris sebelumnya = peringkat baru, poin sama = peringkat sama
            if ($baris['poin'] !== $poinSebelumnya) {
                $peringkatBerjalan = $posisi + 1;
            }

            $poinSebelumnya = $baris['poin'];
            $baris['peringkat'] = $peringkatBerjalan;
            $daftar[] = $baris;

            if ((int) $baris['user']->id === (int) $murid->id) {
                $peringkatSaya = $peringkatBerjalan;
            }
        }

        return [
            'peringkat' => $peringkatSaya,
            'total' => $urutPoin->count(),
            'daftar' => collect($daftar),
        ];
    }
}
