<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAbsensiSiswaRequest extends FormRequest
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
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajaran,id',
            'tanggal' => 'required|date',
            'jam_ke' => 'nullable|integer|min:1|max:20',
            'status' => 'required|string',
            'keterangan' => 'nullable|string',
            'surat_keterangan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Siswa tidak ditemukan.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas tidak ditemukan.',
            'mata_pelajaran_id.exists' => 'Mata pelajaran tidak ditemukan.',
            'tahun_pelajaran_id.required' => 'Tahun pelajaran wajib dipilih.',
            'tahun_pelajaran_id.exists' => 'Tahun pelajaran tidak ditemukan.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'jam_ke.integer' => 'Jam ke harus berupa angka.',
            'jam_ke.min' => 'Jam ke minimal 1.',
            'jam_ke.max' => 'Jam ke maksimal 20.',
            'status.required' => 'Status wajib diisi.',
        ];
    }
}
