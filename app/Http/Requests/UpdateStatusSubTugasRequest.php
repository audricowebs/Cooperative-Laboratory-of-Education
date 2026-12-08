<?php

namespace App\Http\Requests;

use App\Models\Kelompok;
use App\Models\SubTugasKelompok;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusSubTugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        $kelompok = $this->route('kelompok');
        $subTugas = $this->route('subTugas');

        return $kelompok instanceof Kelompok
            && $subTugas instanceof SubTugasKelompok
            && (int) $subTugas->kelompok_id === (int) $kelompok->id
            && ($this->user()?->can('kelolaSubTugas', $kelompok) ?? false);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(SubTugasKelompok::STATUS)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status sub-tugas wajib dipilih.',
            'status.in' => 'Status sub-tugas harus To Do, In Progress, atau Selesai.',
        ];
    }
}
