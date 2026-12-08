<?php

namespace App\Notifications;

use App\Models\Karya;

class StatusKaryaNotification extends BaseDatabaseNotification
{
    public function __construct(public Karya $karya)
    {
    }

    public function toArray(object $notifiable): array
    {
        $disetujui = $this->karya->status === 'disetujui';

        return [
            'kategori' => $disetujui ? 'karya_disetujui' : 'karya_ditolak',
            'judul' => ($disetujui ? 'Karya Disetujui: ' : 'Karya Dikembalikan: ') . $this->karya->judul,
            'pesan' => $disetujui
                ? 'Karyamu sudah disetujui wali kelas dan tampil di galeri.'
                : ($this->karya->catatan_wali
                    ? 'Catatan wali: ' . str($this->karya->catatan_wali)->limit(90)
                    : 'Karyamu perlu diperbaiki dan dikirim ulang.'),
            'ikon' => $disetujui ? 'fa-circle-check' : 'fa-circle-xmark',
            'warna' => $disetujui ? 'green' : 'amber',
            'url' => route('murid.karya.show', $this->karya->id),
        ];
    }
}
