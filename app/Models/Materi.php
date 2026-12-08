<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Table('materi')]
#[Fillable(['guru_id', 'mapel_id', 'judul', 'deskripsi', 'tautan', 'berkas'])]
class Materi extends Model
{
    public function guru(): BelongsTo{
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function mapel(): BelongsTo{
        return $this->belongsTo(Mapel::class);
    }

    public function komentars(): MorphMany
    {
        return $this->morphMany(Komentar::class, 'komentarable')->latest();
    }

    // URL berkas materi: lewat route ber-otorisasi (guru pengampu & murid di kelas terjadwal)
    public function berkasUrl(): ?string
    {
        return $this->berkas ? route('materi.berkas', $this) : null;
    }
}
