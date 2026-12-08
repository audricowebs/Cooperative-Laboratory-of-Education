<?php

namespace App\Http\Requests;

use App\Models\Pengumpulan;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePengumpulanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $pengumpulan = $this->route('pengumpulan');

        if (! $pengumpulan instanceof Pengumpulan) {
            return false;
        }

        $pengumpulan->loadMissing('tugas');

        return $this->user()?->can('revisiPengumpulan', [$pengumpulan->tugas, $pengumpulan]) ?? false;
    }

    public function rules(): array
    {
        return [
            'link_tugas' => ['nullable', 'url', 'max:255'],
            'berkas' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi,webm,pdf,doc,docx,ppt,pptx,xls,xlsx',
                'max:20480',
            ],
            'catatan_siswa' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'link_tugas.url' => 'Format link tidak valid (harus diawali http:// atau https://).',
            'link_tugas.max' => 'Link maksimal 255 karakter.',
            'berkas.file' => 'Berkas tidak valid.',
            'berkas.uploaded' => 'Berkas gagal diunggah, ukurannya melebihi batas server.',
            'berkas.mimes' => 'Berkas harus berupa foto, video, atau dokumen.',
            'berkas.max' => 'Ukuran berkas maksimal 20 MB.',
        ];
    }
}
