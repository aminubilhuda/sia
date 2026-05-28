<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTemplateRaporRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kurikulum_id' => 'required|exists:kurikulum,id',
            'tipe' => 'required|in:A,B',
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|string|max:50',
            'template_path' => 'nullable|string|max:255',
            'konfigurasi' => 'nullable|json',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'kurikulum_id.required' => 'Kurikulum wajib dipilih.',
            'kurikulum_id.exists' => 'Kurikulum tidak ditemukan.',
            'tipe.required' => 'Tipe wajib dipilih.',
            'tipe.in' => 'Tipe harus A atau B.',
            'nama.required' => 'Nama template wajib diisi.',
            'nama.max' => 'Nama template maksimal 100 karakter.',
            'jenjang.required' => 'Jenjang wajib diisi.',
            'jenjang.max' => 'Jenjang maksimal 50 karakter.',
            'template_path.max' => 'Template path maksimal 255 karakter.',
            'konfigurasi.json' => 'Konfigurasi harus berupa JSON yang valid.',
        ];
    }
}
