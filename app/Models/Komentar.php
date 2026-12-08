<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Table('komentars')]
#[Fillable(['user_id', 'komentarable_id', 'komentarable_type', 'isi_komentar'])]
class Komentar extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function komentarable(): MorphTo
    {
        return $this->morphTo();
    }
}
