<?php

namespace App\Notifications;

use App\Models\Tugas;

class TugasBaruNotification extends BaseDatabaseNotification
{
    public function __construct(public Tugas $tugas)
    {
        $this->tugas->loadMissing('mapel');
    }

    public function toArray(object $notifiable): array
    {
        $mapel = $this->tugas->mapel->nama_mapel ?? 'Mata Pelajaran';

        return [
            'kategori' => 'tugas_baru',
            'judul' => 'Tugas Baru: ' . $this->tugas->judul,
            'pesan' => "{$mapel} · Tenggat " . $this->tugas->tenggat->translatedFormat('d M Y, H:i'),
            'ikon' => 'fa-clipboard-list',
            'warna' => 'blue',
            'url' => route('murid.tugas.show', $this->tugas->id),
        ];
    }
}
