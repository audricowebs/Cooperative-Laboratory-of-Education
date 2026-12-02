<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('tugas')]
#[Fillable(['guru_id', 'mapel_id', 'judul', 'jenis', 'tenggat', 'deskripsi'])]
class Tugas extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tenggat' => 'datetime',
        ];
    }

    public function guru(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function mapel(): BelongsTo{
        return $this->belongsTo(Mapel::class);
    }

    public function tugasKelas(): HasMany{
        return $this->hasMany(TugasKelas::class);
    }

    public function tugasMurid(): HasMany{
        return $this->hasMany(TugasMurid::class);
    }

    public function kelompok(): HasMany{
        return $this->hasMany(Kelompok::class);
    }

    public function pengumpulan(): HasMany{
        return $this->hasMany(Pengumpulan::class);
    }

    // tugas yang boleh dilihat murid: untuk kelasnya ATAU diberikan langsung ke dirinya (perorangan)
    public function scopeUntukMurid(Builder $query, User $murid): Builder
    {
        return $query->where(function (Builder $q) use ($murid) {
            $q->whereHas('tugasKelas', function ($tugasKelas) use ($murid) {
                $tugasKelas->where('kelas_id', $murid->kelas_id);
            })->orWhereHas('tugasMurid', function ($tugasMurid) use ($murid) {
                $tugasMurid->where('user_id', $murid->id);
            });
        });
    }
}
