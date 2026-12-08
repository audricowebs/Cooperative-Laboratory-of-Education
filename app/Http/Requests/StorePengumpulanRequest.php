<?php

namespace App\Http\Requests;

use App\Models\Tugas;
use Illuminate\Foundation\Http\FormRequest;

class StorePengumpulanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $tugas = $this->route('tugas');

        return $tugas instanceof Tugas
            && ($this->user()?->can('kumpul', $tugas) ?? false);
    }

    public function rules(): array
    {
        return [
            'link_tugas' => ['required_without:berkas', 'nullable', 'url', 'max:255'],
            'berkas' => [
                'required_without:link_tugas',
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
            'link_tugas.required_without' => 'Isi link atau unggah berkas.',
            'link_tugas.url' => 'Format link tidak valid (harus diawali http:// atau https://).',
            'link_tugas.max' => 'Link maksimal 255 karakter.',
            'berkas.required_without' => 'Isi link atau unggah berkas.',
            'berkas.file' => 'Berkas tidak valid.',
            'berkas.uploaded' => 'Berkas gagal diunggah, ukurannya melebihi batas server.',
            'berkas.mimes' => 'Berkas harus berupa foto, video, atau dokumen.',
            'berkas.max' => 'Ukuran berkas maksimal 20 MB.',
        ];
    }
}
