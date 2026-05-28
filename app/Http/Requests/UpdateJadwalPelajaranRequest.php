<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateJadwalPelajaranRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'pegawai_id' => 'required|exists:pegawai,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajaran,id',
            'semester' => 'required|in:1,2',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_ke_mulai' => 'required|integer|min:1|max:12',
            'jam_ke_selesai' => 'required|integer|min:1|max:12|gte:jam_ke_mulai',
            'ruangan' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas tidak ditemukan.',
            'mata_pelajaran_id.required' => 'Mata pelajaran wajib dipilih.',
            'mata_pelajaran_id.exists' => 'Mata pelajaran tidak ditemukan.',
            'pegawai_id.required' => 'Pegawai/guru wajib dipilih.',
            'pegawai_id.exists' => 'Pegawai tidak ditemukan.',
            'tahun_pelajaran_id.required' => 'Tahun pelajaran wajib dipilih.',
            'tahun_pelajaran_id.exists' => 'Tahun pelajaran tidak ditemukan.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester harus bernilai 1 atau 2.',
            'hari.required' => 'Hari wajib dipilih.',
            'hari.in' => 'Hari tidak valid.',
            'jam_ke_mulai.required' => 'Jam ke mulai wajib diisi.',
            'jam_ke_mulai.integer' => 'Jam ke mulai harus berupa angka.',
            'jam_ke_mulai.min' => 'Jam ke minimal 1.',
            'jam_ke_mulai.max' => 'Jam ke maksimal 12.',
            'jam_ke_selesai.required' => 'Jam ke selesai wajib diisi.',
            'jam_ke_selesai.integer' => 'Jam ke selesai harus berupa angka.',
            'jam_ke_selesai.min' => 'Jam ke selesai minimal 1.',
            'jam_ke_selesai.max' => 'Jam ke selesai maksimal 12.',
            'jam_ke_selesai.gte' => 'Jam ke selesai harus lebih besar atau sama dengan jam ke mulai.',
        ];
    }
}
