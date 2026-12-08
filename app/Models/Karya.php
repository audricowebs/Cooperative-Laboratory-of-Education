<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Table('karya')]
#[Fillable(['user_id', 'judul', 'deskripsi', 'tautan', 'berkas', 'status', 'catatan_wali', 'disetujui_oleh', 'disetujui_pada'])]
class Karya extends Model
{
    // status karya: menunggu (baru dikirim), disetujui (tampil di galeri), ditolak (dikembalikan ke murid)

    protected function casts(): array
    {
        return [
            'disetujui_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function apresiasi(): HasMany{
        return $this->hasMany(Apresiasi::class);
    }

    public function komentars(): MorphMany
    {
        return $this->morphMany(Komentar::class, 'komentarable')->latest();
    }

    // wali kelas / admin yang menyetujui karya ini
    public function penyetuju(): BelongsTo{
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    // hanya karya yang sudah disetujui (yang boleh tampil ke semua orang)
    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    // karya yang masih menunggu dan jadi tanggung jawab wali kelas ini (murid di kelas yang dia walikan)
    public function scopeMenungguUntuk($query, User $user)
    {
        $query->where('status', 'menunggu')
            ->whereHas('user.kelas', fn ($q) => $q->where('wali_id', $user->id));
    }

    // siapa yang boleh menyetujui karya ini: hanya wali kelas si pembuat (admin tidak menyetujui).
    // murid tanpa kelas / kelas yang belum ada walinya harus ditunggu sampai walinya ditetapkan.
    public function penyetujuBoleh(User $user): bool
    {
        $kelas = $this->user?->kelas;

        if ($kelas && $kelas->wali_id) {
            return (int) $kelas->wali_id === (int) $user->id;
        }

        return false;
    }

    // karya boleh dibuka kalau sudah disetujui, atau yang membuka adalah pembuatnya / penyetujunya
    public function bisaDibukaOleh(?User $user): bool
    {
        if ($this->status === 'disetujui') {
            return true;
        }

        if (! $user) {
            return false;
        }

        if ((int) $this->user_id === (int) $user->id) {
            return true;
        }

        return $this->penyetujuBoleh($user);
    }

    // URL berkas karya: selalu lewat route ber-otorisasi (publik hanya bila sudah disetujui)
    public function berkasUrl(): ?string
    {
        return $this->berkas ? route('karya.berkas', $this) : null;
    }
}
