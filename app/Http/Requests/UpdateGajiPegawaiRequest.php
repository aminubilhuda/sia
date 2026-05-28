<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGajiPegawaiRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pegawai_id' => 'required|exists:pegawai,id',
            'periode_bulan' => 'required|integer|min:1|max:12',
            'periode_tahun' => 'required|integer|min:2020|max:2100',
            'total_penghasilan' => 'required|numeric|min:0',
            'total_potongan' => 'required|numeric|min:0',
            'status' => 'required|string',
            'tanggal_bayar' => 'nullable|date',
            'metode_bayar' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'pegawai_id.required' => 'Pegawai wajib dipilih.',
            'pegawai_id.exists' => 'Pegawai tidak ditemukan.',
            'periode_bulan.required' => 'Periode bulan wajib diisi.',
            'periode_bulan.integer' => 'Periode bulan harus berupa angka.',
            'periode_bulan.min' => 'Periode bulan minimal 1.',
            'periode_bulan.max' => 'Periode bulan maksimal 12.',
            'periode_tahun.required' => 'Periode tahun wajib diisi.',
            'periode_tahun.integer' => 'Periode tahun harus berupa angka.',
            'periode_tahun.min' => 'Periode tahun minimal 2020.',
            'periode_tahun.max' => 'Periode tahun maksimal 2100.',
            'total_penghasilan.required' => 'Total penghasilan wajib diisi.',
            'total_penghasilan.numeric' => 'Total penghasilan harus berupa angka.',
            'total_penghasilan.min' => 'Total penghasilan minimal 0.',
            'total_potongan.required' => 'Total potongan wajib diisi.',
            'total_potongan.numeric' => 'Total potongan harus berupa angka.',
            'total_potongan.min' => 'Total potongan minimal 0.',
            'status.required' => 'Status wajib diisi.',
            'tanggal_bayar.date' => 'Format tanggal bayar tidak valid.',
        ];
    }
}
