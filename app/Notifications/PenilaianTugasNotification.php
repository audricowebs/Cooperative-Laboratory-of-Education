<?php

namespace App\Notifications;

use App\Models\Pengumpulan;

class PenilaianTugasNotification extends BaseDatabaseNotification
{
    public function __construct(public Pengumpulan $pengumpulan, public bool $dimintaRevisi = false)
    {
        $this->pengumpulan->loadMissing('tugas');
    }

    public function toArray(object $notifiable): array
    {
        $judulTugas = $this->pengumpulan->tugas->judul ?? 'Tugas';

        if ($this->dimintaRevisi) {
            return [
                'kategori' => 'tugas_revisi',
                'judul' => 'Perlu Revisi: ' . $judulTugas,
                'pesan' => $this->pengumpulan->catatan_guru
                    ? 'Catatan guru: ' . str($this->pengumpulan->catatan_guru)->limit(90)
                    : 'Guru meminta Anda memperbaiki pengumpulan tugas ini.',
                'ikon' => 'fa-rotate-left',
                'warna' => 'amber',
                'url' => route('murid.tugas.show', $this->pengumpulan->tugas_id),
            ];
        }

        return [
            'kategori' => 'tugas_dinilai',
            'judul' => 'Tugas Dinilai: ' . $judulTugas,
            'pesan' => 'Nilai yang diperoleh: ' . (float) $this->pengumpulan->nilai . '/100.',
            'ikon' => 'fa-star',
            'warna' => 'green',
            'url' => route('murid.tugas.show', $this->pengumpulan->tugas_id),
        ];
    }
}
