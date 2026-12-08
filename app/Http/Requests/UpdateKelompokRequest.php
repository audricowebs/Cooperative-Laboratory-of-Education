<?php

namespace App\Http\Requests;

use App\Models\Kelompok;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKelompokRequest extends FormRequest
{
    public function authorize(): bool
    {
        $kelompok = $this->route('kelompok');

        return $kelompok instanceof Kelompok
            && ($this->user()?->can('update', $kelompok) ?? false);
    }

    public function rules(): array
    {
        /** @var Kelompok $kelompok */
        $kelompok = $this->route('kelompok');
        $kelasId = $this->integer('kelas_id');

        return [
            'nomor' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('kelompok', 'nomor')
                    ->where(fn ($query) => $query
                        ->where('tugas_id', $kelompok->tugas_id)
                        ->where('kelas_id', $kelasId))
                    ->ignore($kelompok->id),
            ],
            'kelas_id' => [
                'required',
                'integer',
                Rule::exists('tugas_kelas', 'kelas_id')
                    ->where(fn ($query) => $query->where('tugas_id', $kelompok->tugas_id)),
            ],
            'deskripsi' => ['required', 'string'],
            'anggota' => ['required', 'array', 'min:2'],
            'anggota.*' => [
                'integer',
                'distinct',
                Rule::exists('users', 'id')
                    ->where('role', 'murid')
                    ->where('kelas_id', $kelasId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor.required' => 'Nomor kelompok wajib diisi.',
            'nomor.integer' => 'Nomor kelompok harus berupa bilangan bulat.',
            'nomor.min' => 'Nomor kelompok minimal 1.',
            'nomor.unique' => 'Nomor kelompok sudah dipakai pada tugas dan kelas ini.',
            'kelas_id.required' => 'Pilih kelas untuk kelompok ini.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'deskripsi.required' => 'Deskripsi kelompok wajib diisi.',
            'anggota.required' => 'Pilih minimal 2 anggota kelompok.',
            'anggota.min' => 'Pilih minimal 2 anggota kelompok.',
            'anggota.*.distinct' => 'Anggota kelompok tidak boleh ganda.',
            'anggota.*.exists' => 'Murid yang dipilih tidak valid.',
        ];
    }
}
