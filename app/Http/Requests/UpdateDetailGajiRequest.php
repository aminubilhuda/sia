<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDetailGajiRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gaji_pegawai_id' => 'required|exists:gaji_pegawai,id',
            'komponen_gaji_id' => 'required|exists:komponen_gaji,id',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'gaji_pegawai_id.required' => 'Gaji pegawai wajib dipilih.',
            'gaji_pegawai_id.exists' => 'Gaji pegawai tidak ditemukan.',
            'komponen_gaji_id.required' => 'Komponen gaji wajib dipilih.',
            'komponen_gaji_id.exists' => 'Komponen gaji tidak ditemukan.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal minimal 0.',
        ];
    }
}
