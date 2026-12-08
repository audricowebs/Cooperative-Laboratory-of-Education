<?php

namespace App\Notifications;

use App\Models\Materi;

class MateriBaruNotification extends BaseDatabaseNotification
{
    public function __construct(public Materi $materi)
    {
        $this->materi->loadMissing('mapel');
    }

    public function toArray(object $notifiable): array
    {
        $mapel = $this->materi->mapel->nama_mapel ?? 'Mata Pelajaran';

        return [
            'kategori' => 'materi_baru',
            'judul' => 'Materi Baru: ' . $this->materi->judul,
            'pesan' => "Bahan ajar baru pada mapel {$mapel}.",
            'ikon' => 'fa-book-open',
            'warna' => 'blue',
            'url' => route('murid.materi.show', $this->materi->id),
        ];
    }
}
