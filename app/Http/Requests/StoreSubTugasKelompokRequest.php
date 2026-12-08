<?php

namespace App\Http\Requests;

use App\Models\Kelompok;
use App\Models\SubTugasKelompok;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSubTugasKelompokRequest extends FormRequest
{
    public function authorize(): bool
    {
        $kelompok = $this->route('kelompok');

        return $kelompok instanceof Kelompok
            && ($this->user()?->can('kelolaSubTugas', $kelompok) ?? false);
    }

    public function rules(): array
    {
        /** @var Kelompok $kelompok */
        $kelompok = $this->route('kelompok');

        return [
            'ditugaskan_ke' => [
                'required',
                'integer',
                Rule::exists('anggota_kelompok', 'user_id')
                    ->where(fn ($query) => $query->where('kelompok_id', $kelompok->id)),
            ],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['nullable', Rule::in(SubTugasKelompok::STATUS)],
            'tenggat_waktu' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'ditugaskan_ke.required' => 'Pilih anggota yang bertanggung jawab atas sub-tugas ini.',
            'ditugaskan_ke.exists' => 'Anggota yang dipilih bukan bagian dari kelompok ini.',
            'judul.required' => 'Judul sub-tugas wajib diisi.',
            'judul.max' => 'Judul sub-tugas maksimal 255 karakter.',
            'status.in' => 'Status sub-tugas tidak valid.',
            'tenggat_waktu.date' => 'Format tenggat waktu tidak valid.',
        ];
    }
}
