<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAbsensiPegawaiRequest extends FormRequest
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
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i|after:jam_masuk',
            'status' => 'required|string',
            'keterlambatan_menit' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'pegawai_id.required' => 'Pegawai wajib dipilih.',
            'pegawai_id.exists' => 'Pegawai tidak ditemukan.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'jam_masuk.date_format' => 'Format jam masuk tidak valid (HH:MM).',
            'jam_keluar.date_format' => 'Format jam keluar tidak valid (HH:MM).',
            'jam_keluar.after' => 'Jam keluar harus setelah jam masuk.',
            'status.required' => 'Status wajib diisi.',
            'keterlambatan_menit.integer' => 'Keterlambatan harus berupa angka.',
            'keterlambatan_menit.min' => 'Keterlambatan minimal 0 menit.',
        ];
    }
}
