<?php

namespace App\Http\Requests;

class StorePertemuanRequest extends BasePertemuanRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'guru';
    }
}
