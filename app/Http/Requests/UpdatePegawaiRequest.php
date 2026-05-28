<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePegawaiRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nip' => ['nullable', 'string', 'max:30', Rule::unique('pegawai', 'nip')->ignore($this->route('pegawai'))],
            'nuptk' => ['nullable', 'string', 'max:20', Rule::unique('pegawai', 'nuptk')->ignore($this->route('pegawai'))],
            'nik' => ['nullable', 'string', 'max:20', Rule::unique('pegawai', 'nik')->ignore($this->route('pegawai'))],
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jenis_pegawai' => 'required|string|max:50',
            'status_kepegawaian' => 'required|string|max:50',
            'golongan' => 'nullable|string|max:50',
            'jabatan' => 'nullable|string|max:100',
            'pendidikan_terakhir' => 'required|string|max:50',
            'jurusan_pendidikan' => 'nullable|string|max:100',
            'tanggal_bergabung' => 'required|date',
            'status' => 'required|string|max:50',
            'nomor_rekening' => 'nullable|string|max:30',
            'nama_bank' => 'nullable|string|max:50',
            'npwp' => 'nullable|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'nip.unique' => 'NIP sudah digunakan.',
            'nuptk.unique' => 'NUPTK sudah digunakan.',
            'nik.unique' => 'NIK sudah digunakan.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L atau P.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'agama.required' => 'Agama wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'jenis_pegawai.required' => 'Jenis pegawai wajib diisi.',
            'status_kepegawaian.required' => 'Status kepegawaian wajib diisi.',
            'pendidikan_terakhir.required' => 'Pendidikan terakhir wajib diisi.',
            'tanggal_bergabung.required' => 'Tanggal bergabung wajib diisi.',
            'tanggal_bergabung.date' => 'Format tanggal bergabung tidak valid.',
            'status.required' => 'Status wajib diisi.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus bertipe JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'email.email' => 'Format email tidak valid.',
        ];
    }
}
