<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRekapNilaiRequest extends FormRequest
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
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajaran,id',
            'semester' => 'required|in:1,2',
            'nilai_pengetahuan' => 'nullable|numeric|min:0|max:100',
            'nilai_keterampilan' => 'nullable|numeric|min:0|max:100',
            'nilai_sikap_spiritual' => 'nullable|numeric|min:0|max:100',
            'nilai_sikap_sosial' => 'nullable|numeric|min:0|max:100',
            'nilai_akhir' => 'required|numeric|min:0|max:100',
            'predikat' => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string',
            'tuntas' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Siswa tidak ditemukan.',
            'mata_pelajaran_id.required' => 'Mata pelajaran wajib dipilih.',
            'mata_pelajaran_id.exists' => 'Mata pelajaran tidak ditemukan.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas tidak ditemukan.',
            'tahun_pelajaran_id.required' => 'Tahun pelajaran wajib dipilih.',
            'tahun_pelajaran_id.exists' => 'Tahun pelajaran tidak ditemukan.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester harus 1 atau 2.',
            'nilai_pengetahuan.numeric' => 'Nilai pengetahuan harus berupa angka.',
            'nilai_pengetahuan.min' => 'Nilai pengetahuan minimal 0.',
            'nilai_pengetahuan.max' => 'Nilai pengetahuan maksimal 100.',
            'nilai_keterampilan.numeric' => 'Nilai keterampilan harus berupa angka.',
            'nilai_keterampilan.min' => 'Nilai keterampilan minimal 0.',
            'nilai_keterampilan.max' => 'Nilai keterampilan maksimal 100.',
            'nilai_sikap_spiritual.numeric' => 'Nilai sikap spiritual harus berupa angka.',
            'nilai_sikap_spiritual.min' => 'Nilai sikap spiritual minimal 0.',
            'nilai_sikap_spiritual.max' => 'Nilai sikap spiritual maksimal 100.',
            'nilai_sikap_sosial.numeric' => 'Nilai sikap sosial harus berupa angka.',
            'nilai_sikap_sosial.min' => 'Nilai sikap sosial minimal 0.',
            'nilai_sikap_sosial.max' => 'Nilai sikap sosial maksimal 100.',
            'nilai_akhir.required' => 'Nilai akhir wajib diisi.',
            'nilai_akhir.numeric' => 'Nilai akhir harus berupa angka.',
            'nilai_akhir.min' => 'Nilai akhir minimal 0.',
            'nilai_akhir.max' => 'Nilai akhir maksimal 100.',
            'predikat.max' => 'Predikat maksimal 20 karakter.',
        ];
    }
}
