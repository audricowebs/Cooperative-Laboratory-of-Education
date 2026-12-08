<?php

namespace App\Notifications;

use App\Models\Pengumuman;

class PengumumanBaruNotification extends BaseDatabaseNotification
{
    public function __construct(public Pengumuman $pengumuman)
    {
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kategori' => 'pengumuman_baru',
            'judul' => 'Pengumuman: ' . $this->pengumuman->judul,
            'pesan' => str(strip_tags($this->pengumuman->isi))->limit(95),
            'ikon' => 'fa-bullhorn',
            'warna' => 'blue',
            'url' => route('beranda'),
        ];
    }
}
