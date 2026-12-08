<?php

namespace App\Http\Requests;

use App\Models\User;

class UpdateAkunRequest extends BaseAkunRequest
{
    public function rules(): array
    {
        $akun = $this->route('akun');

        return $this->aturanDasar($akun instanceof User ? $akun : null);
    }
}
