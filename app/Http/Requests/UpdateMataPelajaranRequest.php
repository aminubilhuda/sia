<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMataPelajaranRequest extends FormRequest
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
            'kode' => ['required', 'string', 'max:20', Rule::unique('mata_pelajaran', 'kode')->ignore($this->route('mata_pelajaran'))],
            'nama' => 'required|string|max:255',
            'kelompok' => 'required|in:A,B,C,Muatan Lokal,Ekstra',
            'tingkat' => 'required|in:7,8,9,10,11,12',
            'jurusan_id' => 'nullable|exists:jurusans,id',
            'jam_per_minggu' => 'nullable|integer|min:1|max:50',
            'kkm' => 'nullable|integer|min:0|max:100',
            'capaian_pembelajaran' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'kurikulum_id.required' => 'Kurikulum wajib dipilih.',
            'kurikulum_id.exists' => 'Kurikulum tidak ditemukan.',
            'kode.required' => 'Kode mata pelajaran wajib diisi.',
            'kode.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama.required' => 'Nama mata pelajaran wajib diisi.',
            'kelompok.required' => 'Kelompok wajib dipilih.',
            'kelompok.in' => 'Kelompok tidak valid.',
            'tingkat.required' => 'Tingkat wajib dipilih.',
            'tingkat.in' => 'Tingkat tidak valid.',
            'jam_per_minggu.integer' => 'Jam per minggu harus berupa angka.',
            'jam_per_minggu.min' => 'Jam per minggu minimal 1.',
            'kkm.integer' => 'KKM harus berupa angka.',
            'kkm.min' => 'KKM minimal 0.',
            'kkm.max' => 'KKM maksimal 100.',
        ];
    }
}
