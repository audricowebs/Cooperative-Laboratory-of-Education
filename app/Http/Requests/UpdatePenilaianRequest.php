<?php

namespace App\Http\Requests;

use App\Models\Pengumpulan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        $pengumpulan = $this->route('pengumpulan');

        if (! $pengumpulan instanceof Pengumpulan) {
            return false;
        }

        $pengumpulan->loadMissing('tugas');

        return $this->user()?->can('nilai', [$pengumpulan->tugas, $pengumpulan]) ?? false;
    }

    public function rules(): array
    {
        $sedangRevisi = $this->input('aksi', 'nilai') === 'revisi';

        return [
            'aksi' => ['nullable', 'in:nilai,revisi'],
            'nilai' => [Rule::requiredIf(! $sedangRevisi), 'nullable', 'integer', 'min:0', 'max:100'],
            'rating_murid' => [Rule::requiredIf(! $sedangRevisi), 'nullable', 'integer', 'min:1', 'max:5'],
            'komentar_guru' => ['nullable', 'string'],
            'catatan_guru' => [Rule::requiredIf($sedangRevisi), 'nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'aksi.in' => 'Tindakan penilaian tidak valid.',
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.integer' => 'Nilai harus berupa bilangan bulat.',
            'nilai.min' => 'Nilai minimal 0.',
            'nilai.max' => 'Nilai maksimal 100.',
            'rating_murid.required' => 'Rating murid wajib dipilih.',
            'rating_murid.integer' => 'Rating murid harus berupa bilangan bulat.',
            'rating_murid.min' => 'Rating murid minimal 1.',
            'rating_murid.max' => 'Rating murid maksimal 5.',
            'catatan_guru.required' => 'Tuliskan catatan perbaikan agar murid tahu bagian yang harus direvisi.',
            'catatan_guru.max' => 'Catatan guru maksimal 2000 karakter.',
        ];
    }
}
