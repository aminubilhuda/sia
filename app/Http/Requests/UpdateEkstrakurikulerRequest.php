<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEkstrakurikulerRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'pembina_id' => 'required|exists:pegawai,id',
            'deskripsi' => 'nullable|string',
            'hari' => 'nullable|string|max:20',
            'jam_mulai' => 'nullable|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i|after:jam_mulai',
            'tempat' => 'nullable|string|max:100',
            'kuota' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama ekstrakurikuler wajib diisi.',
            'pembina_id.required' => 'Pembina wajib dipilih.',
            'pembina_id.exists' => 'Pembina tidak ditemukan.',
            'kuota.integer' => 'Kuota harus berupa angka.',
            'kuota.min' => 'Kuota minimal 1.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid (HH:MM).',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid (HH:MM).',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ];
    }
}
