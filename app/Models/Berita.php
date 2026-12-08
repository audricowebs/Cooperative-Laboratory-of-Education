<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'slug', 'kategori', 'ringkasan', 'isi', 'tanggal', 'lokasi', 'is_published'])]
class Berita extends Model
{
    public const KATEGORI = ['berita', 'agenda'];

    /**
     * Blog memakai slug di URL: /berita/contoh-judul
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeAgenda(Builder $query): Builder
    {
        return $query->where('kategori', 'agenda');
    }

    public function scopeBerita(Builder $query): Builder
    {
        return $query->where('kategori', 'berita');
    }

    public function labelKategori(): string
    {
        return $this->kategori === 'agenda' ? 'Agenda' : 'Berita';
    }
}
