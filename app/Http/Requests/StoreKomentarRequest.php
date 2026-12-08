<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreKomentarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'komentarable_type' => ['required', 'in:materi,karya'],
            'komentarable_id' => ['required', 'integer', 'min:1'],
            'isi_komentar' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'komentarable_type.required' => 'Target diskusi tidak valid.',
            'komentarable_type.in' => 'Target diskusi tidak dikenali.',
            'komentarable_id.required' => 'Target diskusi tidak valid.',
            'isi_komentar.required' => 'Komentar tidak boleh kosong.',
            'isi_komentar.max' => 'Komentar maksimal 2000 karakter.',
        ];
    }
}
