<?php

namespace App\Http\Requests;

use App\Models\Pertemuan;

class UpdatePertemuanRequest extends BasePertemuanRequest
{
    public function authorize(): bool
    {
        $pertemuan = $this->route('pertemuan');

        return $this->user()?->role === 'guru'
            && $pertemuan instanceof Pertemuan
            && (int) $pertemuan->guru_id === (int) $this->user()->id;
    }
}
