<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KenaikanKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $kelasAsalId = $this->integer('kelas_asal_id');

        return [
            'kelas_asal_id' => ['required', 'integer', 'exists:kelas,id'],
            'kelas_tujuan_id' => ['required', 'integer', 'different:kelas_asal_id', 'exists:kelas,id'],
            'murid_ids' => ['required', 'array', 'min:1'],
            'murid_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('users', 'id')
                    ->where('role', 'murid')
                    ->where('kelas_id', $kelasAsalId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'kelas_asal_id.required' => 'Pilih kelas asal terlebih dahulu.',
            'kelas_asal_id.exists' => 'Kelas asal tidak ditemukan.',
            'kelas_tujuan_id.required' => 'Pilih kelas tujuan kenaikan kelas.',
            'kelas_tujuan_id.different' => 'Kelas tujuan harus berbeda dengan kelas asal.',
            'kelas_tujuan_id.exists' => 'Kelas tujuan tidak ditemukan.',
            'murid_ids.required' => 'Pilih minimal satu murid yang akan dinaikkan kelasnya.',
            'murid_ids.min' => 'Pilih minimal satu murid yang akan dinaikkan kelasnya.',
            'murid_ids.*.exists' => 'Salah satu murid yang dipilih tidak berada di kelas asal.',
        ];
    }
}
