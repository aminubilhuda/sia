<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKelasRequest extends FormRequest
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
            'kurikulum_id' => 'required|exists:kurikulum,id',
            'nama_kelas' => 'required|string|max:50',
            'tingkat' => 'required|string|max:10',
            'jurusan_id' => 'nullable|exists:jurusans,id',
            'wali_kelas_id' => 'nullable|exists:pegawai,id',
            'kapasitas' => 'nullable|integer|min:1|max:100',
            'ruangan' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_pelajaran_id.required' => 'Tahun pelajaran wajib dipilih.',
            'tahun_pelajaran_id.exists' => 'Tahun pelajaran tidak ditemukan.',
            'kurikulum_id.required' => 'Kurikulum wajib dipilih.',
            'kurikulum_id.exists' => 'Kurikulum tidak ditemukan.',
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tingkat.required' => 'Tingkat kelas wajib diisi.',
            'wali_kelas_id.exists' => 'Wali kelas tidak ditemukan.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka.',
            'kapasitas.min' => 'Kapasitas minimal 1.',
            'kapasitas.max' => 'Kapasitas maksimal 100.',
        ];
    }
}
