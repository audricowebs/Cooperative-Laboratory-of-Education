<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseTugasRequest extends FormRequest
{
    /**
     * Aturan validasi bersama untuk pembuatan dan pembaruan tugas.
     */
    protected function aturanDasar(bool $wajibSetelahSekarang): array
    {
        $aturanTenggat = ['required', 'date'];
        if ($wajibSetelahSekarang) {
            $aturanTenggat[] = 'after_or_equal:now';
        }

        return [
            'mapel_id' => ['required', 'integer', 'exists:mapel,id'],
            'judul' => ['required', 'string', 'max:255'],
            'kelas' => ['required_without:murid', 'array'],
            'kelas.*' => ['integer', 'distinct', 'exists:kelas,id'],
            'murid' => ['required_without:kelas', 'array'],
            'murid.*' => ['integer', 'distinct', Rule::exists('users', 'id')->where('role', 'murid')],
            'jenis' => ['required', 'in:Individu,Kelompok'],
            'tenggat' => $aturanTenggat,
            'deskripsi' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'mapel_id.exists' => 'Mata pelajaran yang dipilih tidak valid.',
            'judul.required' => 'Judul tugas wajib diisi.',
            'judul.max' => 'Judul tugas maksimal 255 karakter.',
            'kelas.required_without' => 'Pilih minimal satu kelas atau satu murid.',
            'kelas.array' => 'Pilihan kelas tidak valid.',
            'kelas.*.integer' => 'Kelas yang dipilih tidak valid.',
            'kelas.*.distinct' => 'Kelas yang dipilih tidak boleh ganda.',
            'kelas.*.exists' => 'Kelas yang dipilih tidak valid.',
            'murid.required_without' => 'Pilih minimal satu kelas atau satu murid.',
            'murid.array' => 'Pilihan murid tidak valid.',
            'murid.*.integer' => 'Murid yang dipilih tidak valid.',
            'murid.*.distinct' => 'Murid yang dipilih tidak boleh ganda.',
            'murid.*.exists' => 'Murid yang dipilih tidak valid.',
            'jenis.required' => 'Jenis tugas wajib dipilih.',
            'jenis.in' => 'Jenis tugas harus Individu atau Kelompok.',
            'tenggat.required' => 'Tenggat waktu wajib diisi.',
            'tenggat.date' => 'Format tenggat waktu tidak valid.',
            'tenggat.after_or_equal' => 'Tenggat waktu tidak boleh sebelum waktu sekarang.',
            'deskripsi.required' => 'Deskripsi tugas wajib diisi.',
        ];
    }
}
