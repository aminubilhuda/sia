<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTagihanSppRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'siswa_id' => 'required|exists:siswa,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajaran,id',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'tarif_spp_id' => 'required|exists:tarif_spp,id',
            'nominal_tagihan' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'denda' => 'nullable|numeric|min:0',
            'status' => 'required|string',
            'tanggal_jatuh_tempo' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Siswa tidak ditemukan.',
            'tahun_pelajaran_id.required' => 'Tahun pelajaran wajib dipilih.',
            'tahun_pelajaran_id.exists' => 'Tahun pelajaran tidak ditemukan.',
            'bulan.required' => 'Bulan wajib diisi.',
            'bulan.integer' => 'Bulan harus berupa angka.',
            'bulan.min' => 'Bulan minimal 1.',
            'bulan.max' => 'Bulan maksimal 12.',
            'tahun.required' => 'Tahun wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.min' => 'Tahun minimal 2020.',
            'tahun.max' => 'Tahun maksimal 2100.',
            'tarif_spp_id.required' => 'Tarif SPP wajib dipilih.',
            'tarif_spp_id.exists' => 'Tarif SPP tidak ditemukan.',
            'nominal_tagihan.required' => 'Nominal tagihan wajib diisi.',
            'nominal_tagihan.numeric' => 'Nominal tagihan harus berupa angka.',
            'nominal_tagihan.min' => 'Nominal tagihan minimal 0.',
            'diskon.numeric' => 'Diskon harus berupa angka.',
            'diskon.min' => 'Diskon minimal 0.',
            'denda.numeric' => 'Denda harus berupa angka.',
            'denda.min' => 'Denda minimal 0.',
            'status.required' => 'Status wajib diisi.',
            'tanggal_jatuh_tempo.required' => 'Tanggal jatuh tempo wajib diisi.',
            'tanggal_jatuh_tempo.date' => 'Format tanggal jatuh tempo tidak valid.',
        ];
    }
}
