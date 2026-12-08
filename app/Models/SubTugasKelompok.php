<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('sub_tugas_kelompok')]
#[Fillable(['kelompok_id', 'ditugaskan_ke', 'judul', 'deskripsi', 'status', 'tenggat_waktu'])]
class SubTugasKelompok extends Model
{
    public const STATUS = ['todo', 'in_progress', 'done'];

    public const LABEL_STATUS = [
        'todo' => 'To Do',
        'in_progress' => 'In Progress',
        'done' => 'Selesai',
    ];

    protected function casts(): array
    {
        return [
            'tenggat_waktu' => 'datetime',
        ];
    }

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(Kelompok::class);
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditugaskan_ke');
    }
}
