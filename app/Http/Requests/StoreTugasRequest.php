<?php

namespace App\Http\Requests;

use App\Models\Tugas;

class StoreTugasRequest extends BaseTugasRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Tugas::class) ?? false;
    }

    public function rules(): array
    {
        return $this->aturanDasar(true);
    }
}
