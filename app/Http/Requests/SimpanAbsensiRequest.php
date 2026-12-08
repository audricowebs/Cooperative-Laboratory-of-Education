<?php

namespace App\Http\Requests;

use App\Models\Absensi;
use App\Models\Pertemuan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanAbsensiRequest extends FormRequest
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
            'absensi' => ['nullable', 'array'],
            'absensi.*.status' => ['required', 'string', Rule::in(Absensi::STATUS)],
            'absensi.*.keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'absensi.array' => 'Format data absensi tidak valid.',
            'absensi.*.status.required' => 'Status kehadiran wajib dipilih.',
            'absensi.*.status.in' => 'Status kehadiran harus Hadir, Izin, Sakit, atau Alfa.',
            'absensi.*.keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ];
    }
}
