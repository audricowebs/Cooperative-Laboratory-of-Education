<?php

namespace App\Http\Requests;

use App\Models\Kelompok;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKelompokRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Kelompok::class) ?? false;
    }

    public function rules(): array
    {
        $guruId = (int) $this->user()->id;
        $tugasId = $this->integer('tugas_id');
        $kelasId = $this->integer('kelas_id');

        return [
            'tugas_id' => [
                'required',
                'integer',
                Rule::exists('tugas', 'id')
                    ->where('guru_id', $guruId)
                    ->where('jenis', 'Kelompok'),
            ],
            'nomor' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('kelompok', 'nomor')
                    ->where(fn ($query) => $query
                        ->where('tugas_id', $tugasId)
                        ->where('kelas_id', $kelasId)),
            ],
            'kelas_id' => [
                'required',
                'integer',
                Rule::exists('tugas_kelas', 'kelas_id')
                    ->where(fn ($query) => $query->where('tugas_id', $tugasId)),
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
            'tugas_id.required' => 'Pilih tugas yang akan diberi kelompok.',
            'tugas_id.integer' => 'Tugas yang dipilih tidak valid.',
            'tugas_id.exists' => 'Tugas yang dipilih tidak valid.',
            'nomor.required' => 'Nomor kelompok wajib diisi.',
            'nomor.integer' => 'Nomor kelompok harus berupa bilangan bulat.',
            'nomor.min' => 'Nomor kelompok minimal 1.',
            'nomor.unique' => 'Nomor kelompok sudah dipakai pada tugas dan kelas ini.',
            'kelas_id.required' => 'Pilih kelas untuk kelompok ini.',
            'kelas_id.integer' => 'Kelas yang dipilih tidak valid.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'deskripsi.required' => 'Deskripsi kelompok wajib diisi.',
            'anggota.required' => 'Pilih minimal 2 anggota kelompok.',
            'anggota.array' => 'Anggota kelompok tidak valid.',
            'anggota.min' => 'Pilih minimal 2 anggota kelompok.',
            'anggota.*.integer' => 'Murid yang dipilih tidak valid.',
            'anggota.*.distinct' => 'Anggota kelompok tidak boleh ganda.',
            'anggota.*.exists' => 'Murid yang dipilih tidak valid.',
        ];
    }
}
