<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckInPresensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'murid';
    }

    public function rules(): array
    {
        return [
            'kode_sesi' => ['required', 'string', 'max:16'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_sesi.required' => 'Masukkan kode sesi presensi terlebih dahulu.',
            'kode_sesi.max' => 'Kode sesi maksimal 16 karakter.',
        ];
    }
}
