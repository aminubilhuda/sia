<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTarifSppRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajaran,id',
            'tingkat' => 'required|integer|min:1|max:3',
            'nama_tarif' => 'required|string|max:100',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_pelajaran_id.required' => 'Tahun pelajaran wajib dipilih.',
            'tahun_pelajaran_id.exists' => 'Tahun pelajaran tidak ditemukan.',
            'tingkat.required' => 'Tingkat wajib diisi.',
            'tingkat.integer' => 'Tingkat harus berupa angka.',
            'tingkat.min' => 'Tingkat minimal 1.',
            'tingkat.max' => 'Tingkat maksimal 3.',
            'nama_tarif.required' => 'Nama tarif wajib diisi.',
            'nama_tarif.max' => 'Nama tarif maksimal 100 karakter.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal minimal 0.',
        ];
    }
}
