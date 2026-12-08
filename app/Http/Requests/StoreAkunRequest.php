<?php

namespace App\Http\Requests;

class StoreAkunRequest extends BaseAkunRequest
{
    public function rules(): array
    {
        return $this->aturanDasar();
    }
}
