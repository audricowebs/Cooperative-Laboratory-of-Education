<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\Karya;
use App\Models\User;
use App\Models\UserBadge;

class BadgeService
{
    /**
     * Daftar lencana bawaan sistem gamifikasi CoLab-Edu.
     */
    public const DEFAULT_BADGES = [
        [
            'kode' => 'pemula_aktif',
            'nama' => 'Pembelajar Aktif',
            'deskripsi' => 'Berhasil mengumpulkan minimal 25 poin belajar.',
            'ikon' => 'fa-seedling',
            'warna' => 'green',
            'syarat_poin' => 25,
            'syarat_karya' => null,
        ],
        [
            'kode' => 'bintang_kelas',
            'nama' => 'Bintang Kelas',
            'deskripsi' => 'Berhasil mengumpulkan minimal 100 poin belajar.',
            'ikon' => 'fa-star',
            'warna' => 'amber',
            'syarat_poin' => 100,
            'syarat_karya' => null,
        ],
        [
            'kode' => 'juara_kolaborasi',
            'nama' => 'Master Kolaborasi',
            'deskripsi' => 'Berhasil mengumpulkan minimal 250 poin belajar.',
            'ikon' => 'fa-trophy',
            'warna' => 'amber',
            'syarat_poin' => 250,
            'syarat_karya' => null,
        ],
        [
            'kode' => 'kreator_perdana',
            'nama' => 'Kreator Perdana',
            'deskripsi' => 'Memiliki minimal 1 karya yang disetujui wali kelas.',
            'ikon' => 'fa-palette',
            'warna' => 'blue',
            'syarat_poin' => null,
            'syarat_karya' => 1,
        ],
        [
            'kode' => 'kreator_produktif',
            'nama' => 'Kreator Produktif',
            'deskripsi' => 'Memiliki minimal 3 karya yang disetujui wali kelas.',
            'ikon' => 'fa-gem',
            'warna' => 'blue',
            'syarat_poin' => null,
            'syarat_karya' => 3,
        ],
    ];

    /**
     * Pastikan lencana bawaan tersedia di tabel badges.
     */
    public static function pastikanDefaultBadges(): void
    {
        if (Badge::count() > 0) {
            return;
        }

        foreach (self::DEFAULT_BADGES as $badge) {
            Badge::firstOrCreate(['kode' => $badge['kode']], $badge);
        }
    }

    /**
     * Evaluasi dan berikan lencana yang berhak diraih murid.
     */
    public static function sinkronkanUntukMurid(User $murid, ?int $totalPoin = null, ?int $jumlahKaryaDisetujui = null): void
    {
        if ($murid->role !== 'murid') {
            return;
        }

        self::pastikanDefaultBadges();

        $totalPoin ??= PoinService::poinMurid($murid);
        $jumlahKaryaDisetujui ??= Karya::disetujui()->where('user_id', $murid->id)->count();

        $semuaBadge = Badge::all();
        $sudahDimiliki = UserBadge::where('user_id', $murid->id)->pluck('badge_id')->all();

        foreach ($semuaBadge as $badge) {
            if (in_array((int) $badge->id, array_map('intval', $sudahDimiliki), true)) {
                continue;
            }

            $memenuhiPoin = $badge->syarat_poin === null || $totalPoin >= $badge->syarat_poin;
            $memenuhiKarya = $badge->syarat_karya === null || $jumlahKaryaDisetujui >= $badge->syarat_karya;

            if ($memenuhiPoin && $memenuhiKarya) {
                UserBadge::firstOrCreate(
                    ['user_id' => $murid->id, 'badge_id' => $badge->id],
                    ['diperoleh_pada' => now()]
                );
            }
        }
    }
}
