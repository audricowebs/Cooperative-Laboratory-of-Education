<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BasePertemuanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'mapel_id' => ['required', 'integer', 'exists:mapel,id'],
            'tanggal' => ['required', 'date'],
            'topik' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'mapel_id.exists' => 'Mata pelajaran yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal pertemuan wajib diisi.',
            'tanggal.date' => 'Tanggal pertemuan tidak valid.',
            'topik.max' => 'Topik maksimal 255 karakter.',
        ];
    }
}
