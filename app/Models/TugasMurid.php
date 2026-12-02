<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('tugas_murid')]
#[Fillable(['tugas_id', 'user_id'])]
class TugasMurid extends Model
{
    public function tugas(): BelongsTo{
        return $this->belongsTo(Tugas::class);
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
