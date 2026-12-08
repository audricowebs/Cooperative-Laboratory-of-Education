<?php

namespace App\Http\Requests;

use App\Models\TahunAjaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTahunAjaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $tahunAjaran = $this->route('tahunAjaran');
        $ignoreId = $tahunAjaran instanceof TahunAjaran ? $tahunAjaran->id : null;

        return [
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tahun_ajarans', 'nama')
                    ->where(fn ($query) => $query->where('semester', $this->input('semester')))
                    ->ignore($ignoreId),
            ],
            'semester' => ['required', Rule::in(TahunAjaran::SEMESTER)],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama tahun ajaran wajib diisi (contoh: 2026/2027).',
            'nama.max' => 'Nama tahun ajaran maksimal 50 karakter.',
            'nama.unique' => 'Kombinasi tahun ajaran dan semester tersebut sudah ada.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester harus Ganjil atau Genap.',
        ];
    }
}
