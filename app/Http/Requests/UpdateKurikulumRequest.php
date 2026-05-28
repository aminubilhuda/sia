<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKurikulumRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:20|unique:kurikulum,kode,'.($this->route('kurikulum')->id ?? 0),
            'deskripsi' => 'nullable|string',
            'tipe_penilaian' => 'nullable|string|max:50',
            'tipe_rapor' => 'nullable|string|max:50',
            'komponen_nilai' => 'nullable|array',
            'komponen_nilai.*' => 'string',
            'bobot_nilai' => 'nullable|array',
            'bobot_nilai.*' => 'numeric|min:0|max:100',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kurikulum wajib diisi.',
            'kode.required' => 'Kode kurikulum wajib diisi.',
            'kode.unique' => 'Kode kurikulum sudah digunakan.',
            'komponen_nilai.array' => 'Komponen nilai harus berupa array.',
            'bobot_nilai.array' => 'Bobot nilai harus berupa array.',
            'bobot_nilai.*.numeric' => 'Bobot nilai harus berupa angka.',
            'bobot_nilai.*.min' => 'Bobot nilai minimal 0.',
            'bobot_nilai.*.max' => 'Bobot nilai maksimal 100.',
        ];
    }
}
