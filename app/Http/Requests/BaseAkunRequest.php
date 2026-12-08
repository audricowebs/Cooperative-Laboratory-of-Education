<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseAkunRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * Aturan validasi bersama untuk pembuatan dan pembaruan akun guru/murid.
     */
    protected function aturanDasar(?User $akun = null): array
    {
        return [
            'role' => ['required', 'in:guru,murid'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($akun?->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($akun?->id),
            ],
            'password' => [$akun ? 'nullable' : 'required', 'string', 'min:6'],
            'rayon' => ['nullable', 'string', 'max:50'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'mapel' => ['nullable', 'array'],
            'mapel.*' => ['integer', 'exists:mapel,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'Peran akun wajib dipilih.',
            'role.in' => 'Peran akun harus guru atau murid.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah dipakai akun lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'rayon.max' => 'Rayon maksimal 50 karakter.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'mapel.*.exists' => 'Mata pelajaran yang dipilih tidak valid.',
        ];
    }
}
