<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTahunPelajaranRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:50',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'is_aktif' => 'boolean',
            'semester_aktif' => 'required|in:1,2',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama tahun pelajaran wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
            'semester_aktif.required' => 'Semester aktif wajib dipilih.',
            'semester_aktif.in' => 'Semester aktif harus bernilai 1 atau 2.',
        ];
    }
}
