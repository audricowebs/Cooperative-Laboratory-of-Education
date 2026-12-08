<?php

namespace App\Http\Requests;

use App\Models\Kelompok;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AcakKelompokRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Kelompok::class) ?? false;
    }

    public function rules(): array
    {
        $guruId = (int) $this->user()->id;
        $tugasId = $this->integer('tugas_id');

        return [
            'tugas_id' => [
                'required',
                'integer',
                Rule::exists('tugas', 'id')
                    ->where('guru_id', $guruId)
                    ->where('jenis', 'Kelompok'),
            ],
            'kelas_id' => [
                'required',
                'integer',
                Rule::exists('tugas_kelas', 'kelas_id')
                    ->where(fn ($query) => $query->where('tugas_id', $tugasId)),
            ],
            'jumlah_per_kelompok' => ['required', 'integer', 'min:2'],
            'deskripsi' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'tugas_id.required' => 'Pilih tugas yang akan diberi kelompok.',
            'tugas_id.integer' => 'Tugas yang dipilih tidak valid.',
            'tugas_id.exists' => 'Tugas yang dipilih tidak valid.',
            'kelas_id.required' => 'Pilih kelas untuk kelompok ini.',
            'kelas_id.integer' => 'Kelas yang dipilih tidak valid.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'jumlah_per_kelompok.required' => 'Jumlah orang per kelompok wajib diisi.',
            'jumlah_per_kelompok.integer' => 'Jumlah orang per kelompok harus berupa bilangan bulat.',
            'jumlah_per_kelompok.min' => 'Jumlah orang per kelompok minimal 2.',
            'deskripsi.required' => 'Deskripsi kelompok wajib diisi.',
        ];
    }
}
