<?php

namespace App\Http\Requests;

use App\Models\Tugas;

class UpdateTugasRequest extends BaseTugasRequest
{
    public function authorize(): bool
    {
        $tugas = $this->route('tugas');

        return $tugas instanceof Tugas
            && ($this->user()?->can('update', $tugas) ?? false);
    }

    public function rules(): array
    {
        return $this->aturanDasar(false);
    }
}
