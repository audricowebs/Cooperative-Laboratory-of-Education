<?php

namespace App\Http\Requests;

use App\Models\Pertemuan;
use Illuminate\Foundation\Http\FormRequest;

class BukaSesiPresensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $pertemuan = $this->route('pertemuan');

        return $this->user()?->role === 'guru'
            && $pertemuan instanceof Pertemuan
            && (int) $pertemuan->guru_id === (int) $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:180'],
        ];
    }

    public function messages(): array
    {
        return [
            'durasi_menit.required' => 'Durasi sesi wajib diisi.',
            'durasi_menit.integer' => 'Durasi sesi harus berupa bilangan bulat.',
            'durasi_menit.min' => 'Durasi sesi minimal 1 menit.',
            'durasi_menit.max' => 'Durasi sesi maksimal 180 menit.',
        ];
    }
}
