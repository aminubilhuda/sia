<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRaporRequest extends FormRequest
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
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajaran,id',
            'semester' => 'required|in:1,2',
            'template_rapor_id' => 'required|exists:template_rapor,id',
            'total_kehadiran_hadir' => 'nullable|integer|min:0',
            'total_kehadiran_sakit' => 'nullable|integer|min:0',
            'total_kehadiran_izin' => 'nullable|integer|min:0',
            'total_kehadiran_alpa' => 'nullable|integer|min:0',
            'total_hari_efektif' => 'nullable|integer|min:0',
            'catatan_wali_kelas' => 'nullable|string',
            'prestasi' => 'nullable|string',
            'status' => 'required|string|in:Draft,Final,Terbit',
        ];
    }

    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Siswa tidak ditemukan.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas tidak ditemukan.',
            'tahun_pelajaran_id.required' => 'Tahun pelajaran wajib dipilih.',
            'tahun_pelajaran_id.exists' => 'Tahun pelajaran tidak ditemukan.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester harus 1 atau 2.',
            'template_rapor_id.required' => 'Template rapor wajib dipilih.',
            'template_rapor_id.exists' => 'Template rapor tidak ditemukan.',
            'total_kehadiran_hadir.integer' => 'Total hadir harus berupa angka.',
            'total_kehadiran_hadir.min' => 'Total hadir minimal 0.',
            'total_kehadiran_sakit.integer' => 'Total sakit harus berupa angka.',
            'total_kehadiran_sakit.min' => 'Total sakit minimal 0.',
            'total_kehadiran_izin.integer' => 'Total izin harus berupa angka.',
            'total_kehadiran_izin.min' => 'Total izin minimal 0.',
            'total_kehadiran_alpa.integer' => 'Total alpa harus berupa angka.',
            'total_kehadiran_alpa.min' => 'Total alpa minimal 0.',
            'total_hari_efektif.integer' => 'Total hari efektif harus berupa angka.',
            'total_hari_efektif.min' => 'Total hari efektif minimal 0.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Draft, Final, atau Terbit.',
        ];
    }
}
