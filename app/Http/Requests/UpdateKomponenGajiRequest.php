<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKomponenGajiRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'tipe' => 'required|string|in:penghasilan,potongan',
            'kategori' => 'required|string|max:50',
            'formula' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama komponen wajib diisi.',
            'nama.max' => 'Nama komponen maksimal 100 karakter.',
            'tipe.required' => 'Tipe wajib dipilih.',
            'tipe.in' => 'Tipe harus penghasilan atau potongan.',
            'kategori.required' => 'Kategori wajib diisi.',
            'kategori.max' => 'Kategori maksimal 50 karakter.',
        ];
    }
}
